<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Tambahkan semua kolom baru ke sini agar diizinkan masuk ke database
    protected $fillable = [
        'user_id',
        'customer_name',   // Baru
        'table_number',    // Baru
        'payment_method',  // Baru
        'subtotal',        // Baru
        'tax',             // Baru
        'discount',        // Baru
        'total_amount',
        'transaction_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)->withPivot('quantity', 'price_at_transaction');
    }
}