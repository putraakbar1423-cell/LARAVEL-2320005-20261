<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SupplierController extends Controller
{
    /**
     * GET /api/supplier
     */
    public function index(Request $request)
    {
        try {
            $query = Supplier::query();

            // Search by name
            if ($request->has('search') && $request->search) {
                $query->where('nama_supplier', 'like', '%' . $request->search . '%');
            }

            // Sort
            $sortBy = $request->input('sort_by', 'nama_supplier');
            $sortOrder = $request->input('sort_order', 'asc');
            $query->orderBy($sortBy, $sortOrder);

            // Pagination
            $perPage = $request->input('per_page', 10);
            $supplier = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $supplier->items(),
                'pagination' => [
                    'current_page' => $supplier->currentPage(),
                    'last_page' => $supplier->lastPage(),
                    'per_page' => $supplier->perPage(),
                    'total' => $supplier->total(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data supplier',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST /api/supplier
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_supplier' => 'required|string|max:100',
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
            $supplier = Supplier::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Supplier berhasil ditambahkan',
                'supplier' => $supplier,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan supplier',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/supplier/{id}
     */
    public function show($id)
    {
        try {
            $supplier = Supplier::findOrFail($id);

            return response()->json([
                'success' => true,
                'supplier' => $supplier,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Supplier tidak ditemukan',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * PUT /api/supplier/{id}
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_supplier' => 'required|string|max:100',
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
            $supplier = Supplier::findOrFail($id);
            $supplier->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Supplier berhasil diupdate',
                'supplier' => $supplier,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate supplier',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * DELETE /api/supplier/{id}
     */
    public function destroy($id)
    {
        try {
            $supplier = Supplier::findOrFail($id);
            $supplier->delete();

            return response()->json([
                'success' => true,
                'message' => 'Supplier berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus supplier',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
