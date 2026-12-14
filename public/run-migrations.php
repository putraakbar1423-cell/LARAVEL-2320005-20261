<?php
/**
 * Web-based Migration Runner for EthioDeploy
 * 
 * CARA PAKAI:
 * 1. Upload file ini ke: public/run-migrations.php
 * 2. Akses via browser: https://laravel-2320005-20261.ethiodeploy.app/run-migrations.php?key=2320005
 * 3. Klik tombol "Run Migrations"
 * 4. HAPUS FILE INI setelah selesai! (klik tombol "Delete This File")
 * 
 * SECURITY: Gunakan query parameter ?key=2320005 untuk proteksi
 */

// Security key (ganti dengan NOBP kamu)
define('SECRET_KEY', '2320005');

// Cek security key
if (!isset($_GET['key']) || $_GET['key'] !== SECRET_KEY) {
    die('❌ Access Denied! Use: ?key=2320005');
}

// Load Laravel
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migration Runner - NOBP 2320005</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container { 
            max-width: 800px; 
            margin: 0 auto; 
            background: white; 
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 { font-size: 28px; margin-bottom: 10px; }
        .header p { opacity: 0.9; font-size: 14px; }
        .content { padding: 30px; }
        .btn {
            display: inline-block;
            padding: 14px 28px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            margin: 5px;
        }
        .btn-primary { background: #10b981; color: white; }
        .btn-primary:hover { background: #059669; transform: translateY(-2px); }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; transform: translateY(-2px); }
        .btn-secondary { background: #6b7280; color: white; }
        .btn-secondary:hover { background: #4b5563; }
        .output {
            background: #1f2937;
            color: #10b981;
            padding: 20px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            line-height: 1.6;
            margin: 20px 0;
            white-space: pre-wrap;
            max-height: 500px;
            overflow-y: auto;
        }
        .output.error { color: #ef4444; }
        .warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .success {
            background: #d1fae5;
            border-left: 4px solid #10b981;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info {
            background: #dbeafe;
            border-left: 4px solid #3b82f6;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .btn-group { margin: 20px 0; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        table th {
            background: #f3f4f6;
            font-weight: 600;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-pending { background: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 Migration Runner</h1>
            <p>Laravel 11 - NOBP 2320005 - Modul 13</p>
        </div>
        
        <div class="content">
            <?php
            $action = $_GET['action'] ?? 'menu';
            
            if ($action === 'menu') {
                ?>
                <div class="warning">
                    <strong>⚠️ PENTING!</strong><br>
                    File ini bisa jalankan migration di production. Pastikan sudah backup database sebelum lanjut!
                </div>
                
                <div class="btn-group">
                    <a href="?key=<?php echo SECRET_KEY; ?>&action=status" class="btn btn-secondary">
                        📊 Check Migration Status
                    </a>
                    <a href="?key=<?php echo SECRET_KEY; ?>&action=migrate" class="btn btn-primary">
                        ▶️ Run Migrations
                    </a>
                    <a href="?key=<?php echo SECRET_KEY; ?>&action=seed" class="btn btn-primary">
                        🌱 Seed Kategori & Satuan
                    </a>
                </div>
                
                <div class="btn-group">
                    <a href="?key=<?php echo SECRET_KEY; ?>&action=check_tables" class="btn btn-secondary">
                        🗄️ Check Database Tables
                    </a>
                    <a href="?key=<?php echo SECRET_KEY; ?>&action=clear_cache" class="btn btn-secondary">
                        🧹 Clear Cache
                    </a>
                    <a href="?key=<?php echo SECRET_KEY; ?>&action=delete_self" class="btn btn-danger" onclick="return confirm('Yakin hapus file ini?')">
                        🗑️ Delete This File
                    </a>
                </div>
                <?php
            }
            
            elseif ($action === 'status') {
                echo '<h2>📊 Migration Status</h2>';
                echo '<div class="output">';
                ob_start();
                $kernel->call('migrate:status');
                echo ob_get_clean();
                echo '</div>';
                echo '<a href="?key='.SECRET_KEY.'" class="btn btn-secondary">← Back</a>';
            }
            
            elseif ($action === 'migrate') {
                echo '<h2>▶️ Running Migrations...</h2>';
                echo '<div class="output">';
                ob_start();
                $exitCode = $kernel->call('migrate', ['--force' => true]);
                $output = ob_get_clean();
                echo $output;
                echo "\n\n✅ Migration completed with exit code: {$exitCode}";
                echo '</div>';
                
                if ($exitCode === 0) {
                    echo '<div class="success"><strong>✅ SUCCESS!</strong> Migrations berhasil dijalankan.</div>';
                } else {
                    echo '<div class="warning"><strong>⚠️ WARNING!</strong> Ada error saat migration. Cek output di atas.</div>';
                }
                
                echo '<div class="btn-group">';
                echo '<a href="?key='.SECRET_KEY.'&action=check_tables" class="btn btn-primary">Check Tables</a>';
                echo '<a href="?key='.SECRET_KEY.'" class="btn btn-secondary">← Back</a>';
                echo '</div>';
            }
            
            elseif ($action === 'seed') {
                echo '<h2>🌱 Seeding Data...</h2>';
                echo '<div class="output">';
                ob_start();
                $exitCode = $kernel->call('db:seed', ['--class' => 'KategoriSatuanSeeder']);
                $output = ob_get_clean();
                echo $output ?: "Seeder executed successfully!";
                echo "\n\n✅ Seeding completed with exit code: {$exitCode}";
                echo '</div>';
                
                if ($exitCode === 0) {
                    echo '<div class="success"><strong>✅ SUCCESS!</strong> Data kategori & satuan berhasil di-seed.</div>';
                }
                
                echo '<a href="?key='.SECRET_KEY.'" class="btn btn-secondary">← Back</a>';
            }
            
            elseif ($action === 'check_tables') {
                echo '<h2>🗄️ Database Tables</h2>';
                
                try {
                    $pdo = DB::connection()->getPdo();
                    $stmt = $pdo->query("SHOW TABLES");
                    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                    
                    echo '<table>';
                    echo '<thead><tr><th>#</th><th>Table Name</th><th>Status</th></tr></thead>';
                    echo '<tbody>';
                    
                    $modul13Tables = ['kategori', 'satuan', 'produk', 'stok_produk', 'pelanggan', 'supplier'];
                    $i = 1;
                    foreach ($tables as $table) {
                        $isModul13 = in_array($table, $modul13Tables);
                        $badge = $isModul13 ? '<span class="badge badge-success">Modul 13</span>' : '';
                        echo "<tr><td>{$i}</td><td><strong>{$table}</strong></td><td>{$badge}</td></tr>";
                        $i++;
                    }
                    echo '</tbody></table>';
                    
                    echo '<div class="info">';
                    echo '<strong>📊 Summary:</strong><br>';
                    echo 'Total tables: ' . count($tables) . '<br>';
                    echo 'Modul 13 tables: ' . count(array_intersect($tables, $modul13Tables)) . ' / 6';
                    echo '</div>';
                    
                } catch (Exception $e) {
                    echo '<div class="output error">Error: ' . $e->getMessage() . '</div>';
                }
                
                echo '<a href="?key='.SECRET_KEY.'" class="btn btn-secondary">← Back</a>';
            }
            
            elseif ($action === 'clear_cache') {
                echo '<h2>🧹 Clearing Cache...</h2>';
                echo '<div class="output">';
                ob_start();
                $kernel->call('optimize:clear');
                echo ob_get_clean();
                echo '</div>';
                echo '<div class="success"><strong>✅ SUCCESS!</strong> Cache berhasil dibersihkan.</div>';
                echo '<a href="?key='.SECRET_KEY.'" class="btn btn-secondary">← Back</a>';
            }
            
            elseif ($action === 'delete_self') {
                if (unlink(__FILE__)) {
                    echo '<div class="success">';
                    echo '<h2>✅ File Deleted!</h2>';
                    echo '<p>File run-migrations.php berhasil dihapus dari server.</p>';
                    echo '<p>Halaman ini tidak akan bisa diakses lagi.</p>';
                    echo '</div>';
                } else {
                    echo '<div class="warning">';
                    echo '<h2>⚠️ Failed to Delete</h2>';
                    echo '<p>Tidak bisa hapus file otomatis. Silakan hapus manual via FTP/File Manager.</p>';
                    echo '<a href="?key='.SECRET_KEY.'" class="btn btn-secondary">← Back</a>';
                    echo '</div>';
                }
            }
            ?>
            
            <div class="info" style="margin-top: 40px;">
                <strong>ℹ️ Info:</strong><br>
                Laravel Version: <?php echo app()->version(); ?><br>
                PHP Version: <?php echo PHP_VERSION; ?><br>
                Environment: <?php echo app()->environment(); ?><br>
                Database: <?php echo config('database.default'); ?>
            </div>
        </div>
    </div>
</body>
</html>
