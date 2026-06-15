<?php

namespace App\Jobs;

use App\Models\Borrow;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;

class GenerateBorrowReport implements ShouldQueue
{
    use Queueable, SerializesModels;

    // Konstruktor menerima model transaksi peminjaman
    public function __construct(public Borrow $borrow) {}

    public function handle(): void
    {
        // Menyimpan log simulasi pembuatan laporan di background proses
        logger("Sistem Queue Sukses: Laporan dibuat untuk peminjam " . $this->borrow->borrower_name);
    }
}