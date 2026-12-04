@extends('layouts.app')

@section('title', 'Oda Detayları - Grand Hotel')

@section('content')

<style>

    .room-detail-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
    }

    .room-detail-image {
        width: 100%;
        height: 100%;
        min-height: 400px;
        object-fit: cover;
    }

    .room-image-placeholder {
        min-height: 400px;
        background-color: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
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

</style>

@php

    // Oda türüne göre varsayılan fotoğraf
    $defaultImage = match($room->roomType->name) {

        'Standart Oda' => 'standard.jpg',

        'Deluxe Oda' => 'deluxe.jpg',

        'Suit Oda' => 'suite.jpg',

        default => 'standard.jpg'

    };

    $imageUrl = null;

    // Yönetici tarafından yüklenen fotoğraf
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

<div class="container my-5">

    <!-- Geri dön -->
    <a href="{{ route('home') }}#odalar"
       class="btn btn-outline-secondary mb-4">

        <i class="bi bi-arrow-left"></i>
        Odalara Dön

    </a>

    <div class="card room-detail-card shadow">

        <div class="row g-0">

            <!-- Oda fotoğrafı -->
            <div class="col-lg-6">

                @if ($imageUrl)

                    <img src="{{ $imageUrl }}"
                         class="room-detail-image"
                         alt="{{ $room->roomType->name }} - {{ $room->room_number }}">

                @else

                    <div class="room-image-placeholder">

                        <i class="bi bi-door-open"
                           style="font-size: 150px; color: #d4af37;">
                        </i>

                    </div>

                @endif

            </div>

            <!-- Oda bilgileri -->
            <div class="col-lg-6">

                <div class="card-body p-4 p-lg-5">

                    <div class="text-warning mb-2">

                        <i class="bi bi-building"></i>
                        Grand Hotel

                    </div>

                    <h2 class="fw-bold"
                        style="color: #14283c;">

                        {{ $room->roomType->name }}

                    </h2>

                    <p class="text-muted">

                        Oda Numarası: {{ $room->room_number }}

                    </p>

                    <hr>

                    <h5 class="fw-bold">

                        Oda Açıklaması

                    </h5>

                    <p class="text-muted">

                        {{ $room->roomType->description }}

                    </p>

                    <!-- Oda kapasitesi -->
                    <div class="bg-light rounded-3 p-3 mb-3">

                        <i class="bi bi-people fs-4 text-primary"></i>

                        <strong class="ms-2">

                            Kapasite:

                        </strong>

                        {{ $room->roomType->capacity }} Kişi

                    </div>

                    <!-- Oda durumu -->
                    <div class="bg-light rounded-3 p-3 mb-3">

                        <i class="bi bi-info-circle fs-4 text-primary"></i>

                        <strong class="ms-2">

                            Oda Durumu:

                        </strong>

                        @if ($room->status === 'available')

                            <span class="badge bg-success">

                                Hizmete Açık

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Bakımda

                            </span>

                        @endif

                    </div>

                    <hr>

                    <!-- Fiyat -->
                    <p class="text-muted mb-1">

                        Gecelik Konaklama Ücreti

                    </p>

                    <h2 class="text-success fw-bold">

                        {{ number_format($room->price, 2, ',', '.') }}

                        TL

                        <small class="fs-6 text-muted">

                            / Gece

                        </small>

                    </h2>

                    <!-- Rezervasyon işlemleri -->
                    @if ($room->status === 'available')

                        @guest

                            <a href="{{ route('login') }}"
                               class="btn btn-gold btn-lg w-100 mt-3">

                                <i class="bi bi-box-arrow-in-right"></i>

                                Rezervasyon İçin Giriş Yap

                            </a>

                            <p class="text-muted text-center mt-3">

                                Hesabınız yok mu?

                                <a href="{{ route('register') }}">

                                    Kayıt Ol

                                </a>

                            </p>

                        @else

                            @if (auth()->user()->isCustomer())

                                <a href="{{ route('reservations.create', $room->id) }}"
                                   class="btn btn-gold btn-lg w-100 mt-3">

                                    <i class="bi bi-calendar-check"></i>

                                    Rezervasyon Yap

                                </a>

                            @elseif (auth()->user()->isAdmin())

                                <a href="{{ route('rooms.edit', $room->id) }}"
                                   class="btn btn-primary btn-lg w-100 mt-3">

                                    <i class="bi bi-pencil-square"></i>

                                    Odayı Düzenle

                                </a>

                            @endif

                        @endguest

                    @else

                        <button type="button"
                                class="btn btn-secondary btn-lg w-100 mt-3"
                                disabled>

                            <i class="bi bi-tools"></i>

                            Oda Hizmete Kapalı

                        </button>

                    @endif

                    @if ($room->status === 'available')

                        <div class="alert alert-light border mt-3 mb-0">

                            <i class="bi bi-info-circle"></i>

                            Rezervasyon uygunluğu seçilen
                            giriş ve çıkış tarihlerine göre
                            kontrol edilir.

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection