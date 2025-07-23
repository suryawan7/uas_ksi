<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Club extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_club',
        'nama_pemain',
        'password',
    ];

    protected $casts = [
        'nama_pemain' => 'encrypted',
    ];

    /**
     * Mutator untuk hashing password otomatis saat menyimpan.
     */
    protected function password(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => Hash::make($value),
        );
    }
}
