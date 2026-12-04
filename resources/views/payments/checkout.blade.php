@extends('layouts.app')

@section('title', 'Güvenli Ödeme - Grand Hotel')

@section('content')

<style>

    .payment-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
    }

    .payment-header {
        background-color: #14283c;
        color: white;
        padding: 25px;
    }

    .payment-amount {
        color: #198754;
        font-size: 32px;
        font-weight: bold;
    }

    .payment-summary {
        background-color: #f8fafc;
        border-radius: 12px;
        padding: 20px;
    }

</style>

<div class="container my-5">

    <div class="text-center mb-4">

        <i class="bi bi-shield-lock-fill text-success"
           style="font-size: 55px;">
        </i>

        <h2 class="fw-bold mt-3">

            Güvenli Online Ödeme

        </h2>

        <p class="text-muted">

            Grand Hotel rezervasyon ödeme sistemi

        </p>

    </div>

    <div class="alert alert-warning">

        <i class="bi bi-info-circle-fill"></i>

        <strong>Test Ortamı (Sandbox)</strong>

        <br>

        Bu ödeme işlemi test amaçlıdır.
        Gerçek para çekilmez.
        Lütfen gerçek banka kartı bilgilerinizi kullanmayınız.

    </div>

    <div class="row g-4">

        <!-- Ödeme özeti -->
        <div class="col-lg-4">

            <div class="card payment-card shadow-sm">

                <div class="payment-header">

                    <h5 class="mb-0">

                        <i class="bi bi-receipt"></i>

                        Ödeme Özeti

                    </h5>

                </div>

                <div class="card-body p-4">

                    <div class="payment-summary">

                        <p class="text-muted mb-1">

                            Rezervasyon Numarası

                        </p>

                        <h5>

                            #{{ $payment->reservation_id }}

                        </h5>

                        <hr>

                        <p class="text-muted mb-1">

                            Ödenecek Tutar

                        </p>

                        <div class="payment-amount">

                            {{ number_format($payment->amount, 2, ',', '.') }}

                            TL

                        </div>

                        <hr>

                        <p class="mb-1">

                            Ödeme Yöntemi

                        </p>

                        <strong>iyzico</strong>

                        <hr>

                        <p class="mb-1">

                            Ödeme Durumu

                        </p>

                        <span class="badge bg-warning text-dark">

                            Ödeme Bekleniyor

                        </span>

                    </div>

                    <div class="mt-4 text-center text-success">

                        <i class="bi bi-shield-check fs-3"></i>

                        <p class="small mt-2 mb-0">

                            Kart bilgileriniz Grand Hotel
                            veritabanında saklanmaz.

                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- iyzico ödeme formu -->
        <div class="col-lg-8">

            <div class="card payment-card shadow-sm">

                <div class="payment-header">

                    <h5 class="mb-0">

                        <i class="bi bi-credit-card"></i>

                        Ödeme Bilgileri

                    </h5>

                </div>

                <div class="card-body p-4">

                    <div id="iyzipay-checkout-form"
                         class="responsive">
                    </div>

                    {!! $checkoutFormContent !!}

                </div>

            </div>

        </div>

    </div>

    <div class="alert alert-light border mt-4">

        <i class="bi bi-info-circle"></i>

        Ödeme işlemi sırasında sayfayı yenilemeyiniz.
        Ödeme tamamlandığında rezervasyonlarım
        sayfasına yönlendirileceksiniz.

    </div>

    <a href="{{ route('reservations.index') }}"
       class="btn btn-outline-secondary mt-2">

        <i class="bi bi-arrow-left"></i>

        Rezervasyonlarıma Dön

    </a>

</div>

@endsection