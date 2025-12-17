<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;
use Illuminate\Support\Facades\Validator;

class KategoriController extends Controller
{
    // CREATE: Endpoint POST /api/kategori/create
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $kategori = Kategori::create($request->all());

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan',
            'data' => $kategori,
        ], 201);
    }

    // READ: Endpoint GET /api/kategori/read
    public function index()
    {
        $kategoris = Kategori::all();
        return response()->json([
            'message' => 'Data kategori berhasil diambil',
            'data' => $kategoris
        ], 200);
    }

    // UPDATE: Endpoint PUT /api/kategori/update
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:kategoris,id',
            // Nama kategori harus unik, tapi abaikan ID yang sedang diupdate
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $request->id,
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $kategori = Kategori::find($request->id);
        $kategori->update($request->except('id'));

        return response()->json([
            'message' => 'Kategori berhasil diperbarui',
            'data' => $kategori
        ], 200);
    }

    // DELETE: Endpoint DELETE /api/kategori/delete
    public function destroy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:kategoris,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $kategori = Kategori::find($request->id);
        $kategori->delete();

        return response()->json([
            'message' => 'Kategori berhasil dihapus'
        ], 200);
    }
}