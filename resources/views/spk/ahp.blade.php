@extends('layouts.app')

@section('content')

<div class="container-fluid">

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">
                Perhitungan AHP
            </h3>

            <p class="text-muted mb-0">
                Penentuan bobot kriteria menggunakan metode AHP
            </p>

        </div>

    </div>

    <!-- KRITERIA -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body">

            <h5 class="fw-bold mb-4">
                Data Kriteria
            </h5>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead class="table-light">

                        <tr>

                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th>Jenis</th>
                            <th>Bobot</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($kriteria as $item)

                        <tr>

                            <td>
                                {{ $item->kode }}
                            </td>

                            <td>
                                {{ $item->nama_kriteria }}
                            </td>

                            <td>

                                @if($item->jenis == 'benefit')

                                    <span class="badge bg-success">
                                        Benefit
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Cost
                                    </span>

                                @endif

                            </td>

                            <td>

                                {{ number_format($item->bobot, 3) }}

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <!-- MATRIX -->
    <form method="POST"
          action="{{ route('ahp.calculate') }}">

        @csrf

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body">

                <h5 class="fw-bold mb-4">

                    Matriks Perbandingan Berpasangan

                </h5>

                <div class="table-responsive">

                    <table class="table table-bordered text-center align-middle">

                        <thead class="table-light">

                            <tr>

                                <th>Kriteria</th>

                                @foreach($kriteria as $item)

                                    <th>

                                        {{ $item->kode }}

                                    </th>

                                @endforeach

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($kriteria as $baris)

                            <tr>

                                <th class="table-light">

                                    {{ $baris->kode }}

                                </th>

                                @foreach($kriteria as $kolom)

                                <td>

                                    @if($baris->id == $kolom->id)

                                        <input type="number"
                                               class="form-control text-center"
                                               name="matrix[{{ $baris->id }}][{{ $kolom->id }}]"
                                               value="1"
                                               readonly>

                                    @else

                                        <input type="number"
                                               step="0.01"
                                               class="form-control text-center"
                                               name="matrix[{{ $baris->id }}][{{ $kolom->id }}]"
                                               value="1"
                                               required>

                                    @endif

                                </td>

                                @endforeach

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <button type="submit"
                        class="btn btn-primary rounded-3">

                    Hitung Bobot

                </button>

            </div>

        </div>

    </form>

</div>

@endsection