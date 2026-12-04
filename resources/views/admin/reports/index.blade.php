@extends('layouts.admin')

@section('title', 'Gelir Raporları - Grand Hotel')

@section('page-title', 'Gelir Raporları')

@section('content')

<div class="alert alert-warning">
    <i class="bi bi-info-circle"></i>
    iyzico Sandbox: Tüm tahsilatlar test amaçlıdır.
    Gerçek para tahsil edilmez.
</div>

<!-- Gelir Kartları -->
<div class="row g-4 mb-4">

    @foreach ([
        ['Toplam Test Tahsilatı', $paidRevenue, 'cash-stack', 'success'],
        ['Tahsil Edilmeyen Tutar', $unpaidRevenue, 'wallet2', 'danger'],
        ['Onaylanan Rezervasyon Tutarı', $expectedRevenue, 'calendar-check', 'primary'],
        ['Tamamlanan Rezervasyon Tutarı', $totalRevenue, 'check-circle', 'success'],
        ['Onay Bekleyen Tutar', $pendingRevenue, 'hourglass-split', 'warning'],
        ['Bekleyen Ödeme Tutarı', $pendingPaymentRevenue, 'clock-history', 'warning']
    ] as $item)

        <div class="col-md-6 col-xl-4">

            <div class="card stat-card shadow-sm h-100">

                <div class="card-body p-4">

                    <i class="bi bi-{{ $item[2] }}
                              fs-1 text-{{ $item[3] }}">
                    </i>

                    <h6 class="mt-3">
                        {{ $item[0] }}
                    </h6>

                    <h3 class="fw-bold text-{{ $item[3] }}">
                        {{ number_format($item[1], 2, ',', '.') }} TL
                    </h3>

                </div>

            </div>

        </div>

    @endforeach

</div>

<!-- Grafikler -->
<div class="row g-4 mb-4">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-bar-chart"></i>
                    Rezervasyon Gelir Grafiği
                </h5>

                <div style="height: 320px;">
                    <canvas id="revenueChart"></canvas>
                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    <i class="bi bi-pie-chart"></i>
                    Tahsilat Durumu
                </h5>

                @php
                    $reportPaid = $reservations->sum(function ($reservation) {
                        return min(
                            (float) $reservation->total_price,
                            (float) $reservation->paid_amount
                        );
                    });

                    $reportTotal = $reportPaid + $unpaidRevenue;

                    $paidPercentage = $reportTotal > 0
                        ? ($reportPaid / $reportTotal) * 100
                        : 0;
                @endphp

                @if ($reportTotal > 0)

                    <div style="height: 240px;">
                        <canvas id="paymentChart"></canvas>
                    </div>

                    <div class="text-center mt-3">

                        <h3 class="text-success fw-bold">
                            %{{ number_format($paidPercentage, 1, ',', '.') }}
                        </h3>

                        <small class="text-muted">
                            Tahsilat oranı
                        </small>

                    </div>

                @else

                    <p class="text-muted text-center py-5">
                        Henüz tahsilat verisi bulunmuyor.
                    </p>

                @endif

            </div>

        </div>

    </div>

</div>

