@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="card border-0 shadow-sm rounded-4">

<div class="card-body">

<h4 class="fw-bold mb-4">
Perankingan SAW
</h4>

<form method="GET" action="/saw">

<div class="row mb-4">

<div class="col-md-4">

<label class="form-label">
Jenis Beras
</label>

<select name="rice_type"
        class="form-select">

<option value="">
Semua Jenis
</option>

@foreach($jenisBeras as $item)

<option value="{{ $item->id }}"
{{ request('rice_type') == $item->id ? 'selected' : '' }}>

{{ $item->nama_beras }}

</option>

@endforeach

</select>

</div>

<div class="col-md-3">

<label class="form-label">
Tahun Masuk
</label>

<select name="tahun"
        class="form-select">

<option value="">
Semua Tahun
</option>

@for($i=date('Y'); $i>=2020; $i--)

<option value="{{ $i }}"
    {{ request('tahun') == $i ? 'selected' : '' }}>

    {{ $i }}

</option>

@endfor

</select>

</div>

<div class="col-md-3">

<label class="form-label">
Unit Gudang
</label>

<select name="unit"
        class="form-select">

<option value="">
Semua Unit
</option>

@foreach($units as $unit)

<option value="{{ $unit->id }}"
    {{ request('unit') == $unit->id ? 'selected' : '' }}>

    {{ $unit->unit_name }}

</option>

@endforeach

</select>

</div>

<div class="col-md-2 d-flex align-items-end">

<button class="btn btn-primary w-100">

Filter

</button>

</div>

</div>

</form>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-light">

<tr>

<th>Ranking</th>
<th>LOT</th>
<th>Jenis Beras</th>
<th>Unit</th>
<th>Tumpukan</th>
<th>Nilai SAW</th>

</tr>

</thead>

<tbody>

@foreach($hasil as $index => $item)

<tr>

<td>

@if($index == 0)

<span class="badge bg-danger">
#1
</span>

@else

<span class="badge bg-primary">
#{{ $index + 1 }}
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

<strong>

{{ number_format($item['nilai'],4) }}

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