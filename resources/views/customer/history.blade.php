@extends('customer.layout')

@section('title', 'Booking History | Seralyn')

@section('content')

    <h1 class="section-title">
        <i class="fa-solid fa-clock-rotate-left"></i> History Reservation
    </h1>

    @if (session('success'))
        <div class="message success" style="margin-bottom:20px;">{{ session('success') }}</div>
    @endif

    @if ($riwayatSelesai->isEmpty())
        <div class="empty-state">
            <div class="icon">📋</div>
            <p>Anda belum memiliki riwayat reservasi.</p>
            <p><a href="{{ route('reservation') }}">Buat reservasi pertama</a></p>
        </div>
    @else

        <div class="card-list">
            @foreach ($riwayatSelesai as $reservation)
                <div class="card">
                    <h3>
                        @foreach ($reservation->items as $item)
                            {{ $item->treatment?->nama_treatment }}@if (!$loop->last), @endif
                        @endforeach
                    </h3>

                    <div class="row">
                        <span class="label">Kode</span>
                        <span class="value" style="font-family:'Courier New',monospace;">
                            {{ $reservation->kode_reservasi }}
                        </span>
                    </div>

                    <div class="row">
                        <span class="label">Status</span>
                        <span class="value">
                            <span class="status-badge status-{{ strtolower(str_replace('_', '-', $reservation->status_reservasi)) }}">
                                {{ ucfirst(str_replace('_', ' ', $reservation->status_reservasi)) }}
                            </span>
                        </span>
                    </div>

                    <div class="row">
                        <span class="label">Tanggal</span>
                        <span class="value">
                            {{ \Carbon\Carbon::parse($reservation->schedule->tanggal)->format('d M Y') }}
                            @if($reservation->schedule)
                                {{ \Carbon\Carbon::parse($reservation->schedule->jam_mulai)->format('H:i') }}
                            @endif
                        </span>
                    </div>

                    <div class="row">
                        <span class="label">Waktu</span>
                        <span class="value">
                            {{ $reservation->schedule?->jam_mulai ?? '-' }}
                            -
                            {{ $reservation->schedule?->jam_selesai ?? '-' }}
                        </span>
                    </div>

                    <div class="row">
                        <span class="label">Room</span>
                        <span class="value">{{ $reservation->schedule->room?->nomor_kamar ?? '-' }}</span>
                    </div>

                    <div class="row">
                        <span class="label">Total</span>
                        <span class="value strong">
                            Rp{{ number_format($reservation->total_harga, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="row" style="margin-top:12px;">
                        <div class="btn-group">
                            <a
                                href="{{ route('reservation.rebook', $reservation->reservation_id) }}"
                                class="btn btn-sm btn-outline"
                            >
                                <i class="fa-solid fa-rotate-left"></i> Rebook
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

    @endif

@endsection
