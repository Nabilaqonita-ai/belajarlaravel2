
<?php

namespace App\Http\Controllers;

use App\Models\Product;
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

        // Mengambil semua data produk dari database
        $data_product = Product::get();

        return view('pages.product.show', [
            'data_toko' => $data_toko,
            'data_produk' => $data_product,
        ]);
    }

    public function addProduct()
    {
        return view('pages.product.addProduct');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|min:4|max:20',
            'harga' => 'required|integer|min:0',
        ]);
    }
}