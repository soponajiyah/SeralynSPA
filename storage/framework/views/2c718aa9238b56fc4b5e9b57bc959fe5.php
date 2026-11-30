<header class="seralyn-header">
    <div class="logo">
        <a href="<?php echo e(url('/')); ?>">
            <img src="<?php echo e(asset('assets/img/LOGO.png')); ?>" alt="Seralyn Spa">
        </a>
    </div>

    <nav class="desktop-nav" aria-label="Main navigation">
        <a href="<?php echo e(url('/')); ?>" class="<?php echo e(request()->is('/') ? 'active' : ''); ?>">Home</a>
        <a href="<?php echo e(url('/gallery')); ?>" class="<?php echo e(request()->is('gallery') ? 'active' : ''); ?>">Gallery</a>
        <a href="<?php echo e(url('/aboutus')); ?>" class="<?php echo e(request()->is('aboutus') ? 'active' : ''); ?>">About Us</a>
        <a href="<?php echo e(url('/treatments')); ?>" class="<?php echo e(request()->is('treatments') ? 'active' : ''); ?>">Treatments</a>
        <a href="<?php echo e(url('/reservation')); ?>" class="reservation-btn">Reservation</a>
    </nav>

    <div class="account">
        <?php if(auth()->guard()->check()): ?>
            <?php if(Auth::user()->role === 'admin'): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>">
                    ADMIN DASHBOARD
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('customer.profile')); ?>" class="header-account">
                    <?php if(Auth::user()->foto_profil): ?>

                        <img
                            src="<?php echo e(asset('storage/' . Auth::user()->foto_profil)); ?>"
                            alt="Profile"
                            class="header-avatar"
                        >

                    <?php else: ?>

                    <span class="header-avatar-placeholder">
                        <?php echo e(strtoupper(substr(Auth::user()->nama, 0, 1))); ?>

                    </span>

                    <?php endif; ?>

                </a>
            <?php endif; ?>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="login-btn">LOGIN</a>
            <a href="<?php echo e(route('register')); ?>" class="signup-btn">SIGNUP</a>
        <?php endif; ?>
    </div>

    <button
        type="button"
        class="mobile-menu-btn"
        id="mobileMenuBtn"
        aria-label="Open navigation menu"
        aria-expanded="false"
        aria-controls="mobileDrawer"
    >
        <i class="fa-solid fa-bars"></i>
    </button>

</header>

<div class="mobile-overlay" id="mobileOverlay"></div>

<aside class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
    <div class="drawer-header">
        <span class="drawer-title">SERALYN</span>

        <button
            type="button"
            class="drawer-close"
            id="drawerClose"
            aria-label="Close navigation menu"
        >
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <p class="drawer-subtitle">Relax. Rejuvenate. Renew.</p>

    <div class="drawer-links">
        <a href="<?php echo e(url('/')); ?>" class="<?php echo e(request()->is('/') ? 'active' : ''); ?>">
            <i class="fa-solid fa-house"></i>
            Home
        </a>

        <a href="<?php echo e(url('/aboutus')); ?>" class="<?php echo e(request()->is('aboutus') ? 'active' : ''); ?>">
            <i class="fa-solid fa-spa"></i>
            About Us
        </a>

        <a href="<?php echo e(url('/treatments')); ?>" class="<?php echo e(request()->is('treatments') ? 'active' : ''); ?>">
            <i class="fa-solid fa-leaf"></i>
            Treatments
        </a>

        <a href="<?php echo e(url('/gallery')); ?>" class="<?php echo e(request()->is('gallery') ? 'active' : ''); ?>">
            <i class="fa-regular fa-images"></i>
            Gallery
        </a>

        <a href="<?php echo e(url('/reservation')); ?>" class="drawer-reservation">
            <i class="fa-regular fa-calendar-check"></i>
            Reservation
        </a>
    </div>

    <div class="drawer-account">
        <a href="<?php echo e(route('login')); ?>" class="login-btn">LOGIN</a>
        <a href="<?php echo e(route('register')); ?>" class="signup-btn">SIGNUP</a>
    </div>

    <div class="drawer-footer">
        <span>YOUR MOMENT OF SERENITY</span>
    </div>
</aside>

<script src="<?php echo e(asset('assets/js/mobile-nav.js')); ?>" defer></script>

<?php /**PATH D:\JIYH\UKK\seralyn-laravel\resources\views/components/header.blade.php ENDPATH**/ ?>