@extends('layouts.app')

@section('title', 'Ana Sayfa - Grand Hotel')

@section('content')

<style>
    .hero {
        background:
            linear-gradient(
                rgba(20, 40, 60, 0.55),
                rgba(20, 40, 60, 0.70)
            ),
            url('{{ asset("images/hotel.jpg") }}');

        background-color: #14283c;
        background-size: cover;
        background-position: center;
        min-height: 550px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
    }

    .room-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: 0.3s;
    }

    .room-card:hover {
        transform: translateY(-5px);
    }

    .room-image {
        width: 100%;
        height: 240px;
        object-fit: cover;
    }

    .room-image-placeholder {
        height: 240px;
        background-color: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #d4af37;
        font-size: 65px;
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

    .section-title {
        color: #14283c;
        font-weight: bold;
    }

    html {
        scroll-behavior: smooth;
    }
</style>

<!-- Karşılama alanı -->
<section class="hero">

    <div class="container">

        <div class="text-warning fs-3 mb-3">

            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>

        </div>

        <h1 class="display-3 fw-bold">

            Grand Hotel

        </h1>

        <p class="fs-4">

            Konfor, huzur ve unutulmaz bir tatil

        </p>

        <a href="#odalar"
           class="btn btn-gold btn-lg px-4">

            <i class="bi bi-door-open"></i>
            Odalarımızı Keşfedin

        </a>

        <a href="#rezervasyon"
           class="btn btn-outline-light btn-lg px-4">

            <i class="bi bi-calendar-check"></i>
            Rezervasyon Yap

        </a>

    </div>

</section>

<!-- Rezervasyon ve oda arama -->
<section class="container my-5" id="rezervasyon">

    <div class="card shadow border-0 p-4 rounded-4">

        <h3 class="text-center section-title mb-4">

            <i class="bi bi-calendar-check"></i>
            Rezervasyon Yap

        </h3>

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('home') }}#odalar"
              method="GET">

            <div class="row g-3">

                <!-- Giriş tarihi -->
                <div class="col-md-3">

                    <label for="check_in" class="form-label">

                        Giriş Tarihi

                    </label>

                    <input type="date"
                           name="check_in"
                           id="check_in"
                           class="form-control"
                           min="{{ now()->format('Y-m-d') }}"
                           value="{{ old('check_in', request('check_in', now()->format('Y-m-d'))) }}"
                           required>

                </div>

                <!-- Çıkış tarihi -->
                <div class="col-md-3">

                    <label for="check_out" class="form-label">

                        Çıkış Tarihi

                    </label>

                    <input type="date"
                           name="check_out"
                           id="check_out"
                           class="form-control"
                           min="{{ now()->addDay()->format('Y-m-d') }}"
                           value="{{ old('check_out', request('check_out', now()->addDay()->format('Y-m-d'))) }}"
                           required>

                </div>

                <!-- Misafir sayısı -->
                <div class="col-md-3">

                    <label for="guests" class="form-label">

                        Misafir Sayısı

                    </label>

                    <select name="guests"
                            id="guests"
                            class="form-select"
                            required>

                        @for ($i = 1; $i <= 4; $i++)

                            <option value="{{ $i }}"
                                @selected(old('guests', request('guests', 1)) == $i)>

                                {{ $i }} Kişi

                            </option>

                        @endfor

                    </select>

                </div>

                <!-- Oda ara butonu -->
                <div class="col-md-3 d-flex align-items-end">

                    <button type="submit"
                            class="btn btn-gold w-100">

                        <i class="bi bi-search"></i>
                        Oda Ara

                    </button>

                </div>

            </div>

        </form>

    </div>

</section>

