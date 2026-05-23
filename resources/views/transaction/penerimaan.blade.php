@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h4 class="fw-bold mb-1">
                        Penerimaan Beras
                    </h4>

                    <small class="text-muted">
                        Form input stok beras baru ke gudang
                    </small>
                </div>

                <a href="/gudang"
                   class="btn btn-secondary rounded-3">
                    Kembali
                </a>

            </div>

            <!-- FORM -->
            <form action="/rice"
                  method="POST">

                @csrf

                <div class="row">

                    <!-- NOMOR LOT -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Nomor LOT
                        </label>

                        <input type="text"
                               name="lot_number"
                               class="form-control rounded-3"
                               placeholder="Contoh : LT9274093/04/2026/11030"
                               required>

                    </div>

                    <!-- JENIS BERAS -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Jenis Beras
                        </label>

                        <select name="rice_type_id"
                                class="form-select rounded-3"
                                required>

                            <option value="">
                                -- Pilih Jenis Beras --
                            </option>

                            @foreach($jenisBeras as $jenis)

                                <option value="{{ $jenis->id }}">

                                    {{ $jenis->kode_beras }}
                                    -
                                    {{ $jenis->nama_beras }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- TANGGAL MASUK -->
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Tanggal Masuk
                        </label>

                        <input type="date"
                               name="tanggal_masuk"
                               class="form-control rounded-3"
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
                               required>

                    </div>

                    <!-- JUMLAH -->
                    <div class="col-md-4 mb-3">

                        <label class="form-label fw-semibold">
                            Quantity (Koli)
                        </label>

                        <input type="number"
                               name="quantity_koli"
                               class="form-control rounded-3"
                               placeholder="Jumlah koli"
                               required>

                    </div>

                    <!-- UNIT -->
                    <div class="col-md-4 mb-3">

                        <label class="form-label fw-semibold">
                            Unit Gudang
                        </label>

                        <select name="unit_id"
                                class="form-select rounded-3"
                                required>

                            <option value="">
                                -- Pilih Unit --
                            </option>

                            @foreach($units as $unit)

                                <option value="{{ $unit->id }}">
                                    {{ $unit->nama_unit }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- SUB STACK -->
                    <div class="col-md-4 mb-3">

                        <label class="form-label fw-semibold">
                            Lokasi Tumpukan
                        </label>

                        <select name="sub_stack_id"
                                class="form-select rounded-3"
                                required>

                            <option value="">
                                -- Pilih Tumpukan --
                            </option>

                            @foreach($subStacks as $sub)

                                <option value="{{ $sub->id }}">

                                    {{ $sub->stackLocation->kode_stack }}
                                    /
                                    {{ $sub->kode_sub_stack }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- AROMA -->
                    <div class="col-md-4 mb-3">

                        <label class="form-label fw-semibold">
                            Aroma
                        </label>

                        <select name="aroma"
                                class="form-select rounded-3">

                            <option value="1">
                                Normal
                            </option>

                            <option value="2">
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

                            <option value="1">
                                Normal
                            </option>

                            <option value="2">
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
                               placeholder="Contoh : 24.5">

                    </div>

                </div>

                <!-- BUTTON -->
                <div class="mt-4">

                    <button type="submit"
                            class="btn btn-success rounded-3 px-4">

                        Simpan Data

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection