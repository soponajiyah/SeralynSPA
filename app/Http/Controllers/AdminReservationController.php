<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\User;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminReservationController extends Controller
{
    public function dashboard(Request $request)
    {
        // Defense in depth: middleware 'role:admin' already protects this route,
        // but double-check here so the controller never executes for non-admins.
        if (Auth::check() && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke dashboard admin.');
        }

        $periode = (int) $request->query('periode', 7);

        if (!in_array($periode, [7, 30])) {
            $periode = 7;
        }

        $query = Reservation::with([
            'user',
            'schedule.room',
            'items.treatment',
        ]);

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('kode_reservasi', 'like', "%{$keyword}%")
                    ->orWhereHas('user', function ($userQuery) use ($keyword) {
                        $userQuery->where('nama', 'like', "%{$keyword}%");
                    });
            });
        }

        $query->whereDate(
            'created_at',
            '>=',
            now()->subDays($periode)->toDateString()
        );

        $reservasiTerbaru = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalCustomer = User::where('role', 'customer')->count();

        $totalReservasi = Reservation::count();
        $reservasiPending = Reservation::where(
            'status_reservasi',
            'confirmed'
        )->count();

        $reservasiSelesai = Reservation::where(
            'status_reservasi',
            'completed'
        )->count();

        $reservasiBaru = Reservation::whereDate(
            'created_at',
            today()
        )
        ->where('status_reservasi', 'confirmed')
        ->count();

        return view('admin.dashboard', compact(
            'totalCustomer',
            'totalReservasi',
            'reservasiPending',
            'reservasiSelesai',
            'reservasiBaru',
            'reservasiTerbaru',
            'periode'
        ));
    }

    public function show(Reservation $reservation)
    {
        $reservation->load([
            'user',
            'schedule.room',
            'items.treatment',
        ]);

        return view('admin.reservation-detail', compact('reservation'));
    }

    public function verifyPayment(Reservation $reservation)
    {
        if (
            !$reservation->payment ||
            $reservation->payment->payment_status !== 'pending_verification'
        ) {
            return back()->withErrors([
                'payment' => 'Pembayaran belum siap diverifikasi.',
            ]);
        }

        DB::transaction(function () use ($reservation) {
            $reservation->payment->update([
                'payment_status' => 'verified',
                'verified_by' => Auth::user()->user_id,
                'verified_at' => now(),
            ]);

            $reservation->update([
                'status_reservasi' => 'confirmed',
            ]);
        });

        return back()->with(
            'success',
            'Pembayaran berhasil diverifikasi. Reservasi dikonfirmasi.'
        );
    }

    public function checkIn(Reservation $reservation)
    {
        if ($reservation->status_reservasi !== 'confirmed') {
            return back()->withErrors([
                'reservation' => 'Hanya reservasi yang sudah dikonfirmasi yang dapat check-in.',
            ]);
        }

        $reservation->update([
            'status_reservasi' => 'checked_in',
        ]);

        return back()->with('success', 'Customer berhasil check-in.');
    }

    public function checkout(Reservation $reservation)
    {
        if ($reservation->status_reservasi !== 'checked_in') {
            return back()->withErrors([
                'reservation' => 'Customer belum melakukan check-in.',
            ]);
        }

        DB::transaction(function () use ($reservation) {
            $reservation->update([
                'status_reservasi' => 'completed',
            ]);

            $reservation->schedule()->update([
                'status' => 'completed',
            ]);
        });

        return back()->with('success', 'Reservasi berhasil diselesaikan.');
    }

    public function reject(Reservation $reservation)
    {
        if (in_array($reservation->status_reservasi, [
            'checked_in',
            'completed',
            'cancelled',
        ])) {
            return back()->withErrors([
                'reservation' => 'Reservasi ini tidak dapat ditolak.',
            ]);
        }

        DB::transaction(function () use ($reservation) {
            $reservation->update([
                'status_reservasi' => 'rejected',
            ]);

            $reservation->schedule()->update([
                'status' => 'canceled',
            ]);
        });

        return back()->with('success', 'Reservasi berhasil ditolak.');
    }

    
    public function schedule(Request $request)
    {
        $date = $request->query('tanggal', today()->toDateString());

        $rooms = \App\Models\Room::whereNotIn(
            DB::raw('LOWER(status)'),
            ['inactive', 'nonaktif', 'tidak aktif']
        )->orderBy('room_id')->get();

        $roomSlots = [];

        foreach ($rooms as $room) {

            for ($minute = 9 * 60; $minute < 21 * 60; $minute += 30) {

                $start = \Carbon\Carbon::parse($date)
                    ->startOfDay()
                    ->addMinutes($minute);

                $end = $start->copy()->addMinutes(30);

                $isBooked = DB::table('reservations as r')
                    ->join(
                        'schedules as s',
                        's.schedule_id',
                        '=',
                        'r.schedule_id'
                    )
                    ->where('s.room_id', $room->room_id)
                    ->whereDate('s.tanggal', $date)
                    ->whereIn('r.status_reservasi', [
                        'awaiting_payment',
                        'pending_verification',
                        'confirmed',
                        'checked_in',
                    ])
                    ->where('s.jam_mulai', '<', $end->format('H:i:s'))
                    ->where('s.jam_selesai', '>', $start->format('H:i:s'))
                    ->exists();

                $roomSlots[] = [
                    'room' => $room->nomor_kamar,
                    'tanggal' => $date,
                    'jam_mulai' => $start->format('H:i'),
                    'jam_selesai' => $end->format('H:i'),
                    'status' => $isBooked ? 'booked' : 'available',
                ];
            }
        }

        return view('admin.schedule', compact(
            'roomSlots',
            'date'
        ));
    }
    public function findByQr(string $token)
    {
        $reservation = Reservation::where(
            'qr_token',
            $token
        )->firstOrFail();

        return redirect()->route(
            'admin.reservation.show',
            $reservation->reservation_id
        );
    }

}
