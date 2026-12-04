@extends('layouts.app')

@section('title', 'Giriş Yap - Grand Hotel')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow border-0 rounded-4 overflow-hidden">

                <div class="text-center p-4 text-white"
                     style="background-color: #14283c;">

                    <i class="bi bi-person-circle"
                       style="font-size: 65px; color: #d4af37;"></i>

                    <h3 class="mt-3">Grand Hotel</h3>

                    <p class="mb-0">Hesabınıza giriş yapın</p>

                </div>

                <div class="card-body p-4">

                    @if ($errors->any())

                        <div class="alert alert-danger">

                            @foreach ($errors->all() as $error)

                                <div>{{ $error }}</div>

                            @endforeach

                        </div>

                    @endif

                    <form action="{{ route('login.submit') }}"
                          method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                E-posta Adresi
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>

                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email') }}"
                                       placeholder="ornek@email.com"
                                       autocomplete="email"
                                       required>

                            </div>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Şifre
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Şifrenizi giriniz"
                                       autocomplete="current-password"
                                       required>

                            </div>

                        </div>

                        <button type="submit"
                                class="btn w-100 fw-bold py-2"
                                style="background-color: #d4af37; color: #14283c;">

                            <i class="bi bi-box-arrow-in-right"></i>
                            Giriş Yap

                        </button>

                    </form>

                    <hr>

                    <div class="text-center">

                        <p>Henüz hesabınız yok mu?</p>

                        <a href="{{ route('register') }}"
                           class="btn btn-outline-dark w-100">

                            Kayıt Ol

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection