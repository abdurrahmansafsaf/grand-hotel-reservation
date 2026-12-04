@extends('layouts.admin')

@section('title', 'Oda Yönetimi - Grand Hotel')

@section('page-title', 'Oda Yönetimi')

@section('content')

<style>

    .room-thumbnail {
        width: 110px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
    }

    .room-placeholder {
        width: 110px;
        height: 80px;
        background-color: #e2e8f0;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        color: #d4af37;
    }

</style>

<div class="container-fluid p-0">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <h2 class="fw-bold">

            <i class="bi bi-building"></i>
            Oda Yönetimi

        </h2>

        <a href="{{ route('rooms.create') }}"
           class="btn btn-success">

            <i class="bi bi-plus-circle"></i>
            Yeni Oda Ekle

        </a>

    </div>

    <!-- Başarı mesajı -->
    @if (session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="bi bi-check-circle"></i>

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    <!-- Hata mesajı -->
    @if (session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="bi bi-exclamation-triangle"></i>

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    <!-- İstatistikler -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">

            <div class="card stat-card bg-primary text-white
                        border-0 shadow-sm p-4">

                <i class="bi bi-door-open fs-2"></i>

                <h5 class="mt-2">Toplam Oda</h5>

                <h2>{{ $rooms->count() }}</h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card stat-card bg-success text-white
                        border-0 shadow-sm p-4">

                <i class="bi bi-check-circle fs-2"></i>

                <h5 class="mt-2">Hizmete Açık</h5>

                <h2>

                    {{ $rooms->where('status', 'available')->count() }}

                </h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card stat-card bg-danger text-white
                        border-0 shadow-sm p-4">

                <i class="bi bi-tools fs-2"></i>

                <h5 class="mt-2">Bakımda</h5>

                <h2>

                    {{ $rooms->where('status', 'maintenance')->count() }}

                </h2>

            </div>

        </div>

    </div>

    <!-- Oda listesi -->
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header text-white p-3"
             style="background-color: #14283c;">

            <h5 class="mb-0">

                <i class="bi bi-list-ul"></i>
                Oda Listesi

            </h5>

        </div>

        <div class="card-body">

            <!-- Oda arama -->
            <div class="mb-4">

                <div class="input-group">

                    <span class="input-group-text">

                        <i class="bi bi-search"></i>

                    </span>

                    <input type="text"
                           id="roomSearch"
                           class="form-control"
                           placeholder="Oda numarası, oda türü veya durum ara...">

                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle"
                       id="roomTable">

                    <thead class="table-light">

                        <tr>

                            <th>ID</th>
                            <th>Fotoğraf</th>
                            <th>Oda No</th>
                            <th>Oda Türü</th>
                            <th>Kapasite</th>
                            <th>Gecelik Fiyat</th>
                            <th>Durum</th>
                            <th>İşlemler</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($rooms as $room)

                            @php

                                $defaultImage = match($room->roomType->name) {

                                    'Standart Oda' => 'standard.jpg',

                                    'Deluxe Oda' => 'deluxe.jpg',

                                    'Suit Oda' => 'suite.jpg',

                                    default => 'standard.jpg'

                                };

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

                            <tr class="room-row">

                                <td>

                                    #{{ $room->id }}

                                </td>

                                <!-- Oda fotoğrafı -->
                                <td>

                                    @if ($imageUrl)

                                        <a href="{{ $imageUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer">

                                            <img src="{{ $imageUrl }}"
                                                 class="room-thumbnail"
                                                 alt="{{ $room->roomType->name }} - {{ $room->room_number }}"
                                                 loading="lazy">

                                        </a>

                                    @else

                                        <div class="room-placeholder">

                                            <i class="bi bi-door-open"></i>

                                        </div>

                                    @endif

                                </td>

                                <td class="fw-bold">

                                    {{ $room->room_number }}

                                </td>

                                <td>

                                    {{ $room->roomType->name }}

                                </td>

                                <td>

                                    <i class="bi bi-people"></i>

                                    {{ $room->roomType->capacity }} Kişi

                                </td>

                                <td class="fw-bold text-success">

                                    {{ number_format($room->price, 2, ',', '.') }}

                                    TL

                                </td>

                                <!-- Oda durumu -->
                                <td>

                                    @if ($room->status === 'available')

                                        <span class="badge bg-success">

                                            Hizmete Açık

                                        </span>

                                    @else

                                        <span class="badge bg-danger">

                                            Bakımda

                                        </span>

                                    @endif

                                </td>

                                <!-- İşlemler -->
                                <td>

                                    <div class="d-flex flex-wrap gap-2">

                                        <!-- Görüntüle -->
                                        <a href="{{ route('rooms.show', $room->id) }}"
                                           class="btn btn-info btn-sm"
                                           title="Görüntüle">

                                            <i class="bi bi-eye"></i>

                                        </a>

                                        <!-- Düzenle -->
                                        <a href="{{ route('rooms.edit', $room->id) }}"
                                           class="btn btn-warning btn-sm"
                                           title="Düzenle">

                                            <i class="bi bi-pencil"></i>

                                        </a>

                                        <!-- Sil -->
                                        <form action="{{ route('rooms.destroy', $room->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Bu odayı silmek istediğinizden emin misiniz?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    title="Sil">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8"
                                    class="text-center text-muted py-5">

                                    <i class="bi bi-door-closed fs-1"></i>

                                    <p class="mt-2 mb-0">

                                        Henüz oda eklenmemiş.

                                    </p>

                                </td>

                            </tr>

                        @endforelse

                        <tr id="noResults" class="d-none">

                            <td colspan="8"
                                class="text-center text-muted py-4">

                                Aramanıza uygun oda bulunamadı.

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <a href="{{ route('home') }}"
       class="btn btn-secondary mt-4">

        <i class="bi bi-arrow-left"></i>
        Ana Sayfaya Dön

    </a>

</div>

<!-- Oda arama işlemi -->
<script>

    const roomSearch = document.getElementById('roomSearch');

    const roomRows = document.querySelectorAll('.room-row');

    const noResults = document.getElementById('noResults');

    roomSearch.addEventListener('input', function () {

        const searchValue = this.value
            .trim()
            .toLocaleLowerCase('tr-TR');

        let visibleCount = 0;

        roomRows.forEach(function (row) {

            const text = row.textContent
                .toLocaleLowerCase('tr-TR');

            const matched = text.includes(searchValue);

            row.classList.toggle('d-none', !matched);

            if (matched) {

                visibleCount++;

            }

        });

        noResults.classList.toggle(
            'd-none',
            visibleCount > 0 || roomRows.length === 0
        );

    });

</script>

@endsection