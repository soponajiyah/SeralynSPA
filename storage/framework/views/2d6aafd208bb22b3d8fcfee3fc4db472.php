<?php $__env->startSection('title', 'My Reservation | Seralyn'); ?>

<?php $__env->startSection('content'); ?>

    <h1 class="section-title">
        <i class="fa-solid fa-calendar-check"></i> My Reservation
        <span class="badge">Upcoming</span>
    </h1>

    <?php if(session('success')): ?>
        <div class="message success" style="margin-bottom:20px;"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if($reservasiMendatang->isEmpty()): ?>
        <div class="empty-state">
            <div class="icon">📅</div>
            <p>Anda belum memiliki reservasi mendatang.</p>
            <p><a href="<?php echo e(route('reservation')); ?>">Buat reservasi baru</a></p>
        </div>
    <?php else: ?>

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
                    <?php $__currentLoopData = $reservasiMendatang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <span style="font-family:'Courier New',monospace;font-weight:600;">
                                    <?php echo e($reservation->kode_reservasi); ?>

                                </span>
                            </td>
                            <td>
                                <?php $__currentLoopData = $reservation->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo e($item->treatment?->nama_treatment); ?>

                                    <?php if(!$loop->last): ?>, <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </td>
                            <td><?php echo e(\Carbon\Carbon::parse($reservation->schedule->tanggal)->format('d M Y')); ?></td>
                            <td>
                                <?php echo e(\Carbon\Carbon::parse($reservation->schedule->jam_mulai)->format('H:i')); ?>

                                -
                                <?php echo e(\Carbon\Carbon::parse($reservation->schedule->jam_selesai)->format('H:i')); ?>

                            </td>
                            <td><?php echo e($reservation->schedule->room?->nomor_kamar); ?></td>
                            <td class="value strong">
                                Rp<?php echo e(number_format($reservation->total_harga, 0, ',', '.')); ?>

                            </td>
                            <td class="value">
                                <div class="btn-group">
                                    <a href="<?php echo e(route('customer.reservation.ticket', $reservation->reservation_id)); ?>" class="btn btn-sm btn-outline">
                                        <i class="fa-solid fa-ticket"></i> View Ticket
                                    </a>
                                    <a
                                        href="<?php echo e(route('reservation.rebook', $reservation->reservation_id)); ?>"
                                        class="btn btn-sm btn-outline"
                                    >
                                        <i class="fa-solid fa-rotate-left"></i> Rebook
                                    </a>
                                    <form
                                        action="<?php echo e(route('customer.reservation.cancel', $reservation->reservation_id)); ?>"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin membatalkan reservasi ini?')"
                                    >
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline" style="color:#b42318;border-color:#e5b4b4;">
                                            <i class="fa-solid fa-times"></i> Cancel
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\JIYH\UKK\seralyn-laravel\resources\views/customer/reservations.blade.php ENDPATH**/ ?>