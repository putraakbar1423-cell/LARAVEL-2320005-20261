<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Satuan;
use App\Models\Produk;
use App\Models\StokProduk;
use App\Services\GambarProdukService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProdukController extends Controller
{
    private GambarProdukService $gambarService;

    public function __construct(GambarProdukService $gambarService)
    {
        $this->gambarService = $gambarService;
    }

    /**
     * GET /api/produk/referensi
     * Get all categories and units for dropdowns
     */
    public function referensi()
    {
        try {
            $kategori = Kategori::orderBy('nama_kategori')->get();
            $satuan = Satuan::orderBy('nama_satuan')->get();

            return response()->json([
                'success' => true,
                'kategori' => $kategori,
                'satuan' => $satuan,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data referensi',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST /api/produk/kategori
     * Quick-add new category
     */
    public function storeKategori(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $kategori = Kategori::create([
                'nama_kategori' => $request->nama_kategori,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil ditambahkan',
                'kategori' => $kategori,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan kategori',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST /api/produk/satuan
     * Quick-add new unit
     */
    public function storeSatuan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_satuan' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $satuan = Satuan::create([
                'nama_satuan' => $request->nama_satuan,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Satuan berhasil ditambahkan',
                'satuan' => $satuan,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan satuan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/produk
     * Get all products with relations (search, filter, pagination)
     */
    public function index(Request $request)
    {
        try {
            $query = Produk::with(['kategori', 'satuan', 'stok']);

            // Search by product name
            if ($request->has('search') && $request->search) {
                $query->where('nama_produk', 'like', '%' . $request->search . '%');
            }

            // Filter by category
            if ($request->has('kategori_id') && $request->kategori_id) {
                $query->where('kategori_id', $request->kategori_id);
            }

            // Sort by name or price
            $sortBy = $request->input('sort_by', 'nama_produk');
            $sortOrder = $request->input('sort_order', 'asc');
            $query->orderBy($sortBy, $sortOrder);

            // Pagination
            $perPage = $request->input('per_page', 10);
            $produk = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $produk->items(),
                'pagination' => [
                    'current_page' => $produk->currentPage(),
                    'last_page' => $produk->lastPage(),
                    'per_page' => $produk->perPage(),
                    'total' => $produk->total(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data produk',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST /api/produk
     * Create new product with stock (uses transaction)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_produk' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategori,id',
            'satuan_id' => 'required|exists:satuan,id',
            'jumlah_stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // nullable, not required
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();
        try {
            $data = $request->only(['nama_produk', 'deskripsi', 'harga', 'kategori_id', 'satuan_id']);

            // Handle image upload
            if ($request->hasFile('gambar')) {
                $data['gambar'] = $this->gambarService->simpanGambar($request->file('gambar'));
            }

            // Create product
            $produk = Produk::create($data);

            // Create stock (1:1 relation)
            StokProduk::create([
                'produk_id' => $produk->id,
                'jumlah_stok' => $request->jumlah_stok,
            ]);

            // Load relations
            $produk->load(['kategori', 'satuan', 'stok']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan',
                'produk' => $produk,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Delete uploaded image if transaction fails
            if (isset($data['gambar'])) {
                $this->gambarService->hapusGambar($data['gambar']);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan produk',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/produk/{id}
     * Get single product with relations
     */
    public function show($id)
    {
        try {
            $produk = Produk::with(['kategori', 'satuan', 'stok'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'produk' => $produk,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * PUT /api/produk/{id}
     * Update product (stock is editable, but requires explicit update)
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_produk' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'kategori_id' => 'required|exists:kategori,id',
            'satuan_id' => 'required|exists:satuan,id',
            'jumlah_stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();
        try {
            $produk = Produk::findOrFail($id);
            $oldGambar = $produk->gambar;

            $data = $request->only(['nama_produk', 'deskripsi', 'harga', 'kategori_id', 'satuan_id']);

            // Handle image upload
            if ($request->hasFile('gambar')) {
                $data['gambar'] = $this->gambarService->simpanGambar($request->file('gambar'));
                
                // Delete old image
                if ($oldGambar) {
                    $this->gambarService->hapusGambar($oldGambar);
                }
            }

            // Update product
            $produk->update($data);

            // Update stock
            $stok = StokProduk::where('produk_id', $produk->id)->first();
            if ($stok) {
                $stok->update(['jumlah_stok' => $request->jumlah_stok]);
            } else {
                // Create stock if doesn't exist (edge case)
                StokProduk::create([
                    'produk_id' => $produk->id,
                    'jumlah_stok' => $request->jumlah_stok,
                ]);
            }

            // Reload relations
            $produk->load(['kategori', 'satuan', 'stok']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil diupdate',
                'produk' => $produk,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            // Delete new image if upload happened but transaction failed
            if (isset($data['gambar']) && $data['gambar'] !== $oldGambar) {
                $this->gambarService->hapusGambar($data['gambar']);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate produk',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * DELETE /api/produk/{id}
     * Delete product (stock will be deleted automatically via cascade)
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $produk = Produk::findOrFail($id);
            $gambar = $produk->gambar;

            // Delete product (stock will be cascade deleted)
            $produk->delete();

            // Delete image
            if ($gambar) {
                $this->gambarService->hapusGambar($gambar);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus produk',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
