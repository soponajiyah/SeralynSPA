<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Account Center | Seralyn'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/header.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/responsive-pages.css')); ?>">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #f5f2ed;
            color: #40382f;
        }
        .account-wrapper {
            max-width: 1180px;
            margin: 0 auto;
            padding: 28px 20px 70px;
        }
        .account-card {
            background: #fff;
            border: 1px solid #e9e2d9;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(68,54,39,.05);
            overflow: hidden;
        }
        .account-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 18px;
            padding: 22px 26px;
            border-bottom: 1px solid #e9e2d9;
            background: #d4af37d7;
        }
        .account-avatar {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 220px;
        }
        .account-avatar img {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e9e2d9;
        }
        .account-avatar .name {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 600;
            color: #4d3a2b;
        }
        .account-avatar .role {
            font-size: 11px;
            color: #351e07;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .account-avatar {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1 1 220px;
        }
        .account-avatar .avatar-initial {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: #776754;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #e9e2d9;
        }
        .account-avatar img {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e9e2d9;
            box-shadow: 0 4px 12px rgba(68, 54, 39, 0.12);
        }
        .account-header {
            position: relative;
        }
        .account-header-action {
            display: inline-flex;
            align-items: center;
        }
        .header-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 30px;
            background: #806b57;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
            box-shadow: 0 6px 18px rgba(128, 107, 87, 0.4);
            white-space: nowrap;
            flex-shrink: 0;
            margin-left: 12px;
        }

        .header-home-btn {
            display: inline-flex;
            align-items: center;    
            padding: 9px 16px;
            border-radius: 20px;
            background: #ffe7a6;
            color: #3f3333;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;   
            box-shadow: 0 6px 18px rgba(124, 119, 115, 0.16);
            white-space: nowrap;
            flex-shrink: 0;
            margin-left: 12px;
        }

        .header-action-btn:hover {
            background: #6b5a4a;
            transform: translateY(-1px);
        }
        .header-action-btn .header-action-text {
            white-space: nowrap;
        }
        .account-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            justify-content: flex-end;
        }
        .account-nav a {
            padding: 9px 15px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            color: #302418;
            border: 1px solid #9b612b;
            transition: .2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .account-nav a.active {
            background: #9b612b;
            color: #fff;
            box-shadow: inset 0 1px 4px rgba(0,0,0,.18);
        }
        .account-nav a:hover:not(.active) {
            color: #a38b72;
        }
        .account-logout {
            display: flex;
            align-items: center;
        }
        .logout-btn {
            padding: 10px 16px;
            border: 1px solid #9b612b;
            border-radius: 20px;
            background: transparent;
            color: #c0392b;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
            display: inline-flex;
            align-items: center;
        }
        .logout-btn:hover {
            background: #9b612b;
            color: #fff;
        }
        .account-content {
            padding: 26px 28px 30px;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: #40362f;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 2px solid #f3eee7;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .section-title .badge {
            font-size: 11px;
            background: #f3eee7;
            color: #806b55;
            padding: 4px 12px;
            border-radius: 30px;
            font-family: 'DM Sans', sans-serif;
            letter-spacing: 1px;
        }
        .card-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 18px;
        }
        .card {
            background: #faf8f5;
            border: 1px solid #ece6de;
            border-radius: 12px;
            padding: 22px;
        }
        .card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: #40362f;
            margin-bottom: 10px;
        }
        .card .sub {
            color: #82786d;
            font-size: 13px;
        }
        .card .row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 6px 0;
            border-bottom: 1px solid #f0ebe2;
            font-size: 13px;
        }
        .card .row:last-of-type {
            border-bottom: 0;
        }
        .card .row .label {
            color: #9a826a;
        }
        .card .row .value {
            text-align: right;
            font-weight: 500;
        }
        .card .row .value.strong {
            font-weight: 700;
            color: #9b612b;
        }
        .card .row .value.right {
            text-align: right;
        }
        .btn {
            border: 0;
            background: #9b612b;
            color: #fff;
            padding: 11px 20px;
            border-radius: 20px;
            cursor: pointer;
            font: inherit;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: .2s;
        }
        .btn:hover {
            background: #9b612b;
        }
        .btn-outline {
            background: transparent;
            border: 1px solid #d9cfc2;
            color: #7a6a5a;
        }
        .btn-outline:hover {
            border-color: #806b57;
            color: #806b57;
            background: #f3eee7;
        }
        .btn-sm {
            padding: 8px 14px;
            font-size: 12px;
        }
        .btn-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }
        .message {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .message.success {
            background: #eaf4ea;
            color: #28733b;
        }
        .message.error {
            background: #fdecea;
            color: #b42318;
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 22px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group.full {
            grid-column: 1 / -1;
        }
        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #6b5a4a;
            margin-bottom: 7px;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #e5ded5;
            border-radius: 6px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            transition: border-color .2s;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #806b57;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        .password-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        .password-row .field {
            flex: 1 1 180px;
        }
        .password-row .toggle {
            border: 1px solid #d9cfc2;
            background: #fff;
            border-radius: 6px;
            padding: 9px 12px;
            cursor: pointer;
            font-size: 12px;
            color: #7a6a5a;
            font-weight: 600;
        }
        .password-masked {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            background: #f3eee7;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            color: #806b55;
            letter-spacing: 2px;
        }
        .password-masked .mask-label {
            font-size: 11px;
            color: #806b55;
            letter-spacing: 1px;
        }
        .table-wrap {
            overflow-x: auto;
            border: 1px solid #e9e2d9;
            border-radius: 12px;
            background: #fff;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .table th, .table td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #ece6de;
            vertical-align: top;
        }
        .table th {
            background: #f3eee7;
            color: #6b5a4a;
            font-weight: 600;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .table tr:last-child td {
            border-bottom: 0;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .status-confirmed {
            background: #eaf4ea;
            color: #28733b;
        }
        .status-cancelled {
            background: #fdf0ec;
            color: #b42318;
        }
        .status-completed {
            background: #eef1f6;
            color: #4b5a70;
        }
        .status-rejected {
            background: #f5e6e6;
            color: #a13b3b;
        }
        .status-checked-in {
            background: #eaf4ea;
            color: #28733b;
        }
        .empty-state {
            text-align: center;
            padding: 40px 15px;
            color: #92877b;
            font-size: 13px;
        }
        .empty-state .icon {
            font-size: 40px;
            margin-bottom: 12px;
            opacity: .5;
        }
        .card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }
        .card-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #40362f;
            margin: 0;
        }
        .card-header h3 i {
            color: #806b57;
            font-size: 18px;
        }
        .btn-ghost {
            background: transparent;
            border: 1px solid #d9cfc2;
            color: #7a6a5a;
            padding: 12px 20px;
            border-radius: 20pxpx;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-ghost:hover {
            border-color: #806b57;
            color: #806b57;
            background: #f3eee7;
        }
        .text-danger {
            color: #b42318;
            font-size: 12px;
        }
        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            color: #6b5a4a;
            margin-bottom: 7px;
        }
        .form-group label i {
            color: #806b57;
            font-size: 13px;
            flex-shrink: 0;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #806b57;
            box-shadow: 0 0 0 3px rgba(128, 107, 87, 0.15);
        }
        @media (max-width: 750px) {
            .account-header {
                flex-direction: column;
                align-items: stretch;
            }
            .account-nav {
                justify-content: stretch;
            }
            .account-nav a {
                flex: 1 1 auto;
                justify-content: center;
            }
            .account-logout {
                justify-content: stretch;
            }
            .account-avatar {
                flex: 1 1 100%;
            }
            .account-content {
                padding: 20px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 480px) {
            .account-wrapper {
                padding: 16px 12px 50px;
            }
            .account-content {
                padding: 16px;
            }
            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<main class="account-wrapper">

    <div class="account-card">

        <div class="account-header">

            <div class="account-header-action">
                <a href="<?php echo e(route('home')); ?>" class="header-home-btn">
                    <i class="fa-solid fa-home"></i>
                    <span class="header-action-text">⮜ Home</span>
                </a>
            </div>

            <div class="account-avatar">
                <?php if(Auth::user()->foto_profil): ?>
                    <img src="<?php echo e(asset('storage/' . Auth::user()->foto_profil)); ?>" alt="Avatar">
                <?php else: ?>
                    <span class="avatar-initial"><?php echo e(strtoupper(substr(Auth::user()->nama, 0, 1))); ?></span>
                <?php endif; ?>
                <div class="avatar-info">
                    <div class="name"><?php echo e(Auth::user()->nama); ?></div>
                    <div class="role"><?php echo e(ucfirst(Auth::user()->role)); ?></div>
                </div>
            </div>

            <nav class="account-nav">
                <a href="<?php echo e(route('customer.profile')); ?>" class="<?php echo e(request()->routeIs('customer.profile') ? 'active' : ''); ?>">Profile</a>
                <a href="<?php echo e(route('customer.reservations')); ?>" class="<?php echo e(request()->routeIs('customer.reservations') ? 'active' : ''); ?>">My Reservation</a>
                <a href="<?php echo e(route('customer.history')); ?>" class="<?php echo e(request()->routeIs('customer.history') ? 'active' : ''); ?>">History Reservation</a>
            </nav>

            <div class="account-logout">
                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="logout-btn">
                        <i class="fa-solid fa-sign-out"></i> Logout
                    </button>
                </form>
            </div>

        </div>

        <div class="account-content">
            <?php echo $__env->yieldContent('content'); ?>
        </div>

    </div>

</main>

</body>
</html>
<?php /**PATH D:\JIYH\UKK\seralyn-laravel\resources\views/customer/layout.blade.php ENDPATH**/ ?>