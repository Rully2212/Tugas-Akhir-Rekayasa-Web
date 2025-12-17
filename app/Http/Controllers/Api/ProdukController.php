<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\Validator;

class ProdukController extends Controller
{
    // CREATE: Endpoint POST /api/produk/create
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $produk = Produk::create($request->all());

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data' => $produk
        ], 201);
    }

    // READ: Endpoint GET /api/produk/read
    public function index()
    {
        $produks = Produk::all();
        return response()->json([
            'message' => 'Data produk berhasil diambil',
            'data' => $produks
        ], 200);
    }

    // UPDATE: Endpoint PUT /api/produk/update
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:produks,id', // Memastikan ID ada
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $produk = Produk::find($request->id);
        $produk->update($request->except('id')); // Update data kecuali ID

        return response()->json([
            'message' => 'Produk berhasil diperbarui',
            'data' => $produk
        ], 200);
    }

    // DELETE: Endpoint DELETE /api/produk/delete
    public function destroy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:produks,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $produk = Produk::find($request->id);
        $produk->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus'
        ], 200);
    }
}