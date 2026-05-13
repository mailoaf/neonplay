<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    use HasFactory;

    // Mendaftarkan kolom apa saja yang boleh diisi datanya
    protected $fillable = [
        'user_id',
        'product_id',
        'duration',
        'delivery_type',
        'total_price',
        'subtotal',
        'delivery_fee',
        'tax',
        'payment_method',
        'verification_path',
        'status',
        'user_notified_at',
    ];

    protected function casts(): array
    {
        return [
            'user_notified_at' => 'datetime',
        ];
    }

    // Relasi: Setiap satu pesanan (Rental) dimiliki oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}