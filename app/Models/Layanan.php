<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $primaryKey = 'id_layanan'; // Primary key yang bukan 'id'
    protected $keyType = 'int'; // Tipe integer
    public $incrementing = true; // Penting agar auto-increment

    protected $table = "layanan";

    protected $fillable = [
        'nama_layanan',
        'harga_layanan',
    ];

    public $timestamps = true; // created_at dan updated_at
}
