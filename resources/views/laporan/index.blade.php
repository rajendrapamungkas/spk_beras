@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">

        <h3 class="fw-bold mb-1">
            Laporan Pengeluaran Beras
        </h3>

        <p class="text-muted mb-0">
            Riwayat transaksi pengeluaran beras dari gudang
        </p>

    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body">

            <form method="GET" action="/laporan">

                <div class="row">

                    <div class="col-md-3">

                        <label class="form-label">
                            Tanggal Awal
                        </label>

                        <input type="date"
                               name="tanggal_awal"
                               class="form-control"
                               value="{{ request('tanggal_awal') }}">

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                               name="tanggal_akhir"
                               class="form-control"
                               value="{{ request('tanggal_akhir') }}">

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">
                            Jenis Beras
                        </label>

                        <select name="rice_type"
                                class="form-select">

                            <option value="">
                                Semua Jenis
                            </option>

                            @foreach($jenisBeras as $jenis)

                            <option value="{{ $jenis->id }}"
                                {{ request('rice_type') == $jenis->id ? 'selected' : '' }}>

                                {{ $jenis->nama_beras }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-2 d-flex align-items-end">

                        <button class="btn btn-primary w-100">
                            Tampilkan
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- RINGKASAN --}}
    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body">

                    <small class="text-muted">
                        Total Dokumen
                    </small>

                    <h3 class="fw-bold">
                        {{ $totalDokumen }}
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body">

                    <small class="text-muted">
                        Total Pengeluaran
                    </small>

                    <h3 class="fw-bold">
                        {{ number_format($totalQty,0,',','.') }}
                        Koli
                    </h3>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body">

                    <small class="text-muted">
                        Jenis Beras Keluar
                    </small>

                    <h3 class="fw-bold">
                        {{ $jumlahJenis }}
                    </h3>

                </div>

            </div>

        </div>

    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>Tanggal</th>
                            <th>No Dokumen</th>
                            <th>Jenis Beras</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($transaksi as $item)

                        <tr>

                            <td>

                                {{ \Carbon\Carbon::parse($item->transaction_date)->format('d-m-Y') }}

                            </td>

                            <td>

                                {{ $item->transaction_number }}

                            </td>

                            <td>

                                {{ $item->riceType->nama_beras ?? '-' }}

                            </td>

                            <td>

                                {{ number_format($item->quantity,0,',','.') }}
                                Koli

                            </td>

                            <td>

                                {{ $item->description }}

                            </td>

                            <td>

                                <a href="/laporan/{{ $item->id }}"
                                   class="btn btn-sm btn-outline-primary">

                                    Detail

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6"
                                class="text-center text-muted">

                                Belum ada data pengeluaran

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection