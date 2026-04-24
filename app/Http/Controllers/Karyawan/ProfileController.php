<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Get profile
     */
    public function index()
    {
        $user = auth('api')->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id_karyawan' => $user->id_karyawan,
                'nama' => $user->nama,
                'jabatan' => $user->jabatan,
                'gaji_pokok' => $user->gaji_pokok,
                'username' => $user->username,
            ]
        ]);
    }
}

