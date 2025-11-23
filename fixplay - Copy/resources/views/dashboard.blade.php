@extends('layouts.fixplay')

@section('title','Kasir Fixplay')
@section('page_title','Kasir Fixplay')

@section('page_content')
  {{-- Konten dashboard kamu di sini --}}
  <div class="row g-3">
    <div class="col-lg-4">
      <div class="card card-dark">
        <div class="card-body">
          <div class="text-soft">Pendapatan PS (harian)</div>
          <div class="display-5 fw-bold">{{ number_format($todayPs,0,',','.') }}</div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card card-dark">
        <div class="card-body">
          <div class="text-soft">Total (PS + Produk)</div>
          <div class="display-5 fw-bold">{{ number_format($todayTotal,0,',','.') }}</div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card card-dark">
        <div class="card-body">
          <div class="text-soft">Pendapatan Produk (harian)</div>
          <div class="display-5 fw-bold">{{ number_format($todayProd,0,',','.') }}</div>
        </div>
      </div>
    </div>
  </div>
@endsection
