<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Jobs\GenerateBorrowReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Ditambahkan agar fungsi query DB manual berjalan lancar

class BorrowController extends Controller
{
    // FITUR: PEMINJAMAN BUKU (Mengurangi Stok Otomatis)
    public function borrowBook(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
        ]);

        $book = Book::find($request->book_id);

        // Validasi jika stok habis
        if ($book->stock < 1) {
            return response()->json([
                "success" => false,
                "message" => "Maaf, stok buku ini sedang kosong!"
            ], 400);
        }

        // Catat transaksi peminjaman
        $borrow = Borrow::create([
            'book_id' => $book->id,
            'borrower_name' => $request->borrower_name,
            'borrow_date' => now()->toDateString(),
            'status' => 'borrowed'
        ]);

        // Stok buku berkurang otomatis
        $book->decrement('stock');

        // Fitur Wajib #5: Antrean Queue Modern dengan Delay 10 detik (Sangat Aman untuk Versi Kamu)
        GenerateBorrowReport::dispatch($borrow)->delay(now()->addSeconds(10));

        return response()->json([
            "success" => true,
            "message" => "Buku berhasil dipinjam! Pembuatan laporan masuk antrean.",
            "data" => $borrow
        ], 201);
    }

    // FITUR: PENGEMBALIAN BUKU (Menambah Stok Kembali)
    public function returnBook($id)
    {
        $borrow = Borrow::find($id);

        if (!$borrow || $borrow->status === 'returned') {
            return response()->json([
                "success" => false,
                "message" => "Transaksi tidak ditemukan atau buku sudah dikembalikan!"
            ], 400);
        }

        // Update status peminjaman menjadi returned
        $borrow->update([
            'return_date' => now()->toDateString(),
            'status' => 'returned'
        ]);

        // Stok buku bertambah kembali otomatis
        $book = Book::find($borrow->book_id);
        $book->increment('stock');

        return response()->json([
            "success" => true,
            "message" => "Buku berhasil dikembalikan! Stok otomatis bertambah.",
            "data" => $borrow
        ], 200);
    }

    // FITUR BARU: MENGAMBIL LOG RIWAYAT PEMINJAMAN UNTUK DASHBOARD ADMIN
    public function history()
    {
        // Mengambil semua data dari tabel peminjaman urut dari yang paling baru
        $borrows = DB::table('borrows')->orderBy('id', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $borrows
        ]);
    }
}