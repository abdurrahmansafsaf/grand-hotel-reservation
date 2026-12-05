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
        onaylayın, reddedin, tamamlayın ve yönetin.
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

    <!-- Bilgilendirme -->
    <div class="alert alert-info border-0 shadow-sm">

        <i class="bi bi-info-circle"></i>

        Rezervasyonun tamamlanabilmesi için çıkış tarihinin
        gelmiş olması ve ücretin tamamının ödenmiş olması gerekir.

        Ödeme kaydı bulunan rezervasyonlar silinemez.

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

            <!-- Arama ve filtreleme -->
            <div class="row g-3 mb-4">

                <div class="col-md-8">

                    <input type="text"
                           id="reservationSearch"
                           class="form-control"
                           placeholder="Müşteri, oda veya rezervasyon numarası ara...">

                </div>

                <div class="col-md-4">

                    <select id="statusFilter"
                            class="form-select">

                        <option value="">Tüm Durumlar</option>
                        <option value="pending">Bekleyen</option>
                        <option value="confirmed">Onaylanan</option>
                        <option value="rejected">Reddedilen</option>
                        <option value="cancelled">İptal Edilen</option>
                        <option value="completed">Tamamlanan</option>

                    </select>

                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle"
                       id="reservationTable">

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
                            <th>Ödeme Durumu</th>
                            <th>İşlemler</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($reservations as $reservation)

                            @php

                                $checkoutReached =
                                    \Carbon\Carbon::parse(
                                        $reservation->check_out
                                    )->toDateString()
                                    <= now()->toDateString();

                                $canDelete = in_array(
                                    $reservation->status,
                                    ['pending', 'rejected', 'cancelled']
                                ) && !$reservation->has_payment;

                            @endphp

                            <tr data-status="{{ $reservation->status }}"
                                class="reservation-row">

                                <td class="fw-bold">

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

                                <td class="text-nowrap">

                                    {{ \Carbon\Carbon::parse($reservation->check_in)->format('d.m.Y') }}

                                </td>

                                <td class="text-nowrap">

                                    {{ \Carbon\Carbon::parse($reservation->check_out)->format('d.m.Y') }}

                                </td>

                                <td class="text-nowrap">

                                    {{ $reservation->guests }} Kişi

                                </td>

                                <td class="fw-bold text-success text-nowrap">

                                    {{ number_format($reservation->total_price, 2, ',', '.') }} TL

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

                                <!-- Ödeme durumu -->
                                <td>

                                    @switch($reservation->payment_status)

                                        @case('paid')

                                            <span class="badge bg-success">

                                                <i class="bi bi-check-circle"></i>
                                                Ödendi

                                            </span>

                                            @break

                                        @case('pending')

                                            <span class="badge bg-warning text-dark">

                                                <i class="bi bi-hourglass-split"></i>
                                                Ödeme Bekliyor

                                            </span>

                                            @break

                                        @case('partial')

                                            <span class="badge bg-info text-dark">
                                                Kısmi Ödeme
                                            </span>

                                            @break

                                        @default

                                            <span class="badge bg-danger">

                                                <i class="bi bi-x-circle"></i>
                                                Ödenmedi

                                            </span>

                                    @endswitch

                                    <div class="small text-muted mt-1">

                                        Ödenen:

                                        {{ number_format($reservation->paid_amount, 2, ',', '.') }} TL

                                    </div>

                                </td>

                                <!-- Yönetici işlemleri -->
                                <td style="min-width: 180px;">

                                    <div class="d-flex flex-wrap gap-2">

                                        @if ($reservation->status === 'pending')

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
                                                        class="btn btn-outline-danger btn-sm">

                                                    <i class="bi bi-x-lg"></i>
                                                    Reddet

                                                </button>

                                            </form>

                                        @elseif ($reservation->status === 'confirmed')

                                            @if (!$checkoutReached)

                                                <span class="small text-muted">

                                                    <i class="bi bi-calendar-event"></i>
                                                    Çıkış tarihi bekleniyor

                                                </span>

                                            @elseif ($reservation->payment_status !== 'paid')

                                                <span class="small text-danger">

                                                    <i class="bi bi-wallet2"></i>
                                                    Ödeme bekleniyor

                                                </span>

                                            @else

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

                                            @endif

                                        @elseif ($reservation->status === 'completed')

                                            <span class="text-success small">

                                                <i class="bi bi-check-all"></i>
                                                İşlem tamamlandı

                                            </span>

                                        @endif

                                        <!-- Silme işlemi -->
                                        @if ($canDelete)

                                            <form method="POST"
                                                  action="{{ route('admin.reservations.destroy', $reservation->id) }}"
                                                  onsubmit="return confirm('Bu rezervasyon kalıcı olarak silinecek. Emin misiniz?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">

                                                    <i class="bi bi-trash"></i>
                                                    Sil

                                                </button>

                                            </form>

                                        @elseif ($reservation->has_payment)

                                            <span class="small text-muted">

                                                <i class="bi bi-lock"></i>
                                                Ödeme kaydı korunuyor

                                            </span>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="10"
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

                        <tr id="noResults"
                            style="display: none;">

                            <td colspan="10"
                                class="text-center text-muted py-4">

                                Aramanıza uygun rezervasyon bulunamadı.

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- Arama ve filtreleme -->
<script>

    document.addEventListener('DOMContentLoaded', function () {

        const searchInput =
            document.getElementById('reservationSearch');

        const statusFilter =
            document.getElementById('statusFilter');

        const rows =
            document.querySelectorAll('.reservation-row');

        const noResults =
            document.getElementById('noResults');

        function filterReservations() {

            const search =
                searchInput.value.toLocaleLowerCase('tr-TR').trim();

            const status =
                statusFilter.value;

            let visibleCount = 0;

            rows.forEach(function (row) {

                const text =
                    row.textContent.toLocaleLowerCase('tr-TR');

                const rowStatus =
                    row.dataset.status;

                const matchesSearch =
                    text.includes(search);

                const matchesStatus =
                    status === '' || rowStatus === status;

                const visible =
                    matchesSearch && matchesStatus;

                row.style.display =
                    visible ? '' : 'none';

                if (visible) {
                    visibleCount++;
                }

            });

            noResults.style.display =
                rows.length > 0 && visibleCount === 0
                ? ''
                : 'none';

        }

        searchInput.addEventListener(
            'input',
            filterReservations
        );

        statusFilter.addEventListener(
            'change',
            filterReservations
        );

    });

</script>

@endsection