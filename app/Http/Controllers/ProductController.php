<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $data_toko = [
            'nama_toko' => 'Toko Nabila',
            'alamat_toko' => 'Bandung',
            'status_toko' => 'Aktif'
        ];

        // Mengambil semua data produk
        $data_product = Product::get();

        return view('pages.product.show', [
            'data_toko' => $data_toko,
            'data_produk' => $data_product,
        ]);
    }

    public function addProduct()
    {
        // Mengambil seluruh data kategori
        $data_kategori = Category::all();

        // Mengirim data kategori ke halaman tambah produk
        return view('pages.product.addProduct', [
            'data_kategori' => $data_kategori,
        ]);
    }

    public function store(Request $request)
    {
        // Validasi data produk
        $validated = $request->validate([
            'name_product' => 'required|min:4|max:20',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product' => 'required',
            'id_category' => 'required|exists:category_product,id_category',
        ]);

        // Menyimpan data produk ke database
        Product::create($validated);

        return redirect('/product')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function show($id)
    {
        $data = Product::findOrFail($id);

        return view('pages.product.detail', [
            'produk' => $data,
        ]);
    }

    public function edit($id)
    {
        $data = Product::findOrFail($id);
        $data_kategori = Category::all();

        return view('pages.product.edit', [
            'produk' => $data,
            'data_kategori' => $data_kategori,
        ]);
    }

    public function update($id, Request $request)
    {
        $validated = $request->validate([
            'name_product' => 'required|min:4|max:20',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product' => 'required',
        ]);

        $data = Product::findOrFail($id);
        $data->update($validated);

        return redirect('/product')
            ->with('success', 'Data Berhasil Diupdate');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();

        return redirect('/product')
            ->with('success', 'Data Berhasil Dihapus');
    }
}