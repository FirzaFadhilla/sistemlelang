<?php

namespace App\Helpers;

class ImageHelper
{
    public static function uploadAndResize($file, $directory, $fileName, $width = null, $height = null)
    {
        $destinationPath = public_path($directory);
        $extension = strtolower($file->getClientOriginalExtension());
        $image = null;

        // Tentukan metode pembuatan gambar berdasarkan ekstensi file
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                $image = imagecreatefromjpeg($file->getRealPath());
                break;
            case 'png':
                $image = imagecreatefrompng($file->getRealPath());
                break;
            case 'gif':
                $image = imagecreatefromgif($file->getRealPath());
                break;
            default:
                throw new \Exception('Unsupported image type');
        }

        // Resize gambar jika lebar diset
        if ($width) {
            $oldWidth = imagesx($image);
            $oldHeight = imagesy($image);
            $aspectRatio = $oldWidth / $oldHeight;
            
            if (!$height) {
                $height = $width / $aspectRatio; // Hitung tinggi dengan mempertahankan aspek rasio
            }
            
            $newImage = imagecreatetruecolor($width, $height);
            
            // Handle transparansi untuk PNG dan GIF saat di-resize
            if ($extension == 'png' || $extension == 'gif') {
                imagecolortransparent($newImage, imagecolorallocatealpha($newImage, 0, 0, 0, 127));
                imagealphablending($newImage, false);
                imagesavealpha($newImage, true);
            }

            imagecopyresampled($newImage, $image, 0, 0, 0, 0, $width, $height, $oldWidth, $oldHeight);
            imagedestroy($image);
            $image = $newImage;
        }

        // 🌟 PERBAIKAN 1: Pastikan folder tujuan ada. Jika belum ada, buat otomatis beserta sub-foldernya
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        // 🌟 PERBAIKAN 2: Rapikan path agar tidak ada double slash (//)
        $fullPath = rtrim($destinationPath, '/') . '/' . $fileName;

        // Simpan gambar dengan kualitas asli
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                imagejpeg($image, $fullPath);
                break;
            case 'png':
                imagepng($image, $fullPath);
                break;
            case 'gif':
                imagegif($image, $fullPath);
                break;
        }

        imagedestroy($image);
        
        return $fileName;
    }
}