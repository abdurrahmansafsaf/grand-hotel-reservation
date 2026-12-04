@extends('layouts.app')

@section('title', 'Rezervasyon Yap - Grand Hotel')

@section('content')

<style>
    .btn-gold {
        background-color: #d4af37;
        color: #14283c;
        font-weight: bold;
    }

    .btn-gold:hover {
        background-color: #b8962e;
        color: white;
    }
</style>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="card shadow border-0 rounded-4 overflow-hidden">

                <div class="p-4 text-center text-white"
                     style="background-color: #14283c;">

                    <i class="bi bi-calendar-check"
                       style="font-size: 50px; color: #d4af37;"></i>

                    <h3 class="mt-2">Oda Rezervasyonu</h3>

                </div>

                <div class="card-body p-4">

                    <!-- Oda Bilgileri -->
                    <div class="bg-light rounded p-3 mb-4">

                        <h4>{{ $room->roomType->name }}</h4>

                        <p>Oda No: {{ $room->room_number }}</p>

                        <p>
                            <i class="bi bi-people"></i>
                            {{ $room->roomType->capacity }} Kişilik
                        </p>

                        <h5 class="text-success">

                            {{ number_format($room->price, 2, ',', '.') }}
                            TL / Gece

                        </h5>

                    </div>

                    <!-- Hata Mesajları -->
                    @if ($errors->any())

                        <div class="alert alert-danger">

                            @foreach ($errors->all() as $error)

                                <div>{{ $error }}</div>

                            @endforeach

                        </div>

                    @endif

                    <!-- Rezervasyon Formu -->
                    <form method="POST"
                          action="{{ route('reservations.store', $room->id) }}">

                        @csrf

                        <div class="row g-3 mb-3">

                            <!-- Giriş Tarihi -->
                            <div class="col-md-6">

                                <label for="check_in"
                                       class="form-label">

                                    Giriş Tarihi

                                </label>

                                <input type="date"
                                       name="check_in"
                                       id="check_in"
                                       class="form-control"
                                       min="{{ now()->toDateString() }}"
                                       value="{{ old('check_in', request('check_in', now()->toDateString())) }}"
                                       required>

                            </div>

                            <!-- Çıkış Tarihi -->
                            <div class="col-md-6">

                                <label for="check_out"
                                       class="form-label">

                                    Çıkış Tarihi

                                </label>

                                <input type="date"
                                       name="check_out"
                                       id="check_out"
                                       class="form-control"
                                       min="{{ now()->addDay()->toDateString() }}"
                                       value="{{ old('check_out', request('check_out', now()->addDay()->toDateString())) }}"
                                       required>

                            </div>

                        </div>

                        <!-- Misafir Sayısı -->
                        <div class="mb-4">

                            <label for="guests"
                                   class="form-label">

                                Misafir Sayısı

                            </label>

                            <select name="guests"
                                    id="guests"
                                    class="form-select"
                                    required>

                                @for ($i = 1; $i <= $room->roomType->capacity; $i++)

                                    <option value="{{ $i }}"
                                        @selected(old('guests', request('guests', 1)) == $i)>

                                        {{ $i }} Kişi

                                    </option>

                                @endfor

                            </select>

                        </div>

                        <!-- Fiyat Hesaplama -->
                        <div class="bg-light rounded p-4 mb-4">

                            <h5 class="fw-bold">

                                <i class="bi bi-receipt"></i>
                                Rezervasyon Özeti

                            </h5>

                            <hr>

                            <p>

                                Gecelik Ücret:

                                <strong class="float-end">

                                    {{ number_format($room->price, 2, ',', '.') }}
                                    TL

                                </strong>

                            </p>

                            <p>

                                Gece Sayısı:

                                <strong class="float-end"
                                        id="night_count">

                                    0

                                </strong>

                            </p>

                            <p>

                                Misafir Sayısı:

                                <strong class="float-end"
                                        id="guest_count">

                                    1 Kişi

                                </strong>

                            </p>

                            <hr>

                            <h5>

                                Toplam Ücret:

                                <span class="float-end text-success fw-bold"
                                      id="total_price">

                                    0 TL

                                </span>

                            </h5>

                        </div>

                        <!-- Bilgilendirme -->
                        <div class="alert alert-info small">

                            <i class="bi bi-info-circle"></i>

                            Rezervasyonunuz yönetici onayından sonra
                            kesinleşecektir.

                        </div>

                        <!-- Rezervasyon Butonu -->
                        <button type="submit"
                                id="submit_button"
                                class="btn btn-gold w-100 py-3">

                            <i class="bi bi-calendar-check"></i>

                            Rezervasyonu Tamamla

                        </button>

                        <a href="{{ route('rooms.show', $room->id) }}"
                           class="btn btn-outline-secondary w-100 mt-2">

                            <i class="bi bi-arrow-left"></i>

                            Geri Dön

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

    const price = Number(@json($room->price));

    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const guests = document.getElementById('guests');

    const nightCount = document.getElementById('night_count');
    const guestCount = document.getElementById('guest_count');
    const totalPrice = document.getElementById('total_price');
    const submitButton = document.getElementById('submit_button');

    function calculatePrice() {

        guestCount.textContent = guests.value + ' Kişi';

        if (!checkIn.value || !checkOut.value) {

            nightCount.textContent = '0';
            totalPrice.textContent = '0 TL';
            submitButton.disabled = true;

            return;
        }

        const start = new Date(checkIn.value);
        const end = new Date(checkOut.value);

        const nights = Math.round(
            (end - start) / (1000 * 60 * 60 * 24)
        );

        if (nights > 0 && nights <= 365 &&
            checkIn.checkValidity() &&
            checkOut.checkValidity()) {

            nightCount.textContent = nights;

            totalPrice.textContent =
                (nights * price).toLocaleString('tr-TR', {

                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2

                }) + ' TL';

            submitButton.disabled = false;

        } else {

            nightCount.textContent = '0';
            totalPrice.textContent = '0 TL';
            submitButton.disabled = true;

        }

    }

    function updateCheckout() {

        if (checkIn.value) {

            const nextDay = new Date(checkIn.value);

            nextDay.setUTCDate(nextDay.getUTCDate() + 1);

            checkOut.min = nextDay
                .toISOString()
                .split('T')[0];

            const maxDay = new Date(checkIn.value);

            maxDay.setUTCDate(maxDay.getUTCDate() + 365);

            checkOut.max = maxDay
                .toISOString()
                .split('T')[0];

            if (!checkOut.value ||
                checkOut.value < checkOut.min) {

                checkOut.value = checkOut.min;

            }

        }

        calculatePrice();

    }

    checkIn.addEventListener('change', updateCheckout);

    checkOut.addEventListener('change', calculatePrice);

    guests.addEventListener('change', calculatePrice);

    // Sayfa açıldığında otomatik hesaplama
    updateCheckout();

</script>

@endsection