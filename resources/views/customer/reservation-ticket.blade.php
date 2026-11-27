<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reservation Ticket | Seralyn</title>

    <style>
        body {
            margin: 0;
            padding: 25px;
            background: #f8f5ef;
            color: #40362f;
            font-family: Arial, sans-serif;
        }

        .ticket {
            max-width: 550px;
            margin: 35px auto;
            background: white;
            padding: 35px;
            border: 1px solid #e9e2d9;
            text-align: center;
        }

        .code {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
            margin: 20px 0;
        }

        #reservationQR {
            display: flex;
            justify-content: center;
            margin: 25px auto;
        }

        .details {
            border-top: 1px solid #eee;
            padding-top: 15px;
            text-align: left;
        }

        .details p {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            font-size: 13px;
            padding: 9px 0;
            border-bottom: 1px solid #eee;
        }

        .confirmed {
            color: #39845b;
            font-weight: bold;
        }

        button {
            border: 0;
            padding: 12px 20px;
            background: #806b57;
            color: white;
            cursor: pointer;
            margin: 10px 5px;
        }

        @media print {
            body { background: white; padding: 0; }
            button { display: none; }
            .ticket { border: 0; }
        }
    </style>
</head>

<body>

<div class="ticket">

    <h1>SERALYN</h1>

    <p class="confirmed">RESERVATION CONFIRMED</p>

    <p>Keep this ticket and show the QR Code when you arrive.</p>

    <div class="code">
        {{ $reservation->kode_reservasi }}
    </div>

    <div id="reservationQR"></div>

    <div class="details">

        <p>
            <span>Customer</span>
            <strong>{{ $reservation->nama_pelanggan }}</strong>
        </p>

        <p>
            <span>Date</span>
            <strong>{{ $reservation->schedule->tanggal }}</strong>
        </p>

        <p>
            <span>Time</span>
            <strong>
                {{ substr($reservation->schedule->jam_mulai, 0, 5) }}
                -
                {{ substr($reservation->schedule->jam_selesai, 0, 5) }}
            </strong>
        </p>

        <p>
            <span>Room</span>
            <strong>{{ $reservation->schedule->room->nomor_kamar }}</strong>
        </p>

        <p>
            <span>Treatment</span>
            <strong>
                @foreach($reservation->items as $item)
                    {{ $item->treatment->nama_treatment }}
                    @if(!$loop->last), @endif
                @endforeach
            </strong>
        </p>

        <p>
            <span>Additional Time</span>
            <strong>{{ $reservation->additional_minutes }} minutes</strong>
        </p>

        <p>
            <span>Room Fee</span>
            <strong>
                @if($reservation->room_fee == 0)
                    Free
                @else
                    Rp{{ number_format($reservation->room_fee, 0, ',', '.') }}
                @endif
            </strong>
        </p>

        <p>
            <span>Total</span>
            <strong>
                Rp{{ number_format($reservation->total_harga, 0, ',', '.') }}
            </strong>
        </p>

    </div>

    <button onclick="window.print()">SAVE / PRINT TICKET</button>

    <button onclick="window.location.href='{{ route('customer.dashboard') }}'">
        MY ACCOUNT
    </button>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    new QRCode(document.getElementById('reservationQR'), {
        text: @json(route('admin.reservation.qr', $reservation->qr_token)),
        width: 220,
        height: 220
    });
</script>

</body>
</html>