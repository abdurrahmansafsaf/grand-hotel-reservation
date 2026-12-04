@extends('layouts.admin')

@section('title', 'Dashboard - Grand Hotel')

@section('page-title', 'Dashboard')

@section('content')

<!-- Karşılama -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <h3 class="fw-bold">
            Hoş Geldiniz, {{ auth()->user()->name }}
        </h3>

        <p class="text-muted mb-0">
            Grand Hotel yönetim sistemine hoş geldiniz.
        </p>

    </div>
</div>

<!-- Oda ve Müşteri İstatistikleri -->
<h5 class="fw-bold mb-3">Genel İstatistikler</h5>

<div class="row g-4 mb-4">

    @foreach ([
        ['Toplam Oda', $totalRooms, 'building', 'primary'],
        ['Hizmete Açık', $availableRooms, 'check-circle', 'success'],
        ['Bakımdaki Odalar', $maintenanceRooms, 'tools', 'danger'],
        ['Toplam Müşteri', $totalCustomers, 'people', 'info']
    ] as $item)

        <div class="col-md-6 col-xl-3">

            <div class="card stat-card shadow-sm h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between">

                        <div>

                            <p class="text-muted">
                                {{ $item[0] }}
                            </p>

                            <h2 class="fw-bold text-{{ $item[3] }}">
                                {{ $item[1] }}
                            </h2>

                        </div>

                        <i class="bi bi-{{ $item[2] }}
                                  fs-1 text-{{ $item[3] }}">
                        </i>

                    </div>

                </div>

            </div>

        </div>

    @endforeach

</div>

<!-- Rezervasyon İstatistikleri -->
<h5 class="fw-bold mb-3">Rezervasyon İstatistikleri</h5>

<div class="row g-3 mb-4">

    @foreach ([
        ['Toplam', $totalReservations, 'primary'],
        ['Bekleyen', $pendingReservations, 'warning'],
        ['Onaylanan', $confirmedReservations, 'success'],
        ['Reddedilen', $rejectedReservations, 'danger'],
        ['İptal Edilen', $cancelledReservations, 'secondary'],
        ['Tamamlanan', $completedReservations, 'info']
    ] as $item)

        <div class="col-6 col-md-4 col-xl-2">

            <div class="card stat-card shadow-sm h-100">

                <div class="card-body text-center">

                    <p>{{ $item[0] }}</p>

                    <h2 class="fw-bold text-{{ $item[2] }}">
                        {{ $item[1] }}
                    </h2>

                </div>

            </div>

        </div>

    @endforeach

</div>

<!-- Gelir İstatistikleri -->
<h5 class="fw-bold mb-3">Gelir İstatistikleri</h5>

<div class="row g-4 mb-4">

    <div class="col-md-6">

        <div class="card stat-card shadow-sm h-100">

            <div class="card-body p-4">

                <i class="bi bi-cash-stack fs-2 text-success"></i>

                <h5 class="mt-3">Tamamlanan Rezervasyon Geliri</h5>

                <h2 class="fw-bold text-success">

                    {{ number_format($totalRevenue, 2, ',', '.') }} TL

                </h2>

                <small class="text-muted">
                    Tamamlanan rezervasyonların toplam tutarı
                </small>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card stat-card shadow-sm h-100">

            <div class="card-body p-4">

                <i class="bi bi-wallet2 fs-2 text-primary"></i>

                <h5 class="mt-3">Beklenen Gelir</h5>

                <h2 class="fw-bold text-primary">

                    {{ number_format($expectedRevenue, 2, ',', '.') }} TL

                </h2>

                <small class="text-muted">
                    Onaylanan rezervasyonların toplam tutarı
                </small>

            </div>

        </div>

    </div>

</div>

<!-- Son Rezervasyonlar -->
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header text-white p-3"
         style="background-color: #14283c;">

        <div class="d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                <i class="bi bi-calendar-check"></i>
                Son Rezervasyonlar
            </h5>

            <a href="{{ route('admin.reservations.index') }}"
               class="btn btn-warning btn-sm">

                Tüm Rezervasyonlar

            </a>

        </div>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>
                        <th>ID</th>
                        <th>Müşteri</th>
                        <th>Oda</th>
                        <th>Giriş</th>
                        <th>Çıkış</th>
                        <th>Tutar</th>
                        <th>Durum</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($latestReservations as $reservation)

                        <tr>

                            <td>#{{ $reservation->id }}</td>

                            <td>
                                {{ $reservation->user->name }}
                            </td>

                            <td>
                                {{ $reservation->room->room_number }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($reservation->check_in)->format('d.m.Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($reservation->check_out)->format('d.m.Y') }}
                            </td>

                            <td class="text-success fw-bold">

                                {{ number_format($reservation->total_price, 2, ',', '.') }} TL

                            </td>

                            <td>

                                @switch($reservation->status)

                                    @case('pending')
                                        <span class="badge bg-warning text-dark">
                                            Onay Bekliyor
                                        </span>
                                        @break

                                    @case('confirmed')
                                        <span class="badge bg-success">
                                            Onaylandı
                                        </span>
                                        @break

                                    @case('rejected')
                                        <span class="badge bg-danger">
                                            Reddedildi
                                        </span>
                                        @break

                                    @case('cancelled')
                                        <span class="badge bg-secondary">
                                            İptal Edildi
                                        </span>
                                        @break

                                    @case('completed')
                                        <span class="badge bg-info text-dark">
                                            Tamamlandı
                                        </span>
                                        @break

                                    @default
                                        <span class="badge bg-dark">
                                            Bilinmiyor
                                        </span>

                                @endswitch

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="text-center">
                                Henüz rezervasyon bulunmuyor.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- Son Eklenen Odalar -->
<div class="card border-0 shadow-sm">

    <div class="card-header text-white p-3"
         style="background-color: #14283c;">

        <div class="d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                <i class="bi bi-door-open"></i>
                Son Eklenen Odalar
            </h5>

            <a href="{{ route('rooms.manage') }}"
               class="btn btn-warning btn-sm">

                Tüm Odalar

            </a>

        </div>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>
                        <th>Oda No</th>
                        <th>Oda Türü</th>
                        <th>Kapasite</th>
                        <th>Fiyat</th>
                        <th>Durum</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($latestRooms as $room)

                        <tr>

                            <td>{{ $room->room_number }}</td>

                            <td>{{ $room->roomType->name }}</td>

                            <td>
                                {{ $room->roomType->capacity }} Kişi
                            </td>

                            <td>
                                {{ number_format($room->price, 2, ',', '.') }} TL
                            </td>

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

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center">
                                Henüz oda eklenmemiş.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection