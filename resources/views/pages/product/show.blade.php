
@extends('layouts.master')

@section('content')
    <h2>Daftar produk kami</h2>

    <hr>

    <a href="/product/addProduct" class="btn btn-primary btn-sm mb-2">
        Tambah Data
    </a>

    <div class="card">
        <div class="card-header">
            Produk Kami
        </div>

        <div class="alert alert-primary">
            <b>Nama Toko:</b> {{ $data_toko['nama_toko'] }}
            <br>
            <b>Alamat Toko:</b> {{ $data_toko['alamat_toko'] }}
            <br>
            <b>Status Toko:</b> {{ $data_toko['status_toko'] }}
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data_produk as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->name_product }}</td>
                            <td>{{ $item->stock_product }}</td>
                            <td>Rp. {{ number_format($item->price_product, 0, ',', '.') }}</td>
                            <td>{{ $item->desc_product }}</td>

                            <td>
                                <a href="#" class="btn btn-danger btn-sm">
                                    Delete
                                </a>

                                <a href="#" class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
