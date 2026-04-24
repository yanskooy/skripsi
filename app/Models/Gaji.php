<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
    use HasFactory;

    protected $table = 'gaji';
    protected $primaryKey = 'id_gaji';

    protected $fillable = [
        'id_karyawan',
        'bulan',
        'gaji_pokok',
        'gaji_harian',
        'total_gaji_harian',
        'insentif',
        'bonus',
        'total_gaji',
        'persentase_kehadiran',
        'jumlah_hari_kerja',
        'jumlah_hari_hadir',
    ];

    protected $casts = [
        'bulan' => 'date',
        'gaji_pokok' => 'decimal:2',
        'gaji_harian' => 'decimal:2',
        'total_gaji_harian' => 'decimal:2',
        'insentif' => 'decimal:2',
        'bonus' => 'decimal:2',
        'total_gaji' => 'decimal:2',
        'persentase_kehadiran' => 'decimal:2',
        'jumlah_hari_kerja' => 'integer',
        'jumlah_hari_hadir' => 'integer',
    ];

    /**
     * Relationships
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }
}

