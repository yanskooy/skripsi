<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';
    protected $primaryKey = 'id_absensi';

    protected $fillable = [
        'id_karyawan',
        'tanggal',
        'jam_masuk',
        'foto_selfie',
        'lat',
        'long',
        'jarak_dari_kantor',
        'status_kehadiran',
        'status_validasi',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_masuk' => 'datetime',
        'lat' => 'decimal:8',
        'long' => 'decimal:8',
        'jarak_dari_kantor' => 'decimal:2',
    ];

    /**
     * Relationships
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }
}

