<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// Health Check Endpoint
Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        return response()->json([
            'status' => 'ok',
            'database' => 'connected',
            'timestamp' => now()->toISOString(),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'database' => 'disconnected',
            'message' => $e->getMessage(),
        ], 500);
    }
});

// Debug Endpoint (HAPUS SETELAH TESTING!)
Route::get('/debug', function () {
    return response()->json([
        'php_version' => PHP_VERSION,
        'laravel_version' => app()->version(),
        'env' => app()->environment(),
        'db_connection' => config('database.default'),
        'db_host' => config('database.connections.mysql.host'),
        'db_database' => config('database.connections.mysql.database'),
        'storage_writable' => is_writable(storage_path()),
        'cache_writable' => is_writable(storage_path('framework/cache')),
        'storage_link_exists' => is_link(public_path('storage')),
        'storage_link_target' => is_link(public_path('storage')) ? readlink(public_path('storage')) : null,
        'public_storage_exists' => file_exists(public_path('storage')),
        'storage_app_public_exists' => file_exists(storage_path('app/public')),
    ]);
});

// Test foto endpoint
Route::get('/test-photo/{userId}', function ($userId) {
    $user = \App\Models\User::find($userId);
    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }
    
    $photoPath = $user->foto;
    $fullPath = storage_path('app/public/' . $photoPath);
    
    return response()->json([
        'user_id' => $user->id,
        'user_name' => $user->name,
        'foto_field' => $photoPath,
        'foto_url_generated' => $photoPath ? url('/storage/' . $photoPath) : null,
        'file_exists' => $photoPath ? file_exists($fullPath) : false,
        'full_path' => $fullPath,
        'storage_path' => storage_path('app/public'),
    ]);
});

// Debug upload endpoint
Route::post('/debug-upload', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'all_data' => $request->all(),
        'has_file' => $request->hasFile('foto'),
        'file_info' => $request->hasFile('foto') ? [
            'original_name' => $request->file('foto')->getClientOriginalName(),
            'mime_type' => $request->file('foto')->getMimeType(),
            'size' => $request->file('foto')->getSize(),
            'extension' => $request->file('foto')->getClientOriginalExtension(),
            'is_valid' => $request->file('foto')->isValid(),
        ] : null,
        'headers' => $request->headers->all(),
        'content_type' => $request->header('Content-Type'),
    ]);
});

// Test migrations status (PUBLIC - for debugging only!)
Route::get('/test-migrations', function () {
    try {
        $results = [
            'database_connected' => true,
            'tables' => [],
            'modul13_status' => [],
        ];
        
        // Get all tables
        $tables = DB::select('SHOW TABLES');
        $dbName = DB::getDatabaseName();
        $tableKey = "Tables_in_{$dbName}";
        
        foreach ($tables as $table) {
            $tableName = $table->$tableKey;
            $results['tables'][] = $tableName;
        }
        
        // Check Modul 13 tables
        $modul13Tables = ['kategori', 'satuan', 'produk', 'stok_produk', 'pelanggan', 'supplier'];
        foreach ($modul13Tables as $tableName) {
            $exists = in_array($tableName, $results['tables']);
            $count = 0;
            
            if ($exists) {
                try {
                    $count = DB::table($tableName)->count();
                } catch (\Exception $e) {
                    $count = 'error';
                }
            }
            
            $results['modul13_status'][$tableName] = [
                'exists' => $exists,
                'count' => $count,
            ];
        }
        
        $results['summary'] = [
            'total_tables' => count($results['tables']),
            'modul13_complete' => count(array_filter($modul13Tables, fn($t) => in_array($t, $results['tables']))) . '/' . count($modul13Tables),
        ];
        
        return response()->json($results);
        
    } catch (\Exception $e) {
        return response()->json([
            'database_connected' => false,
            'error' => $e->getMessage(),
        ], 500);
    }
});

// Endpoint Publik (Belum punya token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Endpoint Terproteksi (Wajib membawa Header Authorization: Bearer <token>)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [ProfileController::class, 'updateProfile']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Produk Routes (Modul 13)
    Route::get('/produk/referensi', [ProdukController::class, 'referensi']);
    Route::post('/produk/kategori', [ProdukController::class, 'storeKategori']);
    Route::post('/produk/satuan', [ProdukController::class, 'storeSatuan']);
    Route::get('/produk', [ProdukController::class, 'index']);
    Route::post('/produk', [ProdukController::class, 'store']);
    Route::get('/produk/{id}', [ProdukController::class, 'show']);
    Route::put('/produk/{id}', [ProdukController::class, 'update']);
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy']);
    
    // Pelanggan Routes (Modul 13)
    Route::get('/pelanggan', [PelangganController::class, 'index']);
    Route::post('/pelanggan', [PelangganController::class, 'store']);
    Route::get('/pelanggan/{id}', [PelangganController::class, 'show']);
    Route::put('/pelanggan/{id}', [PelangganController::class, 'update']);
    Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy']);
    
    // Supplier Routes (Modul 13)
    Route::get('/supplier', [SupplierController::class, 'index']);
    Route::post('/supplier', [SupplierController::class, 'store']);
    Route::get('/supplier/{id}', [SupplierController::class, 'show']);
    Route::put('/supplier/{id}', [SupplierController::class, 'update']);
    Route::delete('/supplier/{id}', [SupplierController::class, 'destroy']);
});
