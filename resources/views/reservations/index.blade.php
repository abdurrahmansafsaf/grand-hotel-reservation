@extends('layouts.app')

@section('title', 'Rezervasyonlarım - Grand Hotel')

@section('content')

@php
    $payments = \App\Models\Payment::where('user_id', auth()->id())
        ->whereIn('reservation_id', $reservations->pluck('id'))
        ->latest('id')
        ->get()
        ->groupBy('reservation_id');
@endphp

<div class="container-fluid px-4 my-5">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <h2 class="fw-bold mb-0">
            <i class="bi bi-calendar-check"></i>
            Rezervasyonlarım
        </h2>

        <a href="{{ route('home') }}#rezervasyon"
           class="btn btn-success">

            <i class="bi bi-plus-circle"></i>
            Yeni Rezervasyon

        </a>

    </div>

    <p class="text-muted">
        Rezervasyonlarınızı görüntüleyebilir,
        durumlarını takip edebilir ve online ödeme yapabilirsiniz.
    </p>

    <!-- İstatistikler -->

    <div class="row g-3 mb-4">

        @foreach ([
            ['Toplam', $reservations->count(), 'primary'],
            ['Bekleyen', $reservations->where('status', 'pending')->count(), 'warning'],
            ['Onaylanan', $reservations->where('status', 'confirmed')->count(), 'success'],
            ['Reddedilen', $reservations->where('status', 'rejected')->count(), 'danger'],
            ['İptal Edilen', $reservations->where('status', 'cancelled')->count(), 'secondary'],
            ['Tamamlanan', $reservations->where('status', 'completed')->count(), 'info']
        ] as $stat)

            <div class="col-6 col-md-4 col-xl-2">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body text-center">

                        <h6>{{ $stat[0] }}</h6>

                        <h2 class="fw-bold text-{{ $stat[2] }}">
                            {{ $stat[1] }}
                        </h2>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

    <!-- Bilgilendirme -->

    <div class="alert alert-info">

        <i class="bi bi-info-circle"></i>

        Rezervasyonunuz otel yönetimi tarafından
        onaylandıktan sonra online ödeme yapabilirsiniz.

        Çıkış tarihi geçmiş onaylı rezervasyonlarınızın
        ödemesini de gerçekleştirebilirsiniz.

        Ödenmemiş ve ödeme işlemi devam etmeyen
        rezervasyonlarınızı giriş tarihinden önce
        iptal edebilirsiniz.

    </div>

    <div class="alert alert-warning">

        <i class="bi bi-shield-lock"></i>

        <strong>iyzico Sandbox:</strong>

        Ödeme sistemi test ortamında çalışmaktadır.
        Gerçek para çekilmez.
        Gerçek kart bilgilerinizi kullanmayınız.

    </div>

    <!-- Rezervasyon tablosu -->

    <div class="card border-0 shadow">

        <div class="card-header text-white p-3"
             style="background-color: #14283c;">

            <h5 class="mb-0">

                <i class="bi bi-list-ul"></i>
                Rezervasyon Geçmişim

            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>ID</th>
                            <th>Oda</th>
                            <th>Giriş Tarihi</th>
                            <th>Çıkış Tarihi</th>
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

                                $reservationPayments = $payments->get(
                                    $reservation->id,
                                    collect()
                                );

                                $paidPayment = $reservationPayments
                                    ->firstWhere('status', 'paid');

                                $pendingPayment = $reservationPayments
                                    ->firstWhere('status', 'pending');

                                $latestPayment = $reservationPayments
                                    ->first();

                                // Çıkış tarihi geçmiş olsa bile
                                // onaylanmış rezervasyon ödenebilir.

                                $canPay =
                                    $reservation->status === 'confirmed'
                                    && !$paidPayment
                                    && !$pendingPayment
                                    && $reservation->total_price > 0;

                                // İptal işlemi yalnızca giriş
                                // tarihinden önce yapılabilir.

                                $canCancel =
                                    in_array(
                                        $reservation->status,
                                        ['pending', 'confirmed']
                                    )
                                    && !$paidPayment
                                    && !$pendingPayment
                                    && \Carbon\Carbon::parse(
                                        $reservation->check_in
                                    )->toDateString() > now()->toDateString();

                            @endphp

                            <tr>

                                <td class="fw-bold">

                                    #{{ $reservation->id }}

                                </td>

                                <td>

                                    <strong>

                                        Oda {{ $reservation->room->room_number }}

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

                                <td>

                                    <i class="bi bi-people"></i>

                                    {{ $reservation->guests }} Kişi

                                </td>

                                <td class="fw-bold text-success text-nowrap">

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

                                <!-- Ödeme durumu -->

                                <td>

                                    @if ($paidPayment)

                                        <span class="badge bg-success">

                                            <i class="bi bi-check-circle"></i>

                                            Ödendi

                                        </span>

                                        <div class="small text-muted mt-1">

                                            {{ $paidPayment->paid_at?->format('d.m.Y H:i') }}

                                        </div>

                                    @elseif ($pendingPayment)

                                        <span class="badge bg-warning text-dark">

                                            <i class="bi bi-hourglass-split"></i>

                                            Ödeme Bekliyor

                                        </span>

                                        <div class="small text-muted mt-1">

                                            İşlem doğrulaması gerekli.

                                        </div>

                                    @elseif ($latestPayment?->status === 'failed')

                                        <span class="badge bg-danger">

                                            Başarısız

                                        </span>

                                    @elseif ($latestPayment?->status === 'refunded')

                                        <span class="badge bg-info text-dark">

                                            İade Edildi

                                        </span>

                                    @elseif ($latestPayment?->status === 'cancelled')

                                        <span class="badge bg-secondary">

                                            Ödeme İptal Edildi

                                        </span>

                                    @else

                                        <span class="badge bg-secondary">

                                            Ödenmedi

                                        </span>

                                    @endif

                                </td>

                                <!-- Müşteri işlemleri -->

                                <td>

                                    <div class="d-flex flex-wrap gap-2">

                                        <!-- Ödeme yap -->

                                        @if ($canPay)

                                            <form method="POST"
                                                  action="{{ route('payments.start', $reservation->id) }}"
                                                  onsubmit="this.querySelector('button').disabled = true;">

                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-success btn-sm">

                                                    <i class="bi bi-credit-card"></i>

                                                    Ödeme Yap

                                                </button>

                                            </form>

                                        @endif

                                        <!-- İptal et -->

                                        @if ($canCancel)

                                            <form method="POST"
                                                  action="{{ route('reservations.cancel', $reservation->id) }}"
                                                  onsubmit="return confirm('Rezervasyonunuzu iptal etmek istediğinizden emin misiniz?')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-outline-danger btn-sm">

                                                    <i class="bi bi-x-circle"></i>

                                                    İptal Et

                                                </button>

                                            </form>

                                        @endif

                                        @if (!$canPay && !$canCancel)

                                            @if ($reservation->status === 'completed')

                                                <span class="text-success small">

                                                    <i class="bi bi-check-all"></i>

                                                    Konaklama Tamamlandı

                                                </span>

                                            @elseif ($paidPayment)

                                                <span class="text-success small">

                                                    <i class="bi bi-check-circle-fill"></i>

                                                    Ödeme Tamamlandı

                                                </span>

                                            @elseif ($pendingPayment)

                                                <span class="text-warning small">

                                                    <i class="bi bi-hourglass-split"></i>

                                                    Ödeme Bekleniyor

                                                </span>

                                            @else

                                                <span class="text-muted small">

                                                    İşlem yok

                                                </span>

                                            @endif

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9"
                                    class="text-center py-5">

                                    <i class="bi bi-calendar-x text-muted"
                                       style="font-size: 55px;"></i>

                                    <h5 class="mt-3">

                                        Henüz rezervasyonunuz yok.

                                    </h5>

                                    <p class="text-muted">

                                        Odalarımızı inceleyerek yeni
                                        bir rezervasyon oluşturabilirsiniz.

                                    </p>

                                    <a href="{{ route('home') }}#odalar"
                                       class="btn btn-primary">

                                        Odaları İncele

                                    </a>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <a href="{{ route('home') }}"
       class="btn btn-outline-secondary mt-4">

        <i class="bi bi-arrow-left"></i>

        Ana Sayfaya Dön

    </a>

</div>

@endsection