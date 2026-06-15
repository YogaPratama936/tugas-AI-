<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // Mengizinkan kolom-kolom ini diisi data secara massal (Mass Assignment)
    protected $fillable = ['title', 'author', 'isbn', 'stock'];
}