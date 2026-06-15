<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{
    // Konfigurasi kolom untuk mencatat transaksi peminjaman sirkulasi perpus
    protected $fillable = ['book_id', 'borrower_name', 'borrow_date', 'return_date', 'status'];

    // Relasi balik: Menghubungkan data pinjam ke data buku
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}