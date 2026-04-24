<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    protected $table = 'penilaian';
    protected $primaryKey = 'id_penilaian';

    protected $fillable = [
        'pegawai_id',
        'kriteria_id',
        'periode',
        'nilai',
        'catatan',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
    ];

    // Accessor untuk periode sebagai string Y-m
    public function getPeriodeAttribute($value)
    {
        if ($value instanceof \Carbon\Carbon) {
            return $value->format('Y-m');
        }
        if (is_string($value) && preg_match('/^\d{4}-\d{2}$/', $value)) {
            return $value;
        }
        if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return substr($value, 0, 7);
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

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_id', 'id_kriteria');
    }
}

