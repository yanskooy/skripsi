<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';
    protected $primaryKey = 'id_penjualan';

    protected $fillable = [
        'id_karyawan',
        'tanggal',
        'produk',
        'jumlah',
        'nominal',
        'status',
        'catatan_admin',
        'id_admin_approve',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'integer',
        'nominal' => 'decimal:2',
    ];

    /**
     * Relationships
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }

    public function adminApprove()
    {
        return $this->belongsTo(Karyawan::class, 'id_admin_approve', 'id_karyawan');
    }
}

