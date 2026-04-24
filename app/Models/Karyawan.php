<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Support\Facades\Hash;

class Karyawan extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $table = 'karyawan';
    protected $primaryKey = 'id_karyawan';
    public $incrementing = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nama',
        'jabatan',
        'gaji_pokok',
        'username',
        'password',
        'lokasi_kantor_lat',
        'lokasi_kantor_long',
        'role',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'gaji_pokok' => 'decimal:2',
        'lokasi_kantor_lat' => 'decimal:8',
        'lokasi_kantor_long' => 'decimal:8',
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [
            'role' => $this->role,
            'nama' => $this->nama,
        ];
    }

    /**
     * Get the name of the unique identifier for the user.
     * This is used for authentication (login), not for retrieving by ID
     * For retrieving by ID, Laravel uses primary key (id_karyawan)
     *
     * @return string
     */
    public function getAuthIdentifierName()
    {
        // Return primary key for ID-based lookups
        return $this->getKeyName();
    }
    
    /**
     * Get the name of the unique identifier for credentials (login).
     * This is used when logging in with username/password
     *
     * @return string
     */
    public function getAuthIdentifierNameForCredentials()
    {
        return 'username';
    }

    /**
     * Hash password before saving
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    /**
     * Relationships
     */
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'id_karyawan', 'id_karyawan');
    }

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_karyawan', 'id_karyawan');
    }

    public function bonus()
    {
        return $this->hasMany(Bonus::class, 'id_karyawan', 'id_karyawan');
    }

    public function gaji()
    {
        return $this->hasMany(Gaji::class, 'id_karyawan', 'id_karyawan');
    }
}

