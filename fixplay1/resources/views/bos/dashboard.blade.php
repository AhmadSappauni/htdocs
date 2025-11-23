@extends('layouts.fixplay')

@section('title', 'Dashboard Bos | Kasir Fixplay')
@section('page_title', 'Dashboard Bos')

@section('page_content')

<div class="row g-3">

    {{-- Pendapatan PS Harian --}}
    <div class="col-lg-4">
        <div class="card card-dark">
            <div class="card-body">
                <div class="text-soft">Pendapatan PS (harian)</div>
                <div class="display-5 fw-bold">{{ number_format($todayPs, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    {{-- Total Semua Pendapatan --}}
    <div class="col-lg-4">
        <div class="card card-dark">
            <div class="card-body">
                <div class="text-soft">Total (PS + Produk)</div>
                <div class="display-5 fw-bold">{{ number_format($todayTotal, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    {{-- Pendapatan Produk Harian --}}
    <div class="col-lg-4">
        <div class="card card-dark">
            <div class="card-body">
                <div class="text-soft">Pendapatan Produk (harian)</div>
                <div class="display-5 fw-bold">{{ number_format($todayProd, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

</div>


{{-- Statistik Tambahan Untuk Bos (Opsional) --}}
<div class="row g-3 mt-4">

    <div class="col-lg-6">
        <div class="card card-dark">
            <div class="card-body">
                <div class="text-soft">Jumlah Transaksi Hari Ini</div>
                <div class="display-6 fw-bold">{{ number_format($transactionCount ?? 0) }}</div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-dark">
            <div class="card-body">
                <div class="text-soft">Total Pendapatan Bulan Ini</div>
                <div class="display-6 fw-bold">{{ number_format($monthlyTotal ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

</div>

@endsection
