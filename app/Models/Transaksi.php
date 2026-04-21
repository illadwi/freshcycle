<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'tgl_transaksi',
        'id_pelanggan',
        'id_layanan',
        'harga_layanan',
        'berat',
        'total_harga',
        'bayar',
        'kembalian',
        'tgl_selesai',
    ];

    protected $casts = [
        'tgl_transaksi' => 'datetime',
        'tgl_selesai' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'id_layanan');
    }

    public function getTotalAttribute()
    {
        return $this->harga_layanan * $this->berat;
    }

    public function getKembalianAttribute()
    {
        return max(0, ($this->bayar ?? 0) - $this->total);
    }
}
