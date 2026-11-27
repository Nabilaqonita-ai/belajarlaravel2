@extends('layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            Detail Produk
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="200">Nama Produk</th>
                    <td>{{ $produk->name_product }}</td>
                </tr>
                <tr>
                    <th>Stok Produk</th>
                    <td>{{ $produk->stock_product }}</td>
                </tr>
                <tr>
                    <th>Harga Produk</th>
                    <td>Rp. {{ number_format($produk->price_product, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Deskripsi Produk</th>
                    <td>{{ $produk->desc_product }}</td>
                </tr>
            </table>
            <a href="/product" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection