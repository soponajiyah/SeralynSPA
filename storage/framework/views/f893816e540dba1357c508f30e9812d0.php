<?php $__env->startSection('title', 'Booking History | Seralyn'); ?>

<?php $__env->startSection('content'); ?>

    <h1 class="section-title">
        <i class="fa-solid fa-clock-rotate-left"></i> History Reservation
    </h1>

    <?php if(session('success')): ?>
        <div class="message success" style="margin-bottom:20px;"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if($riwayatSelesai->isEmpty()): ?>
        <div class="empty-state">
            <div class="icon">📋</div>
            <p>Anda belum memiliki riwayat reservasi.</p>
            <p><a href="<?php echo e(route('reservation')); ?>">Buat reservasi pertama</a></p>
        </div>
    <?php else: ?>

        <div class="card-list">
            <?php $__currentLoopData = $riwayatSelesai; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="card">
                    <h3>
                        <?php $__currentLoopData = $reservation->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo e($item->treatment?->nama_treatment); ?><?php if(!$loop->last): ?>, <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </h3>

                    <div class="row">
                        <span class="label">Kode</span>
                        <span class="value" style="font-family:'Courier New',monospace;">
                            <?php echo e($reservation->kode_reservasi); ?>

                        </span>
                    </div>

                    <div class="row">
                        <span class="label">Status</span>
                        <span class="value">
                            <span class="status-badge status-<?php echo e(strtolower(str_replace('_', '-', $reservation->status_reservasi))); ?>">
                                <?php echo e(ucfirst(str_replace('_', ' ', $reservation->status_reservasi))); ?>

                            </span>
                        </span>
                    </div>

                    <div class="row">
                        <span class="label">Tanggal</span>
                        <span class="value">
                            <?php echo e(\Carbon\Carbon::parse($reservation->schedule->tanggal)->format('d M Y')); ?>

                            <?php if($reservation->schedule): ?>
                                <?php echo e(\Carbon\Carbon::parse($reservation->schedule->jam_mulai)->format('H:i')); ?>

                            <?php endif; ?>
                        </span>
                    </div>

                    <div class="row">
                        <span class="label">Waktu</span>
                        <span class="value">
                            <?php echo e($reservation->schedule?->jam_mulai ?? '-'); ?>

                            -
                            <?php echo e($reservation->schedule?->jam_selesai ?? '-'); ?>

                        </span>
                    </div>

                    <div class="row">
                        <span class="label">Room</span>
                        <span class="value"><?php echo e($reservation->schedule->room?->nomor_kamar ?? '-'); ?></span>
                    </div>

                    <div class="row">
                        <span class="label">Total</span>
                        <span class="value strong">
                            Rp<?php echo e(number_format($reservation->total_harga, 0, ',', '.')); ?>

                        </span>
                    </div>

                    <div class="row" style="margin-top:12px;">
                        <div class="btn-group">
                            <a
                                href="<?php echo e(route('reservation.rebook', $reservation->reservation_id)); ?>"
                                class="btn btn-sm btn-outline"
                            >
                                <i class="fa-solid fa-rotate-left"></i> Rebook
                            </a>
                        </div>
                    </div>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\JIYH\UKK\seralyn-laravel\resources\views/customer/history.blade.php ENDPATH**/ ?>