<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Core\Request;
use App\Core\Response;
use App\Models\Design;
use App\Models\Material;
use App\Services\FileUploadService;
use App\Services\Model3DParserService;
use App\Services\PricingEngineService;

class DesignUploadController extends BaseController
{
    public function showUpload(Request $request): string
    {
        $materials = Material::getActive();
        $designId = (int)$request->input('design_id', 0);
        $activeDesign = null;
        if ($designId > 0) {
            $design = Design::find($designId);
            if ($design && ($design['user_id'] == auth_id() || is_admin())) {
                $activeDesign = $design;
            }
        }

        return $this->render('customer.upload', [
            'title' => 'رفع وتحليل ملف 3D | Printova',
            'materials' => $materials,
            'activeDesign' => $activeDesign,
        ], 'layouts/customer');
    }

    public function handleUpload(Request $request): void
    {
        if (!$request->hasFile('model_file')) {
            $this->json(['success' => false, 'message' => 'يرجى اختيار ملف ثلاثي الأبعاد للرفع.'], 400);
        }

        $file = $request->file('model_file');
        $uploadResult = FileUploadService::upload3dModel($file);

        if (!$uploadResult['success']) {
            $this->json($uploadResult, 400);
        }

        // Get default material for initial density
        $materials = Material::getActive();
        $defaultMaterial = !empty($materials) ? $materials[0] : null;
        $density = $defaultMaterial ? (float)$defaultMaterial['density'] : 1.24;

        // Parse 3D model geometry on server
        $fullPath = $uploadResult['full_path'];
        $geometry = Model3DParserService::parse($fullPath, $uploadResult['file_extension'], $density, 20);

        // Save Design record in database
        $userId = auth_id();
        $designId = Design::create([
            'user_id' => $userId,
            'original_filename' => $uploadResult['original_filename'],
            'storage_filename' => $uploadResult['storage_filename'],
            'file_path' => $uploadResult['file_path'],
            'file_extension' => $uploadResult['file_extension'],
            'file_size_bytes' => $uploadResult['file_size_bytes'],
            'width_mm' => $geometry['width_mm'],
            'height_mm' => $geometry['height_mm'],
            'depth_mm' => $geometry['depth_mm'],
            'volume_cm3' => $geometry['volume_cm3'],
            'estimated_weight_g' => $geometry['estimated_weight_g'],
            'status' => 'active',
        ]);

        $design = Design::find($designId);

        // Calculate initial price estimate
        $matId = $defaultMaterial ? (int)$defaultMaterial['id'] : 1;
        $pricing = PricingEngineService::calculate(
            $matId,
            $geometry['estimated_weight_g'],
            $geometry['estimated_print_hours'],
            1,
            'standard'
        );

        $streamUrl = '/customer/models/' . $designId . '/stream';

        $payload = array_merge($design, [
            'stream_url' => $streamUrl,
            'estimated_print_hours' => $geometry['estimated_print_hours'],
        ]);

        $this->json([
            'success' => true,
            'message' => 'تم رفع وتحليل النموذج بنجاح!',
            'data' => $payload,
            'design' => $design,
            'geometry' => $geometry,
            'pricing' => $pricing,
            'stream_url' => $streamUrl,
        ]);
    }

    public function calculatePrice(Request $request): void
    {
        $materialId = (int)$request->input('material_id');
        $weightGrams = (float)$request->input('weight_grams');
        $printHours = (float)$request->input('print_hours', 1.0);
        $quantity = (int)$request->input('quantity', 1);
        $quality = (string)$request->input('quality', 'standard');
        $infillPercent = (int)$request->input('infill', 20);
        $volumeCm3 = (float)$request->input('volume_cm3', 0);

        $material = Material::find($materialId);
        if ($material && $volumeCm3 > 0) {
            $density = (float)$material['density'];
            $infillFraction = max(0.05, min(1.0, $infillPercent / 100.0));
            $effectiveSolidity = 0.25 + (0.75 * $infillFraction);
            $weightGrams = round($volumeCm3 * $density * $effectiveSolidity, 1);
            $printHours = round(($weightGrams / 12.0) + 0.5, 2);
        }

        $pricing = PricingEngineService::calculate(
            $materialId,
            $weightGrams,
            $printHours,
            $quantity,
            $quality
        );

        $pricing['recalculated_weight'] = $weightGrams;
        $pricing['recalculated_hours'] = $printHours;

        $this->json([
            'success' => true,
            'pricing' => $pricing,
        ]);
    }

    public function streamModel(Request $request): void
    {
        $designId = (int)$request->param('id');
        $design = Design::find($designId);

        if (!$design) {
            http_response_code(404);
            echo 'Model not found';
            exit;
        }

        // Authorization check
        if ($design['user_id'] != auth_id() && !is_admin()) {
            http_response_code(403);
            echo 'Unauthorized';
            exit;
        }

        $basePath = dirname(__DIR__, 2);
        $filePath = $basePath . '/' . $design['file_path'];

        if (!file_exists($filePath)) {
            http_response_code(404);
            echo 'File not on disk';
            exit;
        }

        $ext = strtolower($design['file_extension']);
        $mime = match ($ext) {
            'stl' => 'model/stl',
            'obj' => 'model/obj',
            '3mf' => 'model/3mf',
            'ply' => 'model/ply',
            'gltf' => 'model/gltf+json',
            'glb' => 'model/gltf-binary',
            'step', 'stp' => 'application/step',
            'iges', 'igs' => 'model/iges',
            'gcode' => 'text/plain',
            default => 'application/octet-stream',
        };

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($filePath));
        header('Content-Disposition: inline; filename="' . $design['original_filename'] . '"');
        readfile($filePath);
        exit;
    }

    public function myDesigns(): string
    {
        $designs = Design::getByUser(auth_id());
        return $this->render('customer.designs', [
            'title' => 'تصاميمي ثلاثية الأبعاد | Printova',
            'designs' => $designs,
        ], 'layouts/customer');
    }
}
