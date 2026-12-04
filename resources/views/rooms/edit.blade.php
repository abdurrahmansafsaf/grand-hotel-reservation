@extends('layouts.admin')

@section('title', 'Oda Düzenle - Grand Hotel')

@section('page-title', 'Oda Düzenle')

@section('content')

<div class="container my-4">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow border-0 rounded-3">

                <div class="card-header text-white p-3"
                     style="background-color: #14283c;">

                    <h4 class="mb-0">

                        <i class="bi bi-pencil-square"></i>
                        Oda Düzenle - {{ $room->room_number }}

                    </h4>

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

                    <form action="{{ route('rooms.update', $room->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <!-- Oda türü -->
                        <div class="mb-3">

                            <label class="form-label">
                                Oda Türü
                            </label>

                            <select name="room_type_id"
                                    class="form-select"
                                    required>

                                @foreach ($roomTypes as $type)

                                    <option value="{{ $type->id }}"
                                        @selected(old('room_type_id', $room->room_type_id) == $type->id)>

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
                                   value="{{ old('room_number', $room->room_number) }}"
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
                                   value="{{ old('price', $room->price) }}"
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
                                    @selected(old('status', $room->status) == 'available')>

                                    Hizmete Açık

                                </option>

                                <option value="maintenance"
                                    @selected(old('status', $room->status) == 'maintenance')>

                                    Bakımda

                                </option>

                            </select>

                        </div>

                        <!-- Mevcut fotoğraf -->
                        <div class="mb-4">

                            <label class="form-label fw-bold">

                                <i class="bi bi-image"></i>
                                Mevcut Oda Fotoğrafı

                            </label>

                            <div class="border rounded-3 p-3 bg-light text-center">

                                @if ($room->image)

                                    <img src="{{ asset('storage/' . $room->image) }}"
                                         alt="Mevcut oda fotoğrafı"
                                         class="img-fluid rounded-3"
                                         style="width: 100%;
                                                max-height: 300px;
                                                object-fit: cover;">

                                @else

                                    <i class="bi bi-image"
                                       style="font-size: 65px;
                                              color: #94a3b8;">
                                    </i>

                                    <p class="text-muted mt-2 mb-0">

                                        Bu odaya henüz fotoğraf eklenmemiş.

                                    </p>

                                @endif

                            </div>

                        </div>

                        <!-- Yeni fotoğraf -->
                        <div class="mb-4">

                            <label for="image"
                                   class="form-label fw-bold">

                                <i class="bi bi-camera"></i>
                                Yeni Fotoğraf Seç

                            </label>

                            <input type="file"
                                   name="image"
                                   id="image"
                                   class="form-control"
                                   accept="image/jpeg,image/png,image/webp">

                            <div class="form-text">

                                JPG, JPEG, PNG veya WEBP.
                                Maksimum 2 MB.

                            </div>

                            <div id="imageError"
                                 class="text-danger small mt-2">
                            </div>

                            <div id="previewContainer"
                                 class="border rounded-3 p-3 mt-3 bg-light d-none">

                                <h6 class="fw-bold text-success">

                                    <i class="bi bi-check-circle"></i>
                                    Yeni Fotoğraf Ön İzleme

                                </h6>

                                <img id="imagePreview"
                                     alt="Yeni oda fotoğrafı"
                                     class="img-fluid rounded-3"
                                     style="width: 100%;
                                            max-height: 300px;
                                            object-fit: cover;">

                                <button type="button"
                                        id="cancelImage"
                                        class="btn btn-outline-danger btn-sm mt-3">

                                    <i class="bi bi-x-circle"></i>
                                    Fotoğraf Seçimini İptal Et

                                </button>

                            </div>

                        </div>

                        <div class="alert alert-info">

                            <i class="bi bi-info-circle"></i>

                            Yeni fotoğraf seçmezseniz mevcut
                            fotoğraf korunacaktır.

                        </div>

                        <!-- Butonlar -->
                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit"
                                    class="btn btn-warning">

                                <i class="bi bi-save"></i>
                                Değişiklikleri Kaydet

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

    const previewContainer = document.getElementById('previewContainer');

    const imageError = document.getElementById('imageError');

    const cancelImage = document.getElementById('cancelImage');

    let previewUrl = null;

    function clearPreview() {

        if (previewUrl) {

            URL.revokeObjectURL(previewUrl);

            previewUrl = null;

        }

        imagePreview.removeAttribute('src');

        previewContainer.classList.add('d-none');

    }

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        imageError.textContent = '';

        clearPreview();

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
                'Sadece JPG, PNG veya WEBP yükleyebilirsiniz.';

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

        previewContainer.classList.remove('d-none');

    });

    cancelImage.addEventListener('click', function () {

        imageInput.value = '';

        imageError.textContent = '';

        clearPreview();

    });

</script>

@endsection