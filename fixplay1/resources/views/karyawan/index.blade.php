@extends('layouts.fixplay')

@section('title','Daftar Karyawan')
@section('page_title','Daftar Karyawan')

@section('page_content')

<a href="{{ route('karyawan.create') }}" class="btn btn-success mb-3">Tambah Karyawan</a>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>Nama</th>
      <th>Email</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($karyawan as $k)
    <tr>
      <td>{{ $k->name }}</td>
      <td>{{ $k->email }}</td>
      <td>
        <a href="{{ route('karyawan.edit', $k->id) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('karyawan.destroy', $k->id) }}" method="POST" style="display:inline">
          @csrf @method('DELETE')
          <button class="btn btn-danger" onclick="return confirm('Hapus karyawan ini?')">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

@endsection
