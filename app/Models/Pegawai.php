<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawai';
    protected $primaryKey = 'id_pegawai';

    protected $fillable = [
        'user_id',
        'kode_pegawai',
        'nama',
        'jabatan',
        'divisi',
        'tanggal_masuk',
        'email',
        'no_hp',
        'status_kepegawaian',
        'catatan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];

    // Accessor untuk kompatibilitas dengan controller
    public function getStatusAttribute()
    {
        return $this->status_kepegawaian;
    }

    // Mutator untuk kompatibilitas dengan controller
    public function setStatusAttribute($value)
    {
        $this->attributes['status_kepegawaian'] = $value;
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'pegawai_id', 'id_pegawai');
    }

    public function hasilPenilaian()
    {
        return $this->hasMany(HasilPenilaian::class, 'pegawai_id', 'id_pegawai');
    }
}

