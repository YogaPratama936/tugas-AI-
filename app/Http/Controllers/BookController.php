<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
// TAMBAHKAN IMPORT BERIKUT AGAR ATTRIBUTE DI BAWAH TIDAK ERROR:
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;

// Fitur Wajib #3 & #4: PHP Attributes Modern untuk Proteksi Keamanan dan Middleware
// (Catatan: Kita beri komentar // di depannya agar kamu bisa tes langsung di browser tanpa terblokir auth)
// #[Middleware('auth:api')]
// #[PreventRequestForgery]
class BookController extends Controller
{
    public function __construct()
    {
        // Fitur Wajib #2: Memaksa response aplikasi selalu otomatis berformat JSON rapi
        if (request()->hasMacro('prefersJsonResponses')) {
            request()->prefersJsonResponses();
        }
    }

    // [READ] Mengambil Semua Data Buku Perpustakaan
    public function index()
    {
        $books = Book::all();
        return response()->json([
            "success" => true,
            "message" => "Data buku berhasil diambil",
            "data" => $books
        ], 200);
    }

    // [CREATE] Menambahkan Buku Baru ke Sistem
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'stock' => 'required|integer|min:0',
        ]);

        $book = Book::create($validated);

        return response()->json([
            "success" => true,
            "message" => "Buku baru berhasil didaftarkan ke dalam sistem",
            "data" => $book
        ], 201);
    }
}