<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $primaryKey = 'id_pelanggan'; // jika bukan 'id'
    protected $keyType = 'integer';
    protected $table = "pelanggan";

    protected $fillable = [
        'nama_pelanggan',
        'hp_pelanggan',
        'alamat_pelanggan',
    ];

    public $timestamps = true;
}
