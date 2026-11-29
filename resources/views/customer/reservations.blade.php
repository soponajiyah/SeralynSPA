@extends('customer.layout')

@section('title', 'My Reservation | Seralyn')

@section('content')

    <h1 class="section-title">
        <i class="fa-solid fa-calendar-check"></i> My Reservation
        <span class="badge">Upcoming</span>
    </h1>

    @if (session('success'))
        <div class="message success" style="margin-bottom:20px;">{{ session('success') }}</div>
    @endif

    @if ($reservasiMendatang->isEmpty())
        <div class="empty-state">
            <div class="icon">📅</div>
            <p>Anda belum memiliki reservasi mendatang.</p>
            <p><a href="{{ route('reservation') }}">Buat reservasi baru</a></p>
        </div>
    @else

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Reservasi</th>
                        <th>Treatment</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Room</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservasiMendatang as $reservation)
                        <tr>
                            <td>
                                <span style="font-family:'Courier New',monospace;font-weight:600;">
                                    {{ $reservation->kode_reservasi }}
                                </span>
                            </td>
                            <td>
                                @foreach ($reservation->items as $item)
                                    {{ $item->treatment?->nama_treatment }}
                                    @if (!$loop->last), @endif
                                @endforeach
                            </td>
                            <td>{{ \Carbon\Carbon::parse($reservation->schedule->tanggal)->format('d M Y') }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($reservation->schedule->jam_mulai)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($reservation->schedule->jam_selesai)->format('H:i') }}
                            </td>
                            <td>{{ $reservation->schedule->room?->nomor_kamar }}</td>
                            <td class="value strong">
                                Rp{{ number_format($reservation->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="value">
                                <div class="btn-group">
                                    <a href="{{ route('customer.reservation.ticket', $reservation->reservation_id) }}" class="btn btn-sm btn-outline">
                                        <i class="fa-solid fa-ticket"></i> View Ticket
                                    </a>
                                    <a
                                        href="{{ route('reservation.rebook', $reservation->reservation_id) }}"
                                        class="btn btn-sm btn-outline"
                                    >
                                        <i class="fa-solid fa-rotate-left"></i> Rebook
                                    </a>
                                    <form
                                        action="{{ route('customer.reservation.cancel', $reservation->reservation_id) }}"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline" style="color:#b42318;border-color:#e5b4b4;">
                                            <i class="fa-solid fa-times"></i> Cancel
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @endif

@endsection
