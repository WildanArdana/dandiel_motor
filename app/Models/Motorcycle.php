<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

// Pastikan tidak ada lagi 'implements HasMedia' atau 'use InteractsWithMedia'
class Motorcycle extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'gallery', // <-- Tambahkan ini
        'brand',
        'model',
        'year',
        'vin',
        'engine_number',
        'cost_price',
        'status',
        'description'
    ];

    // Tambahkan ini untuk memberitahu Laravel bahwa 'gallery' adalah array
    protected $casts = [
        'gallery' => 'array',
    ];

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }
}