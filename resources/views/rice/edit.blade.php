@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h4 class="fw-bold mb-1">
                        Edit Data Beras
                    </h4>

                    <small class="text-muted">
                        Update informasi batch beras
                    </small>
                </div>

                <a href="/update"
                   class="btn btn-secondary rounded-3">
                    Kembali
                </a>

            </div>

            <!-- FORM -->
            <form action="/rice/{{ $rice->id }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <!-- LOT -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Nomor LOT
                        </label>

                        <input type="text"
                               name="lot_number"
                               class="form-control rounded-3"
                               value="{{ $rice->lot_number }}"
                               required>

                    </div>

                    <!-- QUANTITY -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Quantity (Koli)
                        </label>

                        <input type="number"
                               name="quantity_koli"
                               class="form-control rounded-3"
                               value="{{ $rice->quantity_koli }}"
                               required>

                    </div>

                    <!-- TANGGAL MASUK -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Tanggal Masuk
                        </label>

                        <input type="date"
                               name="tanggal_masuk"
                               class="form-control rounded-3"
                               value="{{ $rice->tanggal_masuk }}"
                               required>

                    </div>

                    <!-- EXPIRED -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Expired Date
                        </label>

                        <input type="date"
                               name="expired_date"
                               class="form-control rounded-3"
                               value="{{ $rice->expired_date }}"
                               required>

                    </div>

                    <!-- LAMA SIMPAN -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Lama Simpan (Hari)
                        </label>

                        <input type="number"
                               name="lama_simpan"
                               class="form-control rounded-3"
                               value="{{ $rice->lama_simpan }}">

                    </div>

                    <!-- SISA MASA SIMPAN -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Sisa Masa Simpan (Hari)
                        </label>

                        <input type="number"
                               name="sisa_masa_simpan"
                               class="form-control rounded-3"
                               value="{{ $rice->sisa_masa_simpan }}">

                    </div>

                    <!-- AROMA -->
                    <div class="col-md-4 mb-3">

                        <label class="form-label fw-semibold">
                            Aroma
                        </label>

                        <select name="aroma"
                                class="form-select rounded-3">

                            <option value="1"
                                {{ $rice->aroma == 1 ? 'selected' : '' }}>
                                Normal
                            </option>

                            <option value="2"
                                {{ $rice->aroma == 2 ? 'selected' : '' }}>
                                Menurun
                            </option>

                        </select>

                    </div>

                    <!-- WARNA -->
                    <div class="col-md-4 mb-3">

                        <label class="form-label fw-semibold">
                            Warna
                        </label>

                        <select name="warna"
                                class="form-select rounded-3">

                            <option value="1"
                                {{ $rice->warna == 1 ? 'selected' : '' }}>
                                Normal
                            </option>

                            <option value="2"
                                {{ $rice->warna == 2 ? 'selected' : '' }}>
                                Berubah
                            </option>

                        </select>

                    </div>

                    <!-- BUTIR PATAH -->
                    <div class="col-md-4 mb-3">

                        <label class="form-label fw-semibold">
                            Butir Patah (%)
                        </label>

                        <input type="number"
                               step="0.01"
                               name="butir_patah"
                               class="form-control rounded-3"
                               value="{{ $rice->butir_patah }}">

                    </div>

                </div>

                <!-- BUTTON -->
                <div class="mt-4">

                    <button type="submit"
                            class="btn btn-primary rounded-3 px-4">

                        Update Data

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection