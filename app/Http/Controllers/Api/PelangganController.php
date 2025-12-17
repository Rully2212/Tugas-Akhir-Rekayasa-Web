<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Validator;

class PelangganController extends Controller
{
    // CREATE: Endpoint POST /api/pelanggan/create
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pelanggan' => 'required|string|max:255',
            'email' => 'required|email|unique:pelanggans,email',
            'alamat' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $pelanggan = Pelanggan::create($request->all());

        return response()->json([
            'message' => 'Pelanggan berhasil ditambahkan',
            'data' => $pelanggan
        ], 201);
    }

    // READ: Endpoint GET /api/pelanggan/read
    public function index()
    {
        $pelanggans = Pelanggan::all();
        return response()->json([
            'message' => 'Data pelanggan berhasil diambil',
            'data' => $pelanggans
        ], 200);
    }

    // UPDATE: Endpoint PUT /api/pelanggan/update
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:pelanggans,id',
            'nama_pelanggan' => 'required|string|max:255',
            // Email unik, abaikan ID yang sedang diupdate
            'email' => 'required|email|unique:pelanggans,email,' . $request->id,
            'alamat' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $pelanggan = Pelanggan::find($request->id);
        $pelanggan->update($request->except('id'));

        return response()->json([
            'message' => 'Pelanggan berhasil diperbarui',
            'data' => $pelanggan
        ], 200);
    }

    // DELETE: Endpoint DELETE /api/pelanggan/delete
    public function destroy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:pelanggans,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $pelanggan = Pelanggan::find($request->id);
        $pelanggan->delete();

        return response()->json([
            'message' => 'Pelanggan berhasil dihapus'
        ], 200);
    }
}