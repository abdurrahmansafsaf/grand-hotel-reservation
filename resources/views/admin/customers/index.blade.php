@extends('layouts.admin')

@section('title', 'Müşteri Yönetimi - Grand Hotel')

@section('page-title', 'Müşteri Yönetimi')

@section('content')

<div class="row g-4 mb-4">

    <div class="col-md-6">

        <div class="card stat-card shadow-sm">

            <div class="card-body p-4">

                <i class="bi bi-people fs-1 text-primary"></i>

                <h5 class="mt-3">Toplam Müşteri</h5>

                <h2 class="text-primary fw-bold">
                    {{ $customers->count() }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card stat-card shadow-sm">

            <div class="card-body p-4">

                <i class="bi bi-calendar-check fs-1 text-success"></i>

                <h5 class="mt-3">Toplam Rezervasyon</h5>

                <h2 class="text-success fw-bold">
                    {{ $customers->sum('reservations_count') }}
                </h2>

            </div>

        </div>

    </div>

</div>

<div class="card border-0 shadow-sm">

    <div class="card-header text-white p-3"
         style="background-color: #14283c;">

        <h5 class="mb-0">

            <i class="bi bi-people"></i>
            Kayıtlı Müşteriler

        </h5>

    </div>

    <div class="card-body">

        <input type="search"
               id="customerSearch"
               class="form-control mb-4"
               placeholder="Müşteri adı veya e-posta ara...">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>
                        <th>ID</th>
                        <th>Müşteri Adı</th>
                        <th>E-posta</th>
                        <th>Kayıt Tarihi</th>
                        <th>Rezervasyon Sayısı</th>
                        <th>Tamamlanan Rezervasyon Tutarı</th>
                    </tr>

                </thead>

                <tbody id="customerTable">

                    @forelse ($customers as $customer)

                        <tr>

                            <td>#{{ $customer->id }}</td>

                            <td class="fw-bold">

                                <i class="bi bi-person-circle
                                          text-primary me-2"></i>

                                {{ $customer->name }}

                            </td>

                            <td>{{ $customer->email }}</td>

                            <td>
                                {{ $customer->created_at->format('d.m.Y') }}
                            </td>

                            <td>

                                <span class="badge bg-primary">

                                    {{ $customer->reservations_count }}

                                </span>

                            </td>

                            <td class="text-success fw-bold">

                                {{ number_format($customer->completed_total ?? 0, 2, ',', '.') }}
                                TL

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center text-muted">

                                Henüz müşteri bulunmuyor.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

    document.getElementById('customerSearch')
        .addEventListener('input', function () {

            const search = this.value.toLocaleLowerCase('tr-TR');

            document.querySelectorAll('#customerTable tr')
                .forEach(function (row) {

                    const text = row.textContent
                        .toLocaleLowerCase('tr-TR');

                    row.style.display =
                        text.includes(search) ? '' : 'none';

                });

        });

</script>

@endsection