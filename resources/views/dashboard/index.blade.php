@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- TITLE -->
    <div class="mb-4">
        <h2 class="fw-bold">Dashboard</h2>
        <p class="text-muted">
            Monitoring stok dan prioritas distribusi beras BULOG
        </p>
    </div>

    {{-- Statistik --}}
    @include('dashboard.statistik')
      {{-- map --}}
    @include('dashboard.map')

    {{-- Laporan / Ranking --}}
    @include('dashboard.laporan')

    {{-- Notifikasi --}}
    @include('dashboard.notifikasi')

    {{-- Grafik --}}
    @include('dashboard.grafik')
   

</div>

@endsection