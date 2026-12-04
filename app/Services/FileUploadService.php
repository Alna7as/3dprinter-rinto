<?php

namespace App\Services;

class FileUploadService
{
    private static array $allowed3dExts = [
        'stl', 'obj', '3mf', 'step', 'stp', 'ply', 
        'gltf', 'glb', 'gcode', 'iges', 'igs', 'fbx', 
        'dae', 'amf', 'wrl'
    ];
    private static array $allowedImageExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    public static function getAllowed3dExtensions(): array
    {
        return self::$allowed3dExts;
    }

    public static function upload3dModel(array $file, string $destinationDir = 'storage/models'): array
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'حدث خطأ أثناء رفع الملف (رمز الخطأ: ' . $file['error'] . ')'];
        }

        $maxBytes = (int)($_ENV['UPLOAD_MAX_FILESIZE_MB'] ?? 50) * 1024 * 1024;
        if ($file['size'] > $maxBytes) {
            return ['success' => false, 'message' => 'حجم الملف يتجاوز الحد الأقصى المسموح به (' . ($_ENV['UPLOAD_MAX_FILESIZE_MB'] ?? 50) . ' ميجابايت).'];
        }

        $originalName = basename($file['name']);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($ext, self::$allowed3dExts, true)) {
            return ['success' => false, 'message' => 'نوع الملف غير مدعوم. الصيغ المدعومة هي: ' . implode(', ', self::$allowed3dExts)];
        }

        // Clean name without extension
        $cleanBase = preg_replace('/[^a-zA-Z0-9_\-+]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
        if (empty($cleanBase)) $cleanBase = 'model';
        $cleanBase = substr($cleanBase, 0, 40);

        // Structured storage subfolder: storage/models/YYYY/MM/
        $subFolder = date('Y') . '/' . date('m');
        $relativeDir = trim($destinationDir, '/') . '/' . $subFolder;

        // Unique filename: model_uuid_timestamp.ext
        $uniqueFilename = $cleanBase . '_' . bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
        
        $basePath = dirname(__DIR__, 2);
        $targetDir = $basePath . '/' . $relativeDir;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $targetPath = $targetDir . '/' . $uniqueFilename;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return ['success' => false, 'message' => 'تعذر حفظ الملف على الخادم.'];
        }

        return [
            'success' => true,
            'original_filename' => $originalName,
            'storage_filename' => $uniqueFilename,
            'file_path' => $relativeDir . '/' . $uniqueFilename,
            'full_path' => $targetPath,
            'file_extension' => $ext,
            'file_size_bytes' => (int)$file['size'],
        ];
    }

    public static function uploadImage(array $file, string $destinationDir = 'public/uploads'): array
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'فشل رفع الصورة.'];
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::$allowedImageExts, true)) {
            return ['success' => false, 'message' => 'صيغة الصورة غير مدعومة.'];
        }

        $uniqueFilename = 'img_' . bin2hex(random_bytes(12)) . '.' . $ext;
        $basePath = dirname(__DIR__, 2);
        $targetDir = $basePath . '/' . trim($destinationDir, '/');
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $targetPath = $targetDir . '/' . $uniqueFilename;
        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return ['success' => false, 'message' => 'فشل حفظ الصورة على السيرفر.'];
        }

        return [
            'success' => true,
            'url' => '/uploads/' . $uniqueFilename,
            'filename' => $uniqueFilename,
        ];
    }
}
