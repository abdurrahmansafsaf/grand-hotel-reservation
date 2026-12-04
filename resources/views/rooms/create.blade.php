@extends('layouts.admin')

@section('title', 'Yeni Oda Ekle - Grand Hotel')

@section('page-title', 'Yeni Oda Ekle')

@section('content')

<div class="container my-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0 rounded-3">

                <div class="card-header text-white p-3"
                     style="background-color: #14283c;">

                    <h4 class="mb-0">

                        <i class="bi bi-plus-circle"></i>
                        Yeni Oda Ekle

                    </h4>

                </div>

                <div class="card-body p-4">

                    @if (session('success'))

                        <div class="alert alert-success">

                            {{ session('success') }}

                        </div>

                    @endif

                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <ul class="mb-0">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form action="{{ route('rooms.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <!-- Oda türü -->
                        <div class="mb-3">

                            <label class="form-label">
                                Oda Türü
                            </label>

                            <select name="room_type_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    Oda türü seçiniz
                                </option>

                                @foreach ($roomTypes as $type)

                                    <option value="{{ $type->id }}"
                                        @selected(old('room_type_id') == $type->id)>

                                        {{ $type->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- Oda numarası -->
                        <div class="mb-3">

                            <label class="form-label">
                                Oda Numarası
                            </label>

                            <input type="text"
                                   name="room_number"
                                   class="form-control"
                                   value="{{ old('room_number') }}"
                                   placeholder="Örneğin: 103"
                                   maxlength="20"
                                   required>

                        </div>

                        <!-- Oda fiyatı -->
                        <div class="mb-3">

                            <label class="form-label">
                                Gecelik Fiyat (TL)
                            </label>

                            <input type="number"
                                   name="price"
                                   class="form-control"
                                   value="{{ old('price') }}"
                                   placeholder="Örneğin: 1500"
                                   min="0"
                                   max="99999999.99"
                                   step="0.01"
                                   required>

                        </div>

                        <!-- Oda durumu -->
                        <div class="mb-4">

                            <label class="form-label">
                                Oda Durumu
                            </label>

                            <select name="status"
                                    class="form-select"
                                    required>

                                <option value="available"
                                    @selected(old('status', 'available') == 'available')>

                                    Hizmete Açık

                                </option>

                                <option value="maintenance"
                                    @selected(old('status') == 'maintenance')>

                                    Bakımda

                                </option>

                            </select>

                        </div>

                        <!-- Oda fotoğrafı -->
                        <div class="mb-4">

                            <label for="image"
                                   class="form-label fw-bold">

                                <i class="bi bi-camera"></i>

                                Oda Fotoğrafı

                            </label>

                            <div class="border rounded-3 p-4
                                        bg-light text-center mb-3">

                                <div id="placeholder">

                                    <i class="bi bi-image"
                                       style="font-size: 65px; color: #94a3b8;">
                                    </i>

                                    <p class="text-muted mt-2">

                                        Henüz fotoğraf seçilmedi.

                                    </p>

                                </div>

                                <img id="imagePreview"
                                     alt="Oda fotoğrafı ön izlemesi"
                                     class="img-fluid rounded-3 d-none"
                                     style="width: 100%;
                                            max-height: 320px;
                                            object-fit: cover;">

                            </div>

                            <input type="file"
                                   name="image"
                                   id="image"
                                   class="form-control"
                                   accept="image/jpeg,image/png,image/webp">

                            <div class="form-text">

                                JPG, JPEG, PNG veya WEBP.
                                Maksimum dosya boyutu: 2 MB.

                            </div>

                            <div id="imageError"
                                 class="text-danger small mt-2">
                            </div>

                        </div>

                        <!-- Butonlar -->
                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit"
                                    class="btn btn-success">

                                <i class="bi bi-save"></i>

                                Odayı Kaydet

                            </button>

                            <a href="{{ route('rooms.manage') }}"
                               class="btn btn-secondary">

                                <i class="bi bi-arrow-left"></i>

                                Geri Dön

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Fotoğraf ön izleme -->
<script>

    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('placeholder');
    const imageError = document.getElementById('imageError');

    let previewUrl = null;

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        imageError.textContent = '';

        if (previewUrl) {

            URL.revokeObjectURL(previewUrl);
            previewUrl = null;

        }

        imagePreview.removeAttribute('src');
        imagePreview.classList.add('d-none');
        placeholder.classList.remove('d-none');

        if (!file) {

            return;

        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {

            imageError.textContent =
                'Sadece JPG, PNG veya WEBP dosyası yükleyebilirsiniz.';

            this.value = '';

            return;

        }

        if (file.size > 2 * 1024 * 1024) {

            imageError.textContent =
                'Fotoğraf boyutu 2 MB değerini aşamaz.';

            this.value = '';

            return;

        }

        previewUrl = URL.createObjectURL(file);

        imagePreview.src = previewUrl;

        imagePreview.classList.remove('d-none');

        placeholder.classList.add('d-none');

    });

</script>

@endsection