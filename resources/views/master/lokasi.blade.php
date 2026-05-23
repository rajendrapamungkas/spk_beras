@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body">

            <!-- HEADER -->
            <div class="d-flex justify-content-between mb-4">

                <div>
                    <h4 class="fw-bold">
                        Master Lokasi Gudang
                    </h4>

                    <small class="text-muted">
                        Data lokasi penyimpanan beras
                    </small>
                </div>

                <button class="btn btn-success rounded-3">
                    + Tambah Lokasi
                </button>

            </div>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>Unit</th>
                            <th>Tumpukan</th>
                            <th>Sub Tumpukan</th>
                            <th>Kapasitas</th>
                            <th>Isi Saat Ini</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($units as $unit)

                            @foreach($unit->stackLocations as $stackLocation)

                                @foreach($stackLocation->subStacks as $item)

                                    @php

                                        $stok = $item->riceBatches->sum('quantity_koli');

                                        $persentase =
                                            $item->kapasitas > 0
                                            ? ($stok / $item->kapasitas) * 100
                                            : 0;

                                    @endphp

                                    <tr>

                                        <!-- UNIT -->
                                        <td>
                                            {{ $unit->unit_name }}
                                        </td>

                                        <!-- STACK -->
                                        <td>
                                            {{ $stackLocation->stack_code }}
                                        </td>

                                        <!-- SUB STACK -->
                                        <td>
                                            {{ $item->sub_code }}
                                        </td>

                                        <!-- KAPASITAS -->
                                        <td>
                                            {{ number_format($item->kapasitas ?? 0,0,',','.') }}
                                            Koli
                                        </td>

                                        <!-- ISI -->
                                        <td>
                                            {{ number_format($stok,0,',','.') }}
                                            Koli
                                        </td>

                                        <!-- STATUS -->
                                        <td>

                                            @if($persentase >= 90)

                                                <span class="badge bg-danger">
                                                    Penuh
                                                </span>

                                            @elseif($persentase >= 60)

                                                <span class="badge bg-warning text-dark">
                                                    Hampir Penuh
                                                </span>

                                            @else

                                                <span class="badge bg-success">
                                                    Tersedia
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            @endforeach

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection