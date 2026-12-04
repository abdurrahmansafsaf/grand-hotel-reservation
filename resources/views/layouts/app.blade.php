<!DOCTYPE html>
<html lang="tr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Grand Hotel')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>

        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        .navbar {
            background-color: #14283c;
        }

        .navbar-brand {
            color: #d4af37 !important;
            font-size: 26px;
            font-weight: bold;
        }

        .navbar .nav-link {
            color: white !important;
        }

        .navbar .nav-link:hover {
            color: #d4af37 !important;
        }

        .btn-gold {
            background-color: #d4af37;
            color: #14283c;
            font-weight: bold;
        }

        .btn-gold:hover {
            background-color: #b8962e;
            color: white;
        }

        footer {
            background-color: #14283c;
            color: white;
            padding: 25px;
        }

    </style>

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <a class="navbar-brand"
               href="{{ route('home') }}">

                <i class="bi bi-buildings"></i>
                Grand Hotel

            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu"
                    aria-expanded="false"
                    aria-label="Menüyü aç">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                 id="navbarMenu">

                <!-- Sol Menü -->
                <ul class="navbar-nav me-auto">

                    <li class="nav-item">

                        <a class="nav-link"
                           href="{{ route('home') }}">

                            Ana Sayfa

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="{{ route('home') }}#odalar">

                            Odalar

                        </a>

                    </li>

                    <li class="nav-item">

                        <a class="nav-link"
                           href="{{ route('home') }}#rezervasyon">

                            Rezervasyon

                        </a>

                    </li>

                    <!-- Müşteri Rezervasyonları -->
                    @auth

                        @if (auth()->user()->isCustomer())

                            <li class="nav-item">

                                <a class="nav-link"
                                   href="{{ route('reservations.index') }}">

                                    <i class="bi bi-calendar-check"></i>
                                    Rezervasyonlarım

                                </a>

                            </li>

                        @endif

                    @endauth

                    <li class="nav-item">

                        <a class="nav-link"
                           href="{{ route('home') }}#iletisim">

                            İletişim

                        </a>

                    </li>

                </ul>

                <!-- Sağ Menü -->
                <ul class="navbar-nav align-items-lg-center gap-2">

                    @guest

                        <!-- Giriş yapmamış kullanıcı -->

                        <li class="nav-item">

                            <a href="{{ route('login') }}"
                               class="btn btn-outline-light">

                                <i class="bi bi-box-arrow-in-right"></i>
                                Giriş Yap

                            </a>

                        </li>

                        <li class="nav-item">

                            <a href="{{ route('register') }}"
                               class="btn btn-gold">

                                <i class="bi bi-person-plus"></i>
                                Kayıt Ol

                            </a>

                        </li>

                    @endguest

                    @auth

                        <!-- Yönetici menüsü -->
                        @if (auth()->user()->isAdmin())

                            <li class="nav-item">

                                <a href="{{ route('admin.dashboard') }}"
                                   class="btn btn-gold">

                                    <i class="bi bi-speedometer2"></i>
                                    Yönetim Paneli

                                </a>

                            </li>

                        @endif

                        <!-- Kullanıcı menüsü -->
                        <li class="nav-item dropdown">

                            <a class="nav-link dropdown-toggle"
                               href="#"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-expanded="false">

                                <i class="bi bi-person-circle"></i>

                                {{ auth()->user()->name }}

                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">

                                <!-- Kullanıcı rolü -->
                                <li>

                                    <span class="dropdown-item-text text-muted">

                                        @if (auth()->user()->isAdmin())

                                            Yönetici

                                        @else

                                            Müşteri

                                        @endif

                                    </span>

                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <!-- Müşteri işlemleri -->
                                @if (auth()->user()->isCustomer())

                                    <li>

                                        <a class="dropdown-item"
                                           href="{{ route('reservations.index') }}">

                                            <i class="bi bi-calendar-check"></i>
                                            Rezervasyonlarım

                                        </a>

                                    </li>

                                @endif

                                <!-- Yönetici işlemleri -->
                                @if (auth()->user()->isAdmin())

                                    <li>

                                        <a class="dropdown-item"
                                           href="{{ route('admin.dashboard') }}">

                                            <i class="bi bi-speedometer2"></i>
                                            Yönetim Paneli

                                        </a>

                                    </li>

                                    <li>

                                        <a class="dropdown-item"
                                           href="{{ route('rooms.manage') }}">

                                            <i class="bi bi-door-open"></i>
                                            Oda Yönetimi

                                        </a>

                                    </li>

                                @endif

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <!-- Çıkış işlemi -->
                                <li>

                                    <form action="{{ route('logout') }}"
                                          method="POST">

                                        @csrf

                                        <button type="submit"
                                                class="dropdown-item text-danger">

                                            <i class="bi bi-box-arrow-right"></i>
                                            Çıkış Yap

                                        </button>

                                    </form>

                                </li>

                            </ul>

                        </li>

                    @endauth

                </ul>

            </div>

        </div>

    </nav>

    <!-- Sayfa içeriği -->
    <main>

        <!-- Başarı mesajı -->
        @if (session('success'))

            <div class="container mt-3">

                <div class="alert alert-success alert-dismissible fade show"
                     role="alert">

                    <i class="bi bi-check-circle-fill me-2"></i>

                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Kapat">

                    </button>

                </div>

            </div>

        @endif

        <!-- Hata mesajı -->
        @if (session('error'))

            <div class="container mt-3">

                <div class="alert alert-danger alert-dismissible fade show"
                     role="alert">

                    <i class="bi bi-exclamation-triangle-fill me-2"></i>

                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Kapat">

                    </button>

                </div>

            </div>

        @endif

        @yield('content')

    </main>

    <!-- Footer -->
    <footer class="text-center">

        <h5 style="color: #d4af37;">

            <i class="bi bi-buildings"></i>
            Grand Hotel

        </h5>

        <p>Konfor, huzur ve kaliteli hizmet</p>

        <p class="mb-0">

            &copy; {{ date('Y') }} Grand Hotel.
            Tüm hakları saklıdır.

        </p>

    </footer>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>