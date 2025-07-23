<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Karyawan extends Model
{
    use HasFactory;

    protected $fillable = ['nama_karyawan', 'jabatan'];

    public function gajis(): HasMany
    {
        return $this->hasMany(Gaji::class);
    }
}