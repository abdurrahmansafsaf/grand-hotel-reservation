@extends('layouts.admin')

@section('title', 'Ödeme Yönetimi - Grand Hotel')

@section('page-title', 'Ödeme Yönetimi')

@section('content')

<div class="container-fluid">

    <h2 class="fw-bold mb-3">
        <i class="bi bi-wallet2"></i>
        Ödeme Yönetimi
    </h2>

    <p class="text-muted">
        Müşterilerin ödeme işlemlerini görüntüleyin
        ve ödeme durumlarını takip edin.
    </p>

    <div class="alert alert-warning">
        <i class="bi bi-info-circle-fill"></i>
        <strong>iyzico Sandbox:</strong>
        Tüm ödemeler test amaçlıdır.
        Gerçek para tahsil edilmez.
    </div>

    <!-- Gelir kartları -->

    <div class="row g-4 mb-4">

        <div class="col-md-6">

            <div class="card stat-card shadow-sm h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6 class="text-muted">
                                Toplam Test Tahsilatı
                            </h6>

                            <h2 class="fw-bold text-success">

                                {{ number_format($totalRevenue, 2, ',', '.') }} TL

                            </h2>

                        </div>

                        <i class="bi bi-cash-stack text-success fs-1"></i>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card stat-card shadow-sm h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between">

                        <div>

                            <h6 class="text-muted">
                                Bekleyen Ödeme Tutarı
                            </h6>

                            <h2 class="fw-bold text-warning">

                                {{ number_format($pendingRevenue, 2, ',', '.') }} TL

                            </h2>

                        </div>

                        <i class="bi bi-hourglass-split text-warning fs-1"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Ödeme istatistikleri -->

    <div class="row g-3 mb-4">

        @foreach ([
            ['Toplam İşlem', $totalPayments, 'primary', 'bi-credit-card'],
            ['Başarılı', $paidPayments, 'success', 'bi-check-circle'],
            ['Bekleyen', $pendingPayments, 'warning', 'bi-hourglass-split'],
            ['Başarısız', $failedPayments, 'danger', 'bi-x-circle'],
            ['İptal Edilen', $cancelledPayments, 'secondary', 'bi-slash-circle'],
            ['İade Edilen', $refundedPayments, 'info', 'bi-arrow-return-left']
        ] as $stat)

            <div class="col-6 col-md-4 col-xl-2">

                <div class="card stat-card shadow-sm h-100">

                    <div class="card-body text-center">

                        <i class="bi {{ $stat[3] }} fs-3 text-{{ $stat[2] }}"></i>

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

    <!-- Ödeme tablosu -->

    <div class="card border-0 shadow-sm">

        <div class="card-header text-white p-3"
             style="background-color: #14283c;">

            <h5 class="mb-0">

                <i class="bi bi-list-ul"></i>
                Ödeme Geçmişi

            </h5>

        </div>

        <div class="card-body">

            <!-- Arama ve filtreleme -->

            <div class="row g-3 mb-4">

                <div class="col-md-8">

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                               id="paymentSearch"
                               class="form-control"
                               placeholder="Müşteri, oda veya rezervasyon ara...">

                    </div>

                </div>

                <div class="col-md-4">

                    <select id="statusFilter"
                            class="form-select">

                        <option value="">Tüm Durumlar</option>
                        <option value="paid">Başarılı</option>
                        <option value="pending">Bekleyen</option>
                        <option value="failed">Başarısız</option>
                        <option value="cancelled">İptal Edilen</option>
                        <option value="refunded">İade Edilen</option>

                    </select>

                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>ID</th>
                            <th>Rezervasyon</th>
                            <th>Müşteri</th>
                            <th>Oda</th>
                            <th>Tutar</th>
                            <th>Yöntem</th>
                            <th>Durum</th>
                            <th>Ödeme Tarihi</th>
                            <th>İşlem No</th>

                        </tr>

                    </thead>

                    <tbody id="paymentTable">

                        @forelse ($payments as $payment)

                            <tr class="payment-row"
                                data-status="{{ $payment->status }}">

                                <td>
                                    #{{ $payment->id }}
                                </td>

                                <td>
                                    #{{ $payment->reservation_id }}
                                </td>

                                <td>

                                    <strong>
                                        {{ $payment->user->name ?? '-' }}
                                    </strong>

                                    <div class="small text-muted">
                                        {{ $payment->user->email ?? '-' }}
                                    </div>

                                </td>

                                <td>

                                    Oda {{ $payment->reservation?->room?->room_number ?? '-' }}

                                    <div class="small text-muted">

                                        {{ $payment->reservation?->room?->roomType?->name ?? '-' }}

                                    </div>

                                </td>

                                <td class="fw-bold text-success">

                                    {{ number_format($payment->amount, 2, ',', '.') }}

                                    {{ $payment->currency === 'TRY' ? 'TL' : $payment->currency }}

                                </td>

                                <td>

                                    <i class="bi bi-credit-card"></i>

                                    {{ $payment->payment_method }}

                                </td>

                                <td>

                                    @switch($payment->status)

                                        @case('paid')

                                            <span class="badge bg-success">

                                                <i class="bi bi-check-circle"></i>
                                                Başarılı

                                            </span>

                                            @break

                                        @case('pending')

                                            <span class="badge bg-warning text-dark">

                                                Bekliyor

                                            </span>

                                            @break

                                        @case('failed')

                                            <span class="badge bg-danger">

                                                Başarısız

                                            </span>

                                            @break

                                        @case('cancelled')

                                            <span class="badge bg-secondary">

                                                İptal Edildi

                                            </span>

                                            @break

                                        @case('refunded')

                                            <span class="badge bg-info text-dark">

                                                İade Edildi

                                            </span>

                                            @break

                                        @default

                                            <span class="badge bg-secondary">

                                                Bilinmiyor

                                            </span>

                                    @endswitch

                                    @if ($payment->error_message)

                                        <div class="small text-muted mt-1">

                                            {{ $payment->error_message }}

                                        </div>

                                    @endif

                                </td>

                                <td>

                                    {{ $payment->paid_at?->format('d.m.Y H:i') ?? '-' }}

                                </td>

                                <td>

                                    <span class="small">

                                        {{ $payment->payment_id ?? '-' }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9"
                                    class="text-center py-5">

                                    <i class="bi bi-wallet2 text-muted"
                                       style="font-size: 55px;"></i>

                                    <h5 class="mt-3">

                                        Henüz ödeme işlemi bulunmuyor.

                                    </h5>

                                </td>

                            </tr>

                        @endforelse

                        <tr id="noResults" style="display: none;">

                            <td colspan="9"
                                class="text-center text-muted py-4">

                                Aramanıza uygun ödeme bulunamadı.

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="alert alert-light border mt-4">

        <i class="bi bi-shield-check text-success"></i>

        Ödeme durumları iyzico doğrulama sonucuna göre belirlenir.
        Kart bilgileri Grand Hotel veritabanında saklanmaz.

    </div>

</div>

<script>

    const searchInput = document.getElementById('paymentSearch');

    const statusFilter = document.getElementById('statusFilter');

    const rows = document.querySelectorAll('.payment-row');

    function filterPayments() {

        const search = searchInput.value.toLocaleLowerCase('tr-TR');

        const status = statusFilter.value;

        let visibleCount = 0;

        rows.forEach(function(row) {

            const text = row.textContent.toLocaleLowerCase('tr-TR');

            const matchesSearch = text.includes(search);

            const matchesStatus =
                status === '' || row.dataset.status === status;

            const visible = matchesSearch && matchesStatus;

            row.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }

        });

        document.getElementById('noResults').style.display =
            visibleCount === 0 && rows.length > 0 ? '' : 'none';

    }

    searchInput.addEventListener('input', filterPayments);

    statusFilter.addEventListener('change', filterPayments);

</script>

@endsection