@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="card border-0 shadow-sm rounded-4">

<div class="card-body">

<h4 class="fw-bold mb-4">

Riwayat Hasil SAW

</h4>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-light">

<tr>

<th>Ranking</th>
<th>LOT</th>
<th>Jenis Beras</th>
<th>Unit</th>
<th>Tumpukan</th>
<th>Nilai Preferensi</th>

</tr>

</thead>

<tbody>

@foreach($riwayat as $item)

<tr>

<td>

<span class="badge bg-primary">

{{ $item->ranking }}

</span>

</td>

<td>

{{ $item->riceBatch->lot_number }}

</td>

<td>

{{ $item->riceBatch->riceType->nama_beras ?? '-' }}

</td>

<td>

{{ $item->riceBatch->subStack->stackLocation->unit->unit_name ?? '-' }}

</td>

<td>

{{ $item->riceBatch->subStack->stackLocation->stack_code ?? '-' }}

</td>

<td>

<strong>

{{ number_format($item->nilai_preferensi,4) }}

</strong>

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