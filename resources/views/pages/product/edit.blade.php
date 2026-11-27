@extends('layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">
            Edit Data Produk
        </div>
        <div class="card-body">
            <form action="/product/{{ $produk->id_product }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="name_product" class="form-control" value="{{ old('name_product', $produk->name_product) }}">
                            @error('name_product')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label class="form-label">Stok Produk</label>
                            <input type="number" name="stock_product" class="form-control" value="{{ old('stock_product', $produk->stock_product) }}">
                            @error('stock_product')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label class="form-label">Harga Produk</label>
                            <input type="number" name="price_product" class="form-control" value="{{ old('price_product', $produk->price_product) }}">
                            @error('price_product')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control" name="desc_product" rows="5">{{ old('desc_product', $produk->desc_product) }}</textarea>
                            <label>Deskripsi Produk</label>
                            @error('desc_product')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-sm-12 mt-3">
                        <button type="submit" class="btn btn-primary">Update Data</button>
                        <a href="/product" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection