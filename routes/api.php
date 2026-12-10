<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CategoryApiController;

// 1. Endpoint sederhana untuk memastikan REST API berjalan
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API Laravel 12 PWI2 berhasil berjalan!',
    ], 200);
});

// 2. Endpoint REST API Produk (Tabel products - Model Product)
Route::get('/products', [ProductApiController::class, 'index'])->name('api.products.index');
Route::get('/products/{id}', [ProductApiController::class, 'show'])->name('api.products.show');

// 3. Endpoint REST API Kategori Produk (Tabel category_product - Model CategoryProduct)
Route::get('/categories', [CategoryApiController::class, 'index'])->name('api.categories.index');
Route::get('/categories/{id}', [CategoryApiController::class, 'show'])->name('api.categories.show');

Route::post('/products', [ProductApiController::class, 'store'])
    ->name('api.products.store');

// 4. Endpoint REST API Audio Narasi (Format Base64)
Route::get('/narasi-audio', function () {
    $folderPath = public_path('audio_narasi');

    if (!File::exists($folderPath)) {
        return response()->json([
            'success' => false,
            'message' => 'Folder audio_narasi tidak ditemukan di dalam folder public',
        ], 404);
    }

    $files = File::files($folderPath);

    // Urutkan file secara alami (1 sampai 14)
    usort($files, function ($a, $b) {
        return strnatcmp($a->getFilename(), $b->getFilename());
    });

    $data = [];
    foreach ($files as $index => $file) {
        $rawAudio = File::get($file->getPathname());
        $data[] = [
            'id'           => $index + 1,
            'judul'        => $file->getFilenameWithoutExtension(),
            'audio_base64' => base64_encode($rawAudio),
        ];
    }

    return response()->json([
        'success' => true,
        'total'   => count($data),
        'data'    => $data,
    ], 200);
})->name('api.narasi.audio');