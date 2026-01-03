<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Pastikan 'image' ada di sini!
    protected $fillable = [
        'name',
        'price',
        'stock',
        'image', // <--- TAMBAHKAN INI
    ];
}