<!-- Odalar -->
<section class="container my-5" id="odalar">

    @if ($searched ?? false)

        <h2 class="text-center section-title mb-4">

            Müsait Odalar

        </h2>

        <div class="alert alert-info">

            <div class="d-flex flex-wrap
                        justify-content-between
                        align-items-center gap-3">

                <div>

                    <i class="bi bi-calendar-check"></i>

                    <strong>Giriş:</strong>

                    {{ \Carbon\Carbon::parse(request('check_in'))->format('d.m.Y') }}

                    &nbsp; | &nbsp;

                    <strong>Çıkış:</strong>

                    {{ \Carbon\Carbon::parse(request('check_out'))->format('d.m.Y') }}

                    &nbsp; | &nbsp;

                    <strong>Misafir:</strong>

                    {{ request('guests') }} Kişi

                    <div class="mt-2">

                        <strong>{{ $rooms->count() }}</strong>
                        müsait oda bulundu.

                    </div>

                </div>

                <a href="{{ route('home') }}#odalar"
                   class="btn btn-outline-primary btn-sm">

                    <i class="bi bi-arrow-counterclockwise"></i>
                    Tüm Odaları Göster

                </a>

            </div>

        </div>

    @else

        <h2 class="text-center section-title mb-2">

            Odalarımız

        </h2>

        <p class="text-center text-muted mb-4">

            Konforlu ve şık odalarımızı keşfedin.

        </p>

    @endif

    <div class="row g-4">

        @forelse ($rooms as $room)

            @php

                // Oda türüne göre varsayılan fotoğraf
                $defaultImage = match($room->roomType->name) {

                    'Standart Oda' => 'standard.jpg',

                    'Deluxe Oda' => 'deluxe.jpg',

                    'Suit Oda' => 'suite.jpg',

                    default => 'standard.jpg'

                };

                // Fotoğrafın konumunu belirle
                $imageUrl = null;

                if (
                    $room->image &&
                    \Illuminate\Support\Facades\Storage::disk('public')->exists($room->image)
                ) {

                    $imageUrl = asset('storage/' . $room->image);

                } elseif (
                    file_exists(public_path('images/' . $defaultImage))
                ) {

                    $imageUrl = asset('images/' . $defaultImage);

                }

            @endphp

            <div class="col-md-6 col-lg-4">

                <div class="card room-card shadow h-100">

                    <!-- Oda fotoğrafı -->
                    @if ($imageUrl)

                        <img src="{{ $imageUrl }}"
                             class="room-image"
                             alt="{{ $room->roomType->name }} - {{ $room->room_number }}"
                             loading="lazy">

                    @else

                        <div class="room-image-placeholder">

                            <i class="bi bi-door-open"></i>

                        </div>

                    @endif

                    <div class="card-body text-center p-4">

                        <h4 class="fw-bold">

                            {{ $room->roomType->name }}

                        </h4>

                        <p class="text-muted">

                            Oda No: {{ $room->room_number }}

                        </p>

                        <p>

                            {{ $room->roomType->description }}

                        </p>

                        <p>

                            <i class="bi bi-people"></i>

                            {{ $room->roomType->capacity }} Kişilik

                        </p>

                        <h5 class="text-success fw-bold">

                            {{ number_format($room->price, 2, ',', '.') }}

                            TL / Gece

                        </h5>

                        <!-- Oda durumu -->
                        @if ($searched ?? false)

                            <span class="badge bg-success">

                                <i class="bi bi-check-circle"></i>
                                Seçilen Tarihlerde Müsait

                            </span>

                            @php

                                $nights = \Carbon\Carbon::parse(request('check_in'))
                                    ->diffInDays(
                                        \Carbon\Carbon::parse(request('check_out'))
                                    );

                                $totalPrice = $nights * $room->price;

                            @endphp

                            <div class="bg-light rounded p-3 mt-3">

                                <p class="mb-1 text-muted">

                                    {{ $nights }} Gece Konaklama

                                </p>

                                <h5 class="fw-bold text-success mb-0">

                                    {{ number_format($totalPrice, 2, ',', '.') }}

                                    TL

                                </h5>

                            </div>

                        @elseif ($room->status === 'available')

                            <span class="badge bg-success">

                                Hizmete Açık

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Bakımda

                            </span>

                        @endif

                        <!-- Oda detayları -->
                        <div class="mt-3">

                            <a href="{{ route('rooms.show', $room->id) }}"
                               class="btn btn-gold w-100">

                                <i class="bi bi-info-circle"></i>
                                Oda Detayları

                            </a>

                        </div>

                        <!-- Rezervasyon butonu -->
                        @if (($searched ?? false) && $room->status === 'available')

                            @auth

                                @if (auth()->user()->isCustomer())

                                    <a href="{{ route('reservations.create', [
                                        'id' => $room->id,
                                        'check_in' => request('check_in'),
                                        'check_out' => request('check_out'),
                                        'guests' => request('guests')
                                    ]) }}"
                                       class="btn btn-success w-100 mt-2">

                                        <i class="bi bi-calendar-check"></i>
                                        Rezervasyon Yap

                                    </a>

                                @endif

                            @else

                                <a href="{{ route('login') }}"
                                   class="btn btn-success w-100 mt-2">

                                    <i class="bi bi-box-arrow-in-right"></i>
                                    Giriş Yap ve Rezervasyon Oluştur

                                </a>

                            @endauth

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-warning text-center p-4">

                    <i class="bi bi-exclamation-triangle fs-2"></i>

                    @if ($searched ?? false)

                        <h5 class="mt-3">

                            Müsait oda bulunamadı.

                        </h5>

                        <p>

                            Seçtiğiniz tarihlerde ve misafir
                            sayısına uygun müsait oda bulunmamaktadır.

                        </p>

                        <a href="#rezervasyon"
                           class="btn btn-warning">

                            Tekrar Ara

                        </a>

                    @else

                        <p class="mt-3 mb-0">

                            Henüz oda eklenmemiş.

                        </p>

                    @endif

                </div>

            </div>

        @endforelse

    </div>

</section>

<!-- İletişim -->
<section class="bg-white py-5" id="iletisim">

    <div class="container text-center">

        <h2 class="section-title">

            İletişim

        </h2>

        <p>

            <i class="bi bi-geo-alt"></i>

            Grand Hotel - Türkiye

        </p>

        <p>

            <i class="bi bi-envelope"></i>

            info@example.com

        </p>

    </div>

</section>

<!-- Tarih kontrolü -->
<script>

    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');

    function updateCheckout() {

        if (!checkIn.value) {

            return;

        }

        const date = new Date(
            checkIn.value + 'T00:00:00Z'
        );

        date.setUTCDate(date.getUTCDate() + 1);

        const minimumDate = date
            .toISOString()
            .split('T')[0];

        checkOut.min = minimumDate;

        if (!checkOut.value || checkOut.value < minimumDate) {

            checkOut.value = minimumDate;

        }

    }

    checkIn.addEventListener('change', updateCheckout);

    updateCheckout();

</script>

@endsection