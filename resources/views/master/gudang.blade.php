@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0 rounded-4">

        <div class="card-body">

            <h4 class="fw-bold mb-4">
                Persediaan Gudang
            </h4>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>LOT</th>
                            <th>Jenis</th>
                            <th>Lokasi</th>
                            <th>Stok</th>
                            <th>Expired</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($stok as $item)

                        <tr>

                            <td>{{ $item->lot_number }}</td>

                            <td>
                                {{ $item->riceType->nama_beras ?? '-' }}
                            </td>

                            <td>
                              {{ $item->subStack->stackLocation->unit->unit_name ?? '-' }}
    /
    {{ $item->subStack->stackLocation->stack_code ?? '-' }}.
    {{ $item->subStack->sub_code ?? '-' }}
                            </td>

                            <td>
                                {{ number_format($item->quantity_koli,0,',','.') }}
                                Koli
                            </td>

                            <td>
                                {{ $item->expired_date }}
                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection