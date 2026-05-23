@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0 rounded-4">

        <div class="card-body">

            <h4 class="fw-bold mb-4">
                Data Kriteria
            </h4>

            <table class="table table-hover">

                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Atribut</th>
                        <th>Bobot</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($kriteria as $item)

                    <tr>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama_kriteria }}</td>
                        <td>{{ $item->jenis }}</td>
                        <td>{{ $item->bobot }}</td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection