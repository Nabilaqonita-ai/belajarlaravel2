@extends('layouts.master')

@section('content')
    <h2>Daftar produk kami</h2>

    <hr>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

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
                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapus{{ $item->id_product }}">
                                    Hapus
                                </button>

                                <a href="/product/{{ $item->id_product }}/edit" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <a href="/product/{{ $item->id_product }}" class="btn btn-info btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($data_produk as $item)
        <div class="modal fade" id="hapus{{ $item->id_product }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="/product/{{ $item->id_product }}" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">KONFIRMASI ULANG !!!</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus produk <b>{{ $item->name_product }}</b>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus Data</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection