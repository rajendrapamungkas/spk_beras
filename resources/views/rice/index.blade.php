@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h4 class="fw-bold mb-1">
                        Data Beras
                    </h4>

                    <small class="text-muted">
                        Data stok dan kualitas beras gudang
                    </small>
                </div>

                <a href="/rice/create"
                   class="btn btn-success rounded-3">
                    + Tambah Data
                </a>

            </div>

            <!-- SEARCH -->
            <form action="/rice"
                  method="GET"
                  class="mb-4">

                <div class="row">

                    <div class="col-md-4">

                        <input type="text"
                               name="search"
                               class="form-control rounded-3"
                               placeholder="Cari nomor LOT..."
                               value="{{ $search ?? '' }}">

                    </div>

                    <div class="col-md-2">

                        <button type="submit"
                                class="btn btn-primary rounded-3 w-100">
                            Cari
                        </button>

                    </div>

                </div>

            </form>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>LOT</th>
                            <th>Tanggal Masuk</th>
                            <th>Expired</th>
                            <th>Kuantitas</th>
                            <th>Aroma</th>
                            <th>Warna</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($rice_batches as $rice)

                        <tr>

                            <!-- LOT -->
                            <td>
                                <span class="fw-semibold">
                                    {{ $rice->lot_number }}
                                </span>
                            </td>

                            <!-- TANGGAL -->
                            <td>
                                {{ \Carbon\Carbon::parse($rice->tanggal_masuk)->format('d M Y') }}
                            </td>

                            <!-- EXPIRED -->
                            <td>
                                {{ \Carbon\Carbon::parse($rice->expired_date)->format('d M Y') }}
                            </td>

                            <!-- KUANTITAS -->
                            <td>
                                {{ number_format($rice->quantity_koli,0,',','.') }}
                                Koli
                            </td>

                            <!-- AROMA -->
                            <td>

                                @if($rice->aroma == 1)

                                    <span class="badge bg-success">
                                        Baik
                                    </span>

                                @elseif($rice->aroma == 2)

                                    <span class="badge bg-warning text-dark">
                                        Menurun
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Buruk
                                    </span>

                                @endif

                            </td>

                            <!-- WARNA -->
                            <td>

                                @if($rice->warna == 1)

                                    <span class="badge bg-success">
                                        Normal
                                    </span>

                                @elseif($rice->warna == 2)

                                    <span class="badge bg-warning text-dark">
                                        Kusam
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Rusak
                                    </span>

                                @endif

                            </td>

                            <!-- STATUS -->
                            <td>

                                @if($rice->sisa_masa_simpan <= 90)

                                    <span class="badge bg-danger">
                                        Prioritas Keluar
                                    </span>

                                @elseif($rice->sisa_masa_simpan <= 180)

                                    <span class="badge bg-warning text-dark">
                                        Segera Keluar
                                    </span>

                                @else

                                    <span class="badge bg-success">
                                        Aman
                                    </span>

                                @endif

                            </td>

                            <!-- AKSI -->
                            <td>

                                <div class="d-flex gap-2">

                                    <a href="/rice/{{ $rice->id }}/edit"
                                       class="btn btn-warning btn-sm rounded-3">
                                        Edit
                                    </a>

                                    <form action="/rice/{{ $rice->id }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm rounded-3"
                                                onclick="return confirm('Hapus data ini?')">

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="8"
                                class="text-center text-muted py-4">

                                Tidak ada data beras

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