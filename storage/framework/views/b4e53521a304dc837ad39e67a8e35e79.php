<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Schedule | Seralyn</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f5ef;
            color: #40362f;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
        }

        h1 {
            font-family: Georgia, serif;
            font-weight: normal;
        }

        form {
            margin: 20px 0;
        }

        input, button {
            padding: 10px;
        }

        button {
            background: #806b57;
            color: white;
            border: 0;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border-bottom: 1px solid #eee5dc;
            padding: 12px;
            text-align: left;
        }

        .available {
            color: #28733b;
            font-weight: bold;
        }

        .booked {
            color: #b42318;
            font-weight: bold;
        }

        @media(max-width: 650px) {
            body { padding: 10px; }
            .container { padding: 12px; }
            table { font-size: 11px; }
            th, td { padding: 8px 5px; }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Room Schedule</h1>
    <p>Monitor room availability based on confirmed reservations.</p>

    <form method="GET" action="<?php echo e(route('admin.schedule')); ?>">
        <label>Select Date:</label>

        <input
            type="date"
            name="tanggal"
            value="<?php echo e($date); ?>"
            required
        >

        <button type="submit">Check Schedule</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Room</th>
                <th>Date</th>
                <th>Start</th>
                <th>End</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $roomSlots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($slot['room']); ?></td>
                    <td><?php echo e($slot['tanggal']); ?></td>
                    <td><?php echo e($slot['jam_mulai']); ?></td>
                    <td><?php echo e($slot['jam_selesai']); ?></td>

                    <td class="<?php echo e($slot['status']); ?>">
                        <?php echo e(strtoupper($slot['status'])); ?>

                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5">No room data found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p>
        <a href="<?php echo e(route('admin.dashboard')); ?>">Back to Dashboard</a>
    </p>

</div>

</body>
</html><?php /**PATH D:\JIYH\UKK\seralyn-laravel\resources\views/admin/schedule.blade.php ENDPATH**/ ?>