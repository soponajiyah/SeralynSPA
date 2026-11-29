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
        <?php echo e($reservation->kode_reservasi); ?>

    </div>

    <div id="reservationQR"></div>

    <div class="details">

        <p>
            <span>Customer</span>
            <strong><?php echo e($reservation->nama_pelanggan); ?></strong>
        </p>

        <p>
            <span>Date</span>
            <strong><?php echo e($reservation->schedule->tanggal); ?></strong>
        </p>

        <p>
            <span>Time</span>
            <strong>
                <?php echo e(substr($reservation->schedule->jam_mulai, 0, 5)); ?>

                -
                <?php echo e(substr($reservation->schedule->jam_selesai, 0, 5)); ?>

            </strong>
        </p>

        <p>
            <span>Room</span>
            <strong><?php echo e($reservation->schedule->room->nomor_kamar); ?></strong>
        </p>

        <p>
            <span>Treatment</span>
            <strong>
                <?php $__currentLoopData = $reservation->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo e($item->treatment->nama_treatment); ?>

                    <?php if(!$loop->last): ?>, <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </strong>
        </p>

        <p>
            <span>Additional Time</span>
            <strong><?php echo e($reservation->additional_minutes); ?> minutes</strong>
        </p>

        <p>
            <span>Room Fee</span>
            <strong>
                <?php if($reservation->room_fee == 0): ?>
                    Free
                <?php else: ?>
                    Rp<?php echo e(number_format($reservation->room_fee, 0, ',', '.')); ?>

                <?php endif; ?>
            </strong>
        </p>

        <p>
            <span>Total</span>
            <strong>
                Rp<?php echo e(number_format($reservation->total_harga, 0, ',', '.')); ?>

            </strong>
        </p>

    </div>

    <button onclick="window.print()">SAVE / PRINT TICKET</button>

    <button onclick="window.location.href='<?php echo e(route('customer.profile')); ?>'">
        MY ACCOUNT
    </button>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    new QRCode(document.getElementById('reservationQR'), {
        text: <?php echo json_encode(route('admin.reservation.qr', $reservation->qr_token), 512) ?>,
        width: 220,
        height: 220
    });
</script>

</body>
</html><?php /**PATH D:\JIYH\UKK\seralyn-laravel\resources\views/customer/reservation-ticket.blade.php ENDPATH**/ ?>