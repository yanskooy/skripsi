<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KaryawanController extends Controller
{
    /**
     * Get all karyawan
     */
    public function index()
    {
        // Hanya ambil karyawan dengan role 'karyawan' (bukan admin)
        // Pastikan tidak ada duplikat berdasarkan username
        $karyawan = Karyawan::where('role', 'karyawan')
            ->orderBy('nama', 'asc')
            ->get()
            ->unique('username'); // Hapus duplikat berdasarkan username

        return response()->json([
            'success' => true,
            'data' => $karyawan->map(function ($item) {
                return [
                    'id_karyawan' => $item->id_karyawan,
                    'nama' => $item->nama,
                    'jabatan' => $item->jabatan,
                    'gaji_pokok' => $item->gaji_pokok,
                    'username' => $item->username,
                ];
            })->values() // Reset array keys setelah unique
        ]);
    }

    /**
     * Create karyawan
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'jabatan' => 'required|string|max:50',
            'gaji_pokok' => 'required|numeric|min:0',
            'username' => 'required|string|max:50|unique:karyawan,username',
            'password' => 'required|string|min:6',
            'lokasi_kantor_lat' => 'required|numeric',
            'lokasi_kantor_long' => 'required|numeric',
        ]);

        $karyawan = Karyawan::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Karyawan berhasil ditambahkan',
            'data' => [
                'id_karyawan' => $karyawan->id_karyawan,
                'nama' => $karyawan->nama,
                'jabatan' => $karyawan->jabatan,
                'gaji_pokok' => $karyawan->gaji_pokok,
                'username' => $karyawan->username,
            ]
        ], 201);
    }

    /**
     * Update karyawan
     */
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $request->validate([
            'nama' => 'sometimes|string|max:100',
            'jabatan' => 'sometimes|string|max:50',
            'gaji_pokok' => 'sometimes|numeric|min:0',
            'password' => 'sometimes|string|min:6',
        ]);

        $karyawan->update($request->only(['nama', 'jabatan', 'gaji_pokok']));

        if ($request->has('password')) {
            $karyawan->password = $request->password;
            $karyawan->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Data karyawan berhasil diupdate',
            'data' => [
                'id_karyawan' => $karyawan->id_karyawan,
                'nama' => $karyawan->nama,
                'jabatan' => $karyawan->jabatan,
                'gaji_pokok' => $karyawan->gaji_pokok,
            ]
        ]);
    }

    /**
     * Delete karyawan
     */
    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Karyawan berhasil dihapus'
        ]);
    }
}

