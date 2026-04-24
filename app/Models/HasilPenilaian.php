<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilPenilaian extends Model
{
    use HasFactory;

    protected $table = 'hasil_penilaian';
    protected $primaryKey = 'id_hasil';

    protected $fillable = [
        'pegawai_id',
        'periode',
        'nilai_akhir',
        'ranking',
        'status_bonus',
        'rekomendasi',
        'detail_perhitungan',
        'diproses_pada',
    ];

    protected $casts = [
        'nilai_akhir' => 'decimal:4',
        'detail_perhitungan' => 'array',
        'diproses_pada' => 'datetime',
    ];

    // Accessor untuk periode sebagai string Y-m (untuk display)
    public function getPeriodeAttribute($value)
    {
        // Jika sudah di-cast sebagai Carbon, format ke Y-m
        if ($value instanceof \Carbon\Carbon) {
            return $value->format('Y-m');
        }
        // Jika string dengan format Y-m-d, ambil Y-m saja
        if (is_string($value) && preg_match('/^(\d{4}-\d{2})-\d{2}$/', $value, $matches)) {
            return $matches[1];
        }
        // Jika sudah format Y-m, return as is
        if (is_string($value) && preg_match('/^\d{4}-\d{2}$/', $value)) {
            return $value;
        }
        return $value;
    }

    // Mutator untuk periode
    public function setPeriodeAttribute($value)
    {
        // Convert Y-m format to date (first day of month)
        if (preg_match('/^\d{4}-\d{2}$/', $value)) {
            $this->attributes['periode'] = $value . '-01';
        } else {
            $this->attributes['periode'] = $value;
        }
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id', 'id_pegawai');
    }
}

