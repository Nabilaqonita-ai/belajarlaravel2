@extends('layouts.master')

@section('content')
<div class="card">
    <div class="card-header">Tambah Data Produk</div>
    <div class="card-body">
        <form action="/product" method="POST">
            @csrf

            <div class="row">
                <div class="col-sm-6">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="name_product" class="form-control" value="{{ old('name_product') }}">

                        @error('name_product')
                            <div id="nameHelp" class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="mb-3">
                        <label class="form-label">Stock Produk</label>
                        <input type="number" name="stock_product" class="form-control" value="{{ old('stock_product') }}">

                        @error('stock_product')
                            <div id="stockHelp" class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="mb-3">
                        <label class="form-label">Harga Produk</label>
                        <input type="number" name="price_product" class="form-control" value="{{ old('price_product') }}">

                        @error('price_product')
                            <div id="priceHelp" class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-sm-12 mb-3">
                    <label class="form-label">Kategori Produk</label>

                    <select name="id_category" class="form-select">
                        <option value="">-- Pilih Kategori --</option>

                        @foreach ($data_kategori as $kategori)
                            <option value="{{ $kategori->id_category }}"
                                {{ old('id_category') == $kategori->id_category ? 'selected' : '' }}>
                                {{ $kategori->category_name }}
                            </option>
                        @endforeach
                    </select>

                    @error('id_category')
                        <div class="form-text text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <div class="form-floating">
                        <textarea class="form-control" name="desc_product" rows="10">{{ old('desc_product') }}</textarea>
                        <label>Deskripsi Produk</label>

                        @error('desc_product')
                            <div id="descHelp" class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-sm-12 mt-3">
                    <button type="submit" class="btn btn-primary">
                        Tambah Data
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
