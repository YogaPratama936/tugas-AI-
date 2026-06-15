<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use Illuminate\Http\Request;

// 1. Halaman Utama Dashboard (Katalog & Admin)
Route::get('/', function () {
    return view('welcome');
});

// 2. Endpoint API Utama (CRUD & Sirkulasi Perpustakaan)
Route::get('/books', [BookController::class, 'index']);      
Route::post('/books', [BookController::class, 'store']);     
Route::post('/borrow', [BorrowController::class, 'borrowBook']); 
Route::post('/return/{id}', [BorrowController::class, 'returnBook']); 

// 3. Endpoint Riwayat Transaksi untuk Dashboard Admin
Route::get('/borrow-history', [BorrowController::class, 'history']);


// ========================================================
// JALAN PINTAS UNTUK PENGUJIAN BACKEND LEWAT BROWSER BIASA
// ========================================================

// A. Jalan Pintas Tambah Buku (Test Create)
Route::get('/test-store', function () {
    $request = new Request();
    $request->replace([
        'title'  => 'Buku Sakti Laravel 13',
        'author' => 'Yoga Pratama',
        'isbn'   => '978-602-8512-' . rand(100, 999), 
        'stock'  => 5
    ]);

    $controller = new BookController();
    return $controller->store($request);
});

// B. Jalan Pintas Pinjam Buku (Test Borrow / Queue Processing)
Route::get('/test-borrow', function () {
    $request = new Request();
    $request->replace([
        'book_id'       => 1, // Meminjam buku dengan ID nomor 1
        'borrower_name' => 'Rian Siswa'
    ]);

    $controller = new BorrowController();
    return $controller->borrowBook($request);
});

// C. JALAN PINTAS PENGEMBALIAN BUKU (Test Return - BARU Ditambahkan)
// Kamu bisa tes ini lewat browser dengan mengetik: http://127.0.0.1:8000/test-return/1
Route::get('/test-return/{id}', function ($id) {
    $controller = new BorrowController();
    return $controller->returnBook($id);
});