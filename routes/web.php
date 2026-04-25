<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Barang;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/barang', function () {
    return view('barang.index', [
        'data' => Barang::with('kategori')->get()
    ]);
});

Route::get('/barang/{id}/pdf', function ($id) {
    $barang = \App\Models\Barang::findOrFail($id);

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.barang', [
        'barang' => $barang,
    ]);

    return $pdf->download('barang-' . $barang->kode_barang . '.pdf');
})->name('barang.pdf');

require __DIR__.'/auth.php';
