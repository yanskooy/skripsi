<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bonus extends Model
{
    use HasFactory;

    protected $table = 'bonus';
    protected $primaryKey = 'id_bonus';

    protected $fillable = [
        'id_karyawan',
        'bulan',
        'total_penjualan',
        'bonus',
    ];

    protected $casts = [
        'bulan' => 'date',
        'total_penjualan' => 'decimal:2',
        'bonus' => 'decimal:2',
    ];

    /**
     * Relationships
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'id_karyawan', 'id_karyawan');
    }
}

