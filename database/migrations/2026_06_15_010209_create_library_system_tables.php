<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Tabel Utama untuk CRUD Buku (Fitur Kasus Perpustakaan)
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');         // Judul Buku
            $table->string('author');        // Penulis / Pengarang
            $table->string('isbn')->unique(); // Kode ISBN Buku (Unik)
            $table->integer('stock');        // Jumlah Stok Buku
            $table->timestamps();
        });

        // 2. Tabel Transaksi Peminjaman & Pengembalian Buku
        Schema::create('borrows', function (Blueprint $table) {
            $table->id();
            // Menghubungkan transaksi ke ID Buku di tabel books
            $table->foreignId('book_id')->constrained()->onDelete('cascade'); 
            $table->string('borrower_name'); // Nama Siswa yang meminjam
            $table->date('borrow_date');     // Tanggal Pinjam
            $table->date('return_date')->nullable(); // Tanggal Kembali (Kosong jika belum dikembalikan)
            $table->enum('status', ['borrowed', 'returned'])->default('borrowed'); // Status Buku
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrows');
        Schema::dropIfExists('books');
    }
};