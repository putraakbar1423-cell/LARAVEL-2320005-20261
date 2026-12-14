# 🚀 Deploy Backend ke EthioDeploy

## ⚠️ MASALAH SAAT INI

**Gejala:**
- Simpan kategori, satuan, dan produk **tidak terjadi apa-apa** (no feedback)
- Frontend sudah benar (token dikirim, console.log ada)
- API returning `401 Unauthorized` atau error table not found

**Root Cause:**
Backend di EthioDeploy belum di-migrate. Tabel `kategoris`, `satuans`, `produks`, `stok_produks`, `pelanggans`, `suppliers` **belum ada di database production**.

---

## 📋 LANGKAH DEPLOY

### **1. Login ke EthioDeploy Console**

Buka: https://panel.ethiodeploy.app (atau URL panel kamu)

Pilih aplikasi: **laravel-2320005-20261**

Klik **Terminal / SSH Console**

---

### **2. Masuk ke Direktori Project**

```bash
cd /home/username/putraappapi
# Atau sesuaikan dengan path aplikasi kamu
```

---

### **3. Pull Kode Terbaru dari GitHub**

```bash
git pull origin main
```

Jika ada conflict atau error:
```bash
git reset --hard origin/main
```

---

### **4. Install Dependencies**

```bash
composer install --no-dev --optimize-autoloader
```

---

### **5. Run Migrations (PALING PENTING!)**

```bash
php artisan migrate --force
```

**Output yang diharapkan:**
```
Migration table created successfully.
Migrating: 2024_xxx_create_kategoris_table
Migrated:  2024_xxx_create_kategoris_table (xx.xxms)
Migrating: 2024_xxx_create_satuans_table
Migrated:  2024_xxx_create_satuans_table (xx.xxms)
Migrating: 2024_xxx_create_produks_table
Migrated:  2024_xxx_create_produks_table (xx.xxms)
Migrating: 2024_xxx_create_stok_produks_table
Migrated:  2024_xxx_create_stok_produks_table (xx.xxms)
Migrating: 2024_xxx_create_pelanggans_table
Migrated:  2024_xxx_create_pelanggans_table (xx.xxms)
Migrating: 2024_xxx_create_suppliers_table
Migrated:  2024_xxx_create_suppliers_table (xx.xxms)
```

---

### **6. Seed Data Kategori & Satuan (Optional)**

```bash
php artisan db:seed --class=KategoriSatuanSeeder
```

Ini akan menambahkan 5 kategori (Makanan, Minuman, dll) dan 5 satuan (Pcs, Kg, dll).

---

### **7. Clear Cache & Optimize**

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

### **8. Set Permissions (Jika Error Storage)**

```bash
chmod -R 775 storage bootstrap/cache
```

---

### **9. Create Storage Link (Untuk Upload Gambar)**

```bash
php artisan storage:link
```

**Output:**
```
The [public/storage] link has been connected to [storage/app/public].
```

---

## ✅ VERIFIKASI

### **A. Cek Database via Artisan Tinker**

```bash
php artisan tinker
```

Lalu jalankan:
```php
\DB::table('kategoris')->count();
\DB::table('satuans')->count();
\DB::table('produks')->count();
exit
```

Jika return angka (bukan error), berarti **migration sukses**! ✅

---

### **B. Test API Manual**

```bash
curl -X GET "https://laravel-2320005-20261.ethiodeploy.app/api/health"
```

**Expected response:**
```json
{
  "status": "ok",
  "database": "connected",
  "timestamp": "2024-xx-xx..."
}
```

---

## 🔧 TROUBLESHOOTING

### **Error: "SQLSTATE[42S02]: Base table or view not found"**

**Solusi:**
```bash
php artisan migrate:fresh --force --seed
```

⚠️ **WARNING:** Ini akan **hapus semua data** dan rebuild database dari awal!

---

### **Error: "Class 'KategoriSatuanSeeder' not found"**

**Solusi:**
```bash
composer dump-autoload
php artisan db:seed --class=KategoriSatuanSeeder
```

---

### **Error: "Permission denied" di storage/**

**Solusi:**
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

---

### **Error: "storage link already exists"**

**Solusi:**
```bash
rm public/storage
php artisan storage:link
```

---

## 📱 TEST DI FRONTEND

Setelah deploy backend sukses, test di mobile app:

1. ✅ Login ke app
2. ✅ Buka menu **Produk**
3. ✅ Klik **+ Tambah Produk**
4. ✅ Klik **+ Tambah Kategori**
5. ✅ Isi "Makanan" → Klik **Simpan**
6. ✅ Harus muncul **Alert "Sukses"** ✅

---

## 🎯 CHECKLIST

- [ ] Git pull terbaru
- [ ] Composer install
- [ ] **php artisan migrate --force** ← PALING PENTING!
- [ ] php artisan db:seed (optional)
- [ ] php artisan optimize:clear
- [ ] php artisan storage:link
- [ ] Test API /health endpoint
- [ ] Test frontend: simpan kategori
- [ ] Test frontend: simpan produk

---

## 📞 BANTUAN

Jika masih error setelah semua langkah:

1. Screenshot error message dari console
2. Jalankan: `php artisan migrate:status` (lihat status migration)
3. Cek log: `tail -n 50 storage/logs/laravel.log`

---

**Last Updated:** November 28, 2026
**NOBP:** 2320005
