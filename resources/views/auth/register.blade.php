@extends('layouts.app')

@section('title', 'Kayıt Ol - Grand Hotel')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow border-0 rounded-4 overflow-hidden">

                <div class="text-center p-4 text-white"
                     style="background-color: #14283c;">

                    <i class="bi bi-person-plus-fill"
                       style="font-size: 65px; color: #d4af37;"></i>

                    <h3 class="mt-3">Grand Hotel</h3>

                    <p class="mb-0">Yeni müşteri hesabı oluşturun</p>

                </div>

                <div class="card-body p-4">

                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form action="{{ route('register.submit') }}"
                          method="POST">

                        @csrf

                        <!-- Ad Soyad -->
                        <div class="mb-3">

                            <label class="form-label">
                                Ad Soyad
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-person"></i>
                                </span>

                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ old('name') }}"
                                       placeholder="Adınız ve soyadınız"
                                       maxlength="191"
                                       required>

                            </div>

                        </div>

                        <!-- E-posta -->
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
                                       maxlength="191"
                                       required>

                            </div>

                        </div>

                        <!-- Şifre -->
                        <div class="mb-3">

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
                                       placeholder="En az 8 karakter"
                                       minlength="8"
                                       maxlength="72"
                                       autocomplete="new-password"
                                       required>

                            </div>

                        </div>

                        <!-- Şifre tekrar -->
                        <div class="mb-4">

                            <label class="form-label">
                                Şifre Tekrar
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-shield-lock"></i>
                                </span>

                                <input type="password"
                                       name="password_confirmation"
                                       class="form-control"
                                       placeholder="Şifrenizi tekrar giriniz"
                                       autocomplete="new-password"
                                       required>

                            </div>

                        </div>

                        <button type="submit"
                                class="btn w-100 fw-bold py-2"
                                style="background-color: #d4af37; color: #14283c;">

                            <i class="bi bi-person-plus"></i>
                            Kayıt Ol

                        </button>

                    </form>

                    <hr>

                    <div class="text-center">

                        <p>Zaten hesabınız var mı?</p>

                        <a href="{{ route('login') }}"
                           class="btn btn-outline-dark w-100">

                            Giriş Yap

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection