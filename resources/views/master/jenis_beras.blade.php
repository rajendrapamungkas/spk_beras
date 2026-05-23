@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0 rounded-4">

        <div class="card-body">

            <div class="d-flex justify-content-between mb-4">

                <div>
                    <h4 class="fw-bold">Jenis Beras</h4>
                    <small class="text-muted">
                        Data master jenis beras
                    </small>
                </div>

                <button class="btn btn-success rounded-3">
                    + Tambah Jenis
                </button>

            </div>

            <table class="table table-hover">

                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Beras</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($jenisBeras as $item)

                    <tr>
                        <td>{{ $item->kode_beras }}</td>
                        <td>{{ $item->nama_beras }}</td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection