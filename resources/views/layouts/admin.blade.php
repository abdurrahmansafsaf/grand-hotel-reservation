<!DOCTYPE html>
<html lang="tr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Yönetim Paneli')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>

        body {
            background-color: #f1f5f9;
            margin: 0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #14283c;
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            padding: 20px 15px;
            overflow-y: auto;
        }

        .sidebar-brand {
            color: #d4af37;
            font-size: 25px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 7px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #d4af37;
            color: #14283c;
        }

        .sidebar i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            background-color: white;
            padding: 18px 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .content {
            padding: 25px;
        }

        .stat-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        @media (max-width: 768px) {

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content {
                margin-left: 0;
            }

            .content {
                padding: 15px;
            }

        }

    </style>

</head>

<body>

    <!-- SOL MENÜ -->

    <aside class="sidebar">

        <div class="sidebar-brand">

            <i class="bi bi-buildings"></i>
            Grand Hotel

        </div>

        <p class="text-uppercase small text-white-50">

            Yönetim Paneli

        </p>

        <!-- Dashboard -->

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <i class="bi bi-speedometer2"></i>

            Dashboard

        </a>

        <!-- Oda Yönetimi -->

        <a href="{{ route('rooms.manage') }}"
           class="{{ request()->routeIs('rooms.manage', 'rooms.create', 'rooms.edit') ? 'active' : '' }}">

            <i class="bi bi-door-open"></i>

            Oda Yönetimi

        </a>

        <!-- Rezervasyonlar -->

        <a href="{{ route('admin.reservations.index') }}"
           class="{{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">

            <i class="bi bi-calendar-check"></i>

            Rezervasyonlar

        </a>

        <!-- Müşteriler -->

        <a href="{{ route('admin.customers.index') }}"
           class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">

            <i class="bi bi-people"></i>

            Müşteriler

        </a>

        <!-- Ödeme Yönetimi -->

        <a href="{{ route('admin.payments.index') }}"
           class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">

            <i class="bi bi-wallet2"></i>

            Ödeme Yönetimi

        </a>

        <!-- Gelir Raporları -->

        <a href="{{ route('admin.reports.index') }}"
           class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">

            <i class="bi bi-bar-chart"></i>

            Gelir Raporları

        </a>

        <hr>

        <!-- Otel Sitesi -->

        <a href="{{ route('home') }}">

            <i class="bi bi-globe"></i>

            Otel Sitesi

        </a>

        <!-- Çıkış Yap -->

        <form action="{{ route('logout') }}"
              method="POST">

            @csrf

            <button type="submit"
                    class="btn btn-outline-danger w-100 mt-3">

                <i class="bi bi-box-arrow-right"></i>

                Çıkış Yap

            </button>

        </form>

    </aside>

    <!-- ANA İÇERİK -->

    <div class="main-content">

        <!-- ÜST MENÜ -->

        <div class="topbar d-flex justify-content-between align-items-center">

            <h5 class="mb-0">

                @yield('page-title', 'Yönetim Paneli')

            </h5>

            <div>

                <i class="bi bi-person-circle fs-5"></i>

                {{ auth()->user()->name }}

                <span class="badge bg-dark ms-2">

                    Admin

                </span>

            </div>

        </div>

        <!-- SAYFA İÇERİĞİ -->

        <main class="content">

            @yield('content')

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>