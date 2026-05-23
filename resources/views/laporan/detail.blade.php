@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="card border-0 shadow-sm rounded-4">

<div class="card-body">

<a href="/laporan"
   class="btn btn-secondary mb-3">

    Kembali

</a>

<h4 class="fw-bold">

    Detail Pengeluaran

</h4>

<hr>

<div class="row mb-4">

<div class="col-md-6">

<strong>No Dokumen :</strong>

<br>

{{ $transaksi->transaction_number }}

</div>

<div class="col-md-6">

<strong>Tanggal :</strong>

<br>

{{ $transaksi->transaction_date }}

</div>

</div>

<div class="row mb-4">

<div class="col-md-6">

<strong>Jenis Beras :</strong>

<br>

{{ $transaksi->riceType->nama_beras }}

</div>

<div class="col-md-6">

<strong>Total Qty :</strong>

<br>

{{ number_format($transaksi->quantity,0,',','.') }}
Koli

</div>

</div>

<div class="mb-4">

<strong>Keterangan :</strong>

<br>

{{ $transaksi->description }}

</div>

<hr>

<h5 class="fw-bold mb-3">

LOT Yang Dikeluarkan

</h5>

<div class="table-responsive">

<table class="table table-hover">

<thead class="table-light">

<tr>

<th>LOT</th>
<th>Unit</th>
<th>Tumpukan</th>
<th>Qty Keluar</th>
<th>Ranking SAW</th>

</tr>

</thead>

<tbody>

@foreach($transaksi->details as $detail)

<tr>

<td>

{{ $detail->riceBatch->lot_number }}

</td>

<td>

{{ $detail->riceBatch->subStack->stackLocation->unit->unit_name ?? '-' }}

</td>

<td>

{{ $detail->riceBatch->subStack->stackLocation->stack_code ?? '-' }}

</td>

<td>

{{ number_format($detail->quantity_out,0,',','.') }}

Koli

</td>

<td>

{{ $detail->ranking }}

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