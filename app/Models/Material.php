<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    /**
     * Tentukan kolom yang bisa diisi secara massal.
     * Sesuaikan dengan nama kolom yang ada di tabel 'materials' Anda.
     */
    protected $fillable = [
        'name', 
        'code', 
        'unit',
        'stock'
    ];
}