<!-- İşlem Sayıları -->
<div class="row g-4 mb-4">

    <div class="col-md-6">

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center p-4">

                <i class="bi bi-credit-card
                          text-success display-5"></i>

                <h5 class="mt-3">
                    Başarılı Test Ödemesi
                </h5>

                <h2 class="text-success fw-bold">
                    {{ $paidCount }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card border-0 shadow-sm">

            <div class="card-body text-center p-4">

                <i class="bi bi-calendar-check
                          text-primary display-5"></i>

                <h5 class="mt-3">
                    Tamamlanan Rezervasyon
                </h5>

                <h2 class="text-primary fw-bold">
                    {{ $completedCount }}
                </h2>

            </div>

        </div>

    </div>

</div>

<!-- Rezervasyon Gelir Detayları -->
<div class="card border-0 shadow-sm">

    <div class="card-header text-white p-3"
         style="background-color: #14283c;">

        <h5 class="mb-0">
            <i class="bi bi-bar-chart"></i>
            Rezervasyon Gelir Detayları
        </h5>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>
                        <th>ID</th>
                        <th>Müşteri</th>
                        <th>Oda No</th>
                        <th>Oda Türü</th>
                        <th>Giriş Tarihi</th>
                        <th>Çıkış Tarihi</th>
                        <th>Toplam Tutar</th>
                        <th>Ödenen</th>
                        <th>Kalan</th>
                        <th>Rezervasyon</th>
                        <th>Ödeme Durumu</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($reservations as $reservation)

                        <tr>

                            <td>
                                #{{ $reservation->id }}
                            </td>

                            <td>
                                {{ $reservation->user->name }}
                            </td>

                            <td>
                                {{ $reservation->room->room_number }}
                            </td>

                            <td>
                                {{ $reservation->room->roomType->name }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($reservation->check_in)->format('d.m.Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($reservation->check_out)->format('d.m.Y') }}
                            </td>

                            <td class="fw-bold text-nowrap">

                                {{ number_format($reservation->total_price, 2, ',', '.') }} TL

                            </td>

                            <td class="text-success fw-bold text-nowrap">

                                {{ number_format($reservation->paid_amount, 2, ',', '.') }} TL

                            </td>

                            <td class="text-danger fw-bold text-nowrap">

                                {{ number_format($reservation->remaining_amount, 2, ',', '.') }} TL

                            </td>

                            <td>

                                @if ($reservation->status === 'completed')

                                    <span class="badge bg-success">
                                        Tamamlandı
                                    </span>

                                @else

                                    <span class="badge bg-primary">
                                        Onaylandı
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if ($reservation->payment_status === 'paid')

                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i>
                                        Ödendi
                                    </span>

                                @elseif ($reservation->payment_status === 'partial')

                                    <span class="badge bg-warning text-dark">
                                        Kısmen Ödendi
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Ödenmedi
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="11"
                                class="text-center text-muted py-4">

                                Henüz gelir kaydı bulunmuyor.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <p class="text-muted small mb-0">

            <i class="bi bi-info-circle"></i>

            Tahsilatlar başarılı iyzico test ödemelerine
            göre hesaplanmaktadır. Tahsilat grafiği ve
            kalan tutarlar onaylanan ve tamamlanan
            rezervasyonları kapsamaktadır.

        </p>

    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>

    if (typeof Chart !== 'undefined') {

        new Chart(document.getElementById('revenueChart'), {

            type: 'bar',

            data: {

                labels: [
                    'Tamamlanan',
                    'Onaylanan',
                    'Onay Bekleyen'
                ],

                datasets: [{

                    label: 'Rezervasyon Tutarı (TL)',

                    data: [
                        @json((float) $totalRevenue),
                        @json((float) $expectedRevenue),
                        @json((float) $pendingRevenue)
                    ],

                    backgroundColor: [
                        '#198754',
                        '#0d6efd',
                        '#ffc107'
                    ],

                    borderRadius: 8

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                scales: {

                    y: {
                        beginAtZero: true
                    }

                },

                plugins: {

                    legend: {
                        display: false
                    }

                }

            }

        });

        const paymentCanvas =
            document.getElementById('paymentChart');

        if (paymentCanvas) {

            new Chart(paymentCanvas, {

                type: 'doughnut',

                data: {

                    labels: [
                        'Ödenen',
                        'Ödenmeyen'
                    ],

                    datasets: [{

                        data: [
                            @json((float) $reportPaid),
                            @json((float) $unpaidRevenue)
                        ],

                        backgroundColor: [
                            '#198754',
                            '#ffc107'
                        ],

                        borderWidth: 0,

                        hoverOffset: 8

                    }]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    cutout: '70%',

                    plugins: {

                        legend: {
                            position: 'bottom'
                        }

                    }

                }

            });

        }

    }

</script>

@endsection