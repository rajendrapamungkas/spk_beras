@extends('layouts.app')

@section('content')
@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

@if(session('error'))

<div class="alert alert-danger">

    {{ session('error') }}

</div>

@endif
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                Pengeluaran Beras
            </h3>

            <p class="text-muted mb-0">
                Pengeluaran stok berdasarkan rekomendasi SAW
            </p>

        </div>

    </div>

    {{-- FORM PERMINTAAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body">

            <h5 class="fw-bold mb-4">
                Form Permintaan Pengeluaran
            </h5>

            <form method="GET"
                  action="/pengeluaran/rekomendasi">

                @csrf

                <div class="row">

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Nomor Dokumen
                        </label>

                        <input type="text"
                               name="transaction_number"
                               class="form-control"
                               required
                               value="{{ $form['transaction_number'] ?? '' }}">

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Jenis Beras
                        </label>

                        <select name="rice_type_id"
                                class="form-select"
                                required>

                            <option value="">
                                Pilih Jenis Beras
                            </option>

                            @foreach($jenisBeras as $jenis)

                            <option value="{{ $jenis->id }}"
                                {{ ($form['rice_type_id'] ?? '') == $jenis->id ? 'selected' : '' }}>

                                {{ $jenis->nama_beras }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-2 mb-3">

                        <label class="form-label">
                            Kuantum (Koli)
                        </label>

                        <input type="number"
                               name="quantity"
                               class="form-control"
                               required
                               value="{{ $form['quantity'] ?? '' }}">

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Keterangan
                        </label>

                        <input type="text"
                               name="description"
                               class="form-control"
                               value="{{ $form['description'] ?? '' }}">

                    </div>

                </div>

                <button type="submit"
                        class="btn btn-primary">

                    Cari Rekomendasi LOT

                </button>

            </form>

        </div>

    </div>

    {{-- HASIL REKOMENDASI --}}
    @if(isset($saran) && count($saran) > 0)

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body">

            <h5 class="fw-bold mb-4">

                Rekomendasi Pengeluaran Berdasarkan SAW

            </h5>

            <form method="POST"
                  action="/pengeluaran/simpan">

                @csrf

                {{-- data header transaksi --}}
                <input type="hidden"
                       name="transaction_number"
                       value="{{ $form['transaction_number'] }}">

                <input type="hidden"
                       name="rice_type_id"
                       value="{{ $form['rice_type_id'] }}">

                <input type="hidden"
                       name="quantity"
                       value="{{ $form['quantity'] }}">

                <input type="hidden"
                       name="description"
                       value="{{ $form['description'] }}">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>

                                <th>Ranking</th>
                                <th>LOT</th>
                                <th>Jenis Beras</th>
                                <th>Unit</th>
                                <th>Tumpukan</th>
                                <th>Stok</th>
                                <th>Nilai SAW</th>
                                <th>Jumlah Diambil</th>

                            </tr>

                        </thead>

                        <tbody>

                            @php
                                $totalKeluar = 0;
                            @endphp

                            @foreach($saran as $item)

                            @php
                                $totalKeluar += $item['ambil'];
                            @endphp

                            <tr>

                                <td>

                                    @if($item['ranking'] == 1)

                                        <span class="badge bg-danger">

                                            #1

                                        </span>

                                    @else

                                        <span class="badge bg-primary">

                                            #{{ $item['ranking'] }}

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    {{ $item['batch']->lot_number }}

                                </td>

                                <td>

                                    {{ $item['batch']->riceType->nama_beras }}

                                </td>

                                <td>

                                    {{ $item['batch']->subStack->stackLocation->unit->unit_name ?? '-' }}

                                </td>

                                <td>

                                    {{ $item['batch']->subStack->stackLocation->stack_code ?? '-' }}

                                </td>

                                <td>

                                    {{ number_format($item['batch']->quantity_koli,0,',','.') }}

                                </td>

                                <td>

                                    {{ number_format($item['saw'],4) }}

                                </td>

                                <td>

                                    <input type="hidden"
                                           name="batch_id[]"
                                           value="{{ $item['batch']->id }}">

                                    <input type="hidden"
                                           name="ranking[]"
                                           value="{{ $item['ranking'] }}">

                                    <input type="hidden"
                                           name="saw_score[]"
                                           value="{{ $item['saw'] }}">

                                    <input type="number"
                                           name="qty_out[]"
                                           class="form-control"
                                           value="{{ $item['ambil'] }}"
                                           min="0">

                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                        <tfoot>

                            <tr>

                                <th colspan="7"
                                    class="text-end">

                                    Total Pengeluaran

                                </th>

                                <th>

                                    {{ number_format($totalKeluar,0,',','.') }}
                                    Koli

                                </th>

                            </tr>

                        </tfoot>

                    </table>

                </div>

                <div class="mt-4">

                    <button type="submit"
                            class="btn btn-success">

                        Validasi Pengeluaran

                    </button>

                </div>

            </form>

        </div>

    </div>

    @endif

</div>

@endsection