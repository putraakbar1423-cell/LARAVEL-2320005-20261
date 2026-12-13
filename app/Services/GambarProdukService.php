<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class GambarProdukService
{
    private ImageManager $imageManager;
    private const MAX_SIZE = 600;
    private const STORAGE_PATH = 'public/produk';

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * Simpan gambar produk dalam format WebP (max 600x600px)
     * 
     * @param UploadedFile $file
     * @return string Nama file yang disimpan
     */
    public function simpanGambar(UploadedFile $file): string
    {
        // Generate unique filename
        $filename = uniqid('produk_') . '.webp';
        
        // Load and resize image
        $image = $this->imageManager->read($file->getRealPath());
        
        // Resize proportionally if larger than MAX_SIZE
        $width = $image->width();
        $height = $image->height();
        
        if ($width > self::MAX_SIZE || $height > self::MAX_SIZE) {
            if ($width > $height) {
                $image->scale(width: self::MAX_SIZE);
            } else {
                $image->scale(height: self::MAX_SIZE);
            }
        }
        
        // Convert to WebP and save
        $webpData = $image->toWebp(quality: 85)->toString();
        Storage::put(self::STORAGE_PATH . '/' . $filename, $webpData);
        
        return $filename;
    }

    /**
     * Hapus gambar produk
     * 
     * @param string|null $filename
     * @return bool
     */
    public function hapusGambar(?string $filename): bool
    {
        if (!$filename) {
            return false;
        }
        
        $path = self::STORAGE_PATH . '/' . $filename;
        
        if (Storage::exists($path)) {
            return Storage::delete($path);
        }
        
        return false;
    }
}
