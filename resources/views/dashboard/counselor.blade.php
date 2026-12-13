@extends('layouts.app')

@section('title', 'Dashboard Guru BK')

@section('content')
    @include('dashboard._hero')

    <h2 class="section-title">Ringkasan Kedisiplinan</h2>
    <div class="row g-3 mb-3">
        <div class="col-12 col-md-4">
            @include('dashboard._stat', ['label' => 'Peserta Didik Aktif', 'value' => $totalStudents])
        </div>
        <div class="col-6 col-md-4">
            @include('dashboard._stat', ['label' => 'Pernah Melanggar', 'value' => $withViolations])
        </div>
        <div class="col-6 col-md-4">
            @include('dashboard._stat', ['label' => 'Tidak Pernah Melanggar', 'value' => $withoutViolations])
        </div>
    </div>

    <div class="row g-3">
        <div class="col-6">
            @include('dashboard._stat', ['label' => 'Total Pelanggaran', 'value' => $totalViolations])
        </div>
        <div class="col-6">
            @include('dashboard._stat', ['label' => 'Akumulasi Poin', 'value' => $totalPoints])
        </div>
    </div>
@endsection