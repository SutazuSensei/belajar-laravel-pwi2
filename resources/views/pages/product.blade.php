@extends('layouts.master')

@section('content')
@php
if (!isset($produk)) {
    $produk = [
        ['nama' => 'Sepatu', 'jumlah' => 10, 'harga' => 150000],
        ['nama' => 'Baju', 'jumlah' => 5, 'harga' => 80000],
        ['nama' => 'Celana', 'jumlah' => 8, 'harga' => 120000],
        ['nama' => 'Tas', 'jumlah' => 12, 'harga' => 200000],
    ];
}
@endphp

<h3>Daftar produk kami</h3>

<button type="button" class="btn btn-primary btn-sm mb-3">
    Tambah Produk
</button>

<table class="table table-bordered table-striped table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th scope="col" style="width: 50px;">#</th>
            <th scope="col">Nama Produk</th>
            <th scope="col" style="width: 120px;">Jumlah</th>
            <th scope="col" style="width: 180px;">Harga</th>
            <th scope="col" style="width: 180px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($produk as $item)
        <tr>
            <th scope="row">{{ $loop->iteration }}</th>
            <td>{{ $item['nama'] }}</td>
            <td>{{ $item['jumlah'] }}</td>
            <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
            <td>
                <button type="button" class="btn btn-warning btn-sm">Edit</button>
                <button type="button" class="btn btn-danger btn-sm">Hapus</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
