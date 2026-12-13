<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PelangganController extends Controller
{
    /**
     * GET /api/pelanggan
     */
    public function index(Request $request)
    {
        try {
            $query = Pelanggan::query();

            // Search by name
            if ($request->has('search') && $request->search) {
                $query->where('nama_pelanggan', 'like', '%' . $request->search . '%');
            }

            // Sort
            $sortBy = $request->input('sort_by', 'nama_pelanggan');
            $sortOrder = $request->input('sort_order', 'asc');
            $query->orderBy($sortBy, $sortOrder);

            // Pagination
            $perPage = $request->input('per_page', 10);
            $pelanggan = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $pelanggan->items(),
                'pagination' => [
                    'current_page' => $pelanggan->currentPage(),
                    'last_page' => $pelanggan->lastPage(),
                    'per_page' => $pelanggan->perPage(),
                    'total' => $pelanggan->total(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pelanggan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST /api/pelanggan
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pelanggan' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $pelanggan = Pelanggan::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Pelanggan berhasil ditambahkan',
                'pelanggan' => $pelanggan,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan pelanggan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/pelanggan/{id}
     */
    public function show($id)
    {
        try {
            $pelanggan = Pelanggan::findOrFail($id);

            return response()->json([
                'success' => true,
                'pelanggan' => $pelanggan,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan tidak ditemukan',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * PUT /api/pelanggan/{id}
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_pelanggan' => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $pelanggan = Pelanggan::findOrFail($id);
            $pelanggan->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Pelanggan berhasil diupdate',
                'pelanggan' => $pelanggan,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate pelanggan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * DELETE /api/pelanggan/{id}
     */
    public function destroy($id)
    {
        try {
            $pelanggan = Pelanggan::findOrFail($id);
            $pelanggan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Pelanggan berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pelanggan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
