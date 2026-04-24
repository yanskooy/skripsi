<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $table = 'kriteria';
    protected $primaryKey = 'id_kriteria';

    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'deskripsi',
        'bobot',
        'sifat',
        'skala_min',
        'skala_max',
        'is_active',
        'urutan',
    ];

    protected $casts = [
        'bobot' => 'decimal:4',
        'is_active' => 'boolean',
    ];

    // Accessor untuk kompatibilitas dengan controller
    public function getStatusAttribute()
    {
        return $this->is_active ? 'aktif' : 'nonaktif';
    }

    // Mutator untuk kompatibilitas dengan controller
    public function setStatusAttribute($value)
    {
        $this->attributes['is_active'] = ($value === 'aktif');
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'kriteria_id', 'id_kriteria');
    }
}

