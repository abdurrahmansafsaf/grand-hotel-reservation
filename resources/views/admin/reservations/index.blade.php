@extends('layouts.admin')

@section('title', 'Rezervasyon Yönetimi - Grand Hotel')

@section('page-title', 'Rezervasyon Yönetimi')

@section('content')

<div class="container-fluid p-0">

    <h2 class="fw-bold mb-4">

        <i class="bi bi-calendar-check"></i>
        Rezervasyon Yönetimi

    </h2>

    <p class="text-muted">

        Müşterilerin rezervasyonlarını görüntüleyin,
        onaylayın veya reddedin.

    </p>

    <!-- Başarı mesajı -->
    @if(session('success'))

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
    @if(session('error'))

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

        @foreach ([
            ['Toplam', $reservations->count(), 'primary', 'calendar'],
            ['Bekleyen', $reservations->where('status', 'pending')->count(), 'warning', 'hourglass-split'],
            ['Onaylanan', $reservations->where('status', 'confirmed')->count(), 'success', 'check-circle'],
            ['Reddedilen', $reservations->where('status', 'rejected')->count(), 'danger', 'x-circle'],
            ['İptal Edilen', $reservations->where('status', 'cancelled')->count(), 'secondary', 'calendar-x'],
            ['Tamamlanan', $reservations->where('status', 'completed')->count(), 'info', 'clipboard-check']
        ] as $stat)

            <div class="col-6 col-md-4 col-xl-2">

                <div class="card stat-card border-0 shadow-sm h-100">

                    <div class="card-body text-center">

                        <i class="bi bi-{{ $stat[3] }} text-{{ $stat[2] }}"
                           style="font-size: 30px;">
                        </i>

                        <h6 class="mt-2">

                            {{ $stat[0] }}

                        </h6>

                        <h2 class="fw-bold text-{{ $stat[2] }}">

                            {{ $stat[1] }}

                        </h2>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

    <!-- Rezervasyon tablosu -->
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header text-white p-3"
             style="background-color: #14283c;">

            <h5 class="mb-0">

                <i class="bi bi-list-ul"></i>
                Tüm Rezervasyonlar

            </h5>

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
                            <th>Misafir</th>
                            <th>Toplam Ücret</th>
                            <th>Durum</th>
                            <th>İşlemler</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($reservations as $reservation)

                            <tr>

                                <td>

                                    #{{ $reservation->id }}

                                </td>

                                <td>

                                    <strong>

                                        {{ $reservation->user->name }}

                                    </strong>

                                    <div class="small text-muted">

                                        {{ $reservation->user->email }}

                                    </div>

                                </td>

                                <td>

                                    <strong>

                                        {{ $reservation->room->room_number }}

                                    </strong>

                                    <div class="small text-muted">

                                        {{ $reservation->room->roomType->name }}

                                    </div>

                                </td>

                                <td>

                                    {{ \Carbon\Carbon::parse($reservation->check_in)->format('d.m.Y') }}

                                </td>

                                <td>

                                    {{ \Carbon\Carbon::parse($reservation->check_out)->format('d.m.Y') }}

                                </td>

                                <td>

                                    {{ $reservation->guests }} Kişi

                                </td>

                                <td class="fw-bold text-success">

                                    {{ number_format($reservation->total_price, 2, ',', '.') }}

                                    TL

                                </td>

                                <!-- Rezervasyon durumu -->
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

                                            <span class="badge bg-secondary">

                                                Bilinmiyor

                                            </span>

                                    @endswitch

                                </td>

                                <!-- Yönetici işlemleri -->
                                <td>

                                    @if ($reservation->status === 'pending')

                                        <div class="d-flex flex-wrap gap-2">

                                            <!-- Onaylama -->
                                            <form method="POST"
                                                  action="{{ route('admin.reservations.confirm', $reservation->id) }}"
                                                  onsubmit="return confirm('Rezervasyon onaylansın mı?')">

                                                @csrf

                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-success btn-sm">

                                                    <i class="bi bi-check-lg"></i>

                                                    Onayla

                                                </button>

                                            </form>

                                            <!-- Reddetme -->
                                            <form method="POST"
                                                  action="{{ route('admin.reservations.reject', $reservation->id) }}"
                                                  onsubmit="return confirm('Rezervasyon reddedilsin mi?')">

                                                @csrf

                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">

                                                    <i class="bi bi-x-lg"></i>

                                                    Reddet

                                                </button>

                                            </form>

                                        </div>

                                    @elseif (
                                        $reservation->status === 'confirmed'
                                        && \Carbon\Carbon::parse($reservation->check_out)->toDateString() <= now()->toDateString()
                                    )

                                        <!-- Tamamlama -->
                                        <form method="POST"
                                              action="{{ route('admin.reservations.complete', $reservation->id) }}"
                                              onsubmit="return confirm('Rezervasyon tamamlandı olarak işaretlensin mi?')">

                                            @csrf

                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-primary btn-sm">

                                                <i class="bi bi-clipboard-check"></i>

                                                Tamamla

                                            </button>

                                        </form>

                                    @else

                                        <span class="text-muted small">

                                            İşlem yok

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9"
                                    class="text-center text-muted py-5">

                                    <i class="bi bi-calendar-x"
                                       style="font-size: 50px;">
                                    </i>

                                    <h5 class="mt-3">

                                        Henüz rezervasyon bulunmamaktadır.

                                    </h5>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection