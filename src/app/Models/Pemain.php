<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemain extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'club_id',
        'nama_pemain',
        'posisi',
        'info_kontrak_enkripsi',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'info_kontrak_enkripsi' => 'encrypted',
    ];

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }
}