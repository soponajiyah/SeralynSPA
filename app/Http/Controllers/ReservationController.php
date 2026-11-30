<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\ReservationItem;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Treatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ReservationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN RESERVASI
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $treatments = Treatment::whereIn('status', [
            'active',
            'available',
            'aktif',
        ])->orderBy('treatment_id')->get();

        return view('reservation', compact('treatments'));
    }


    /*
    |--------------------------------------------------------------------------
    | MENGHITUNG KETERSEDIAAN ROOM
    |--------------------------------------------------------------------------
    */

    private function roomIsAvailable(
        int $roomId,
        string $date,
        string $startTime,
        string $endTime
    ): bool {
        return $this->getRoomConflicts(
            $roomId,
            $date,
            $startTime,
            $endTime
        )->isEmpty();
    }

    private function getRoomConflicts(
        int $roomId,
        string $date,
        string $startTime,
        string $endTime
    ) {
        return DB::table('reservations as r')
            ->join(
                'schedules as s',
                's.schedule_id',
                '=',
                'r.schedule_id'
            )
            ->where('s.room_id', $roomId)
            ->whereDate('s.tanggal', $date)
            ->whereIn('r.status_reservasi', [
                'awaiting_payment',
                'pending_verification',
                'confirmed',
                'checked_in',
            ])
            ->where('s.jam_mulai', '<', $endTime)
            ->where('s.jam_selesai', '>', $startTime)
            ->get();
    }


    /*
    |--------------------------------------------------------------------------
    | API WAKTU DAN ROOM TERSEDIA
    |--------------------------------------------------------------------------
    */

    public function availableSchedules(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'durasi' => [
                'required',
                'integer',
                'min:1',
                'max:500',
            ],
        ]);

        $date = $validated['tanggal'];
        $duration = (int) $validated['durasi'];

        $rooms = Room::whereNotIn(DB::raw('LOWER(status)'), [
            'inactive',
            'nonaktif',
            'tidak aktif',
        ])->orderBy('room_id')->get();

        $openingMinute = 9 * 60;
        $closingMinute = 21 * 60;

        $slots = [];

        for (
            $minute = $openingMinute;
            $minute + $duration <= $closingMinute;
            $minute += 30
        ) {
            $start = Carbon::parse($date)
                ->startOfDay()
                ->addMinutes($minute);

            $end = $start->copy()->addMinutes($duration);

            if (
                $date === today()->toDateString() &&
                $start->lessThanOrEqualTo(now())
            ) {
                continue;
            }

            $roomOptions = [];

            foreach ($rooms as $room) {
                $available = $this->roomIsAvailable(
                    $room->room_id,
                    $date,
                    $start->format('H:i:s'),
                    $end->format('H:i:s')
                );

                $roomType = strtolower($room->tipe_kamar);

                $roomFee = str_contains($roomType, 'harmony')
                    ? 20000
                    : 0;

                $roomOptions[] = [
                    'room_id' => $room->room_id,
                    'nomor_kamar' => $room->nomor_kamar,
                    'tipe_kamar' => $room->tipe_kamar,
                    'room_fee' => $roomFee,
                    'available' => $available,
                ];
            }

            // Waktu tidak ditampilkan jika seluruh room sudah terbooking.
            if (collect($roomOptions)->where('available', true)->isEmpty()) {
                continue;
            }

            $slots[] = [
                'jam_mulai' => $start->format('H:i'),
                'jam_selesai' => $end->format('H:i'),
                'rooms' => $roomOptions,
            ];
        }

        return response()->json($slots);
    }


    /*
    |--------------------------------------------------------------------------
    | MENYIMPAN RESERVASI
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'treatment_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'treatment_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:treatments,treatment_id',
            ],

            'tanggal' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'jam_mulai' => [
                'required',
                'date_format:H:i',
            ],

            'room_id' => [
                'required',
                'integer',
                'exists:rooms,room_id',
            ],

            'additional_minutes' => [
                'required',
                'integer',
                'in:0,10,20,30,40,50,60',
            ],

            'nama_pelanggan' => [
                'required',
                'string',
                'max:200',
            ],

            'no_telepon' => [
                'required',
                'string',
                'max:20',
            ],

            'email_pelanggan' => [
                'required',
                'email',
                'max:100',
            ],

            'alamat' => [
                'required',
                'string',
                'max:1000',
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $reservation = DB::transaction(function () use ($validated) {

            /*
             * LOCK ROOM
             * Mencegah dua orang memesan room yang sama
             * pada waktu yang bertabrakan secara bersamaan.
             */

            $room = Room::where('room_id', $validated['room_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array(strtolower($room->status), [
                'inactive',
                'nonaktif',
                'tidak aktif',
            ])) {
                throw ValidationException::withMessages([
                    'room_id' => 'Room sedang tidak aktif.',
                ]);
            }

            /*
             * AMBIL TREATMENT DARI DATABASE
             */

            $treatments = Treatment::whereIn(
                'treatment_id',
                $validated['treatment_ids']
            )
            ->whereIn('status', [
                'active',
                'available',
                'aktif',
            ])
            ->get();

            if ($treatments->count() !== count($validated['treatment_ids'])) {
                throw ValidationException::withMessages([
                    'treatment_ids' => 'Treatment tidak valid atau tidak aktif.',
                ]);
            }

            $treatmentDuration = (int) $treatments->sum('durasi');

            $additionalMinutes = (int) $validated['additional_minutes'];

            $totalDuration = $treatmentDuration + $additionalMinutes;

            $start = Carbon::createFromFormat(
                'Y-m-d H:i',
                $validated['tanggal'] . ' ' . $validated['jam_mulai']
            );

            $end = $start->copy()->addMinutes($totalDuration);

            $opening = Carbon::parse($validated['tanggal'] . ' 09:00:00');
            $closing = Carbon::parse($validated['tanggal'] . ' 21:00:00');

            if (
                $start->lessThan($opening) ||
                $end->greaterThan($closing)
            ) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Waktu reservasi berada di luar jam operasional.',
                ]);
            }

            if (
                $validated['tanggal'] === today()->toDateString() &&
                $start->lessThanOrEqualTo(now())
            ) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Waktu tersebut sudah lewat.',
                ]);
            }

            /*
             * CEK BENTROK ROOM
             * Lock the schedules that would overlap this booking so concurrent
             * requests cannot create conflicting bookings for the same room,
             * date and time while we verify and reserve.
             */

            $overlapStart = $start->format('H:i:s');
            $overlapEnd = $end->format('H:i:s');

            $overlappingSchedules = DB::table('schedules')
                ->where('room_id', $room->room_id)
                ->whereDate('tanggal', $validated['tanggal'])
                ->where('jam_mulai', '<', $overlapEnd)
                ->where('jam_selesai', '>', $overlapStart)
                ->lockForUpdate()
                ->get();

            $conflicts = $this->getRoomConflicts(
                $room->room_id,
                $validated['tanggal'],
                $overlapStart,
                $overlapEnd
            );

            if ($conflicts->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'room_id' => 'Room sudah terbooking pada waktu tersebut. Silakan pilih room atau jam lain.',
                ]);
            }

            /*
             * HITUNG HARGA
             */

            $treatmentTotal = (float) $treatments->sum('harga');

            $additionalFee = ($additionalMinutes / 10) * 20000;

            $roomType = strtolower($room->tipe_kamar);

            $roomFee = str_contains($roomType, 'harmony')
                ? 20000
                : 0;

            $totalPrice = $treatmentTotal
                + $additionalFee
                + $roomFee;

            /*
             * BUAT SCHEDULE BERDASARKAN RESERVASI
             */

            $schedule = Schedule::create([
                'room_id' => $room->room_id,
                'tanggal' => $validated['tanggal'],
                'jam_mulai' => $start->format('H:i:s'),
                'jam_selesai' => $end->format('H:i:s'),
                'status' => 'booked',
            ]);

            /*
             * BUAT RESERVATION
             */

            $reservation = Reservation::create([
                'kode_reservasi' => 'SRL-' .
                    now()->format('ymd') . '-' .
                    strtoupper(Str::random(6)),

                'qr_token' => Str::random(60),

                'user_id' => Auth::user()->user_id,

                'schedule_id' => $schedule->schedule_id,

                'nama_pelanggan' => $validated['nama_pelanggan'],

                'no_telepon' => $validated['no_telepon'],

                'email_pelanggan' => $validated['email_pelanggan'],

                'alamat' => $validated['alamat'],

                'total_harga' => $totalPrice,

                'status_reservasi' => 'confirmed',

                'catatan' => $validated['catatan'] ?? null,

                'additional_minutes' => $additionalMinutes,

                'room_fee' => $roomFee,
            ]);

            /*
             * SIMPAN DETAIL TREATMENT
             */

            foreach ($treatments as $treatment) {
                ReservationItem::create([
                    'reservation_id' => $reservation->reservation_id,
                    'treatment_id' => $treatment->treatment_id,
                    'durasi' => $treatment->durasi,
                    'harga' => $treatment->harga,
                ]);
            }

            return $reservation;
        }, 3);

        return redirect()
            ->route('customer.reservation.ticket', $reservation->reservation_id)
            ->with('success', 'Reservasi berhasil dibuat!');
    }


    /*
    |--------------------------------------------------------------------------
    | TIKET RESERVASI
    |--------------------------------------------------------------------------
    */

    public function ticket(Reservation $reservation)
    {
        abort_unless(
            $reservation->user_id === Auth::user()->user_id,
            403
        );

        $reservation->load([
            'user',
            'schedule.room',
            'items.treatment',
        ]);

        return view(
            'customer.reservation-ticket',
            compact('reservation')
        );
    }

    /**
     * REBOOK: MUAT ULANG RESERVASI DARI HISTORY
     * Menyiapkan halaman reservasi dengan treatment otomatis terpilih
     * dari data reservasi yang akan diisi ulang.
     */
    public function rebook(Reservation $reservation)
    {
        abort_unless(
            $reservation->user_id === Auth::user()->user_id,
            403
        );

        $treatments = Treatment::whereIn('status', [
            'active',
            'available',
            'aktif',
        ])->orderBy('treatment_id')->get();

        $rebookTreatments = $reservation->items()
            ->with('treatment')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->treatment->treatment_id,
                    'name' => $item->treatment->nama_treatment,
                    'duration' => (int) $item->treatment->durasi,
                    'price' => (float) $item->treatment->harga,
                ];
            });

        return view(
            'reservation',
            [
                'treatments' => $treatments,
                'rebook' => $reservation,
                'rebookTreatments' => $rebookTreatments,
            ]
        );
    }
}