<?php

namespace App\Services;

class Model3DParserService
{
    /**
     * Parse any 3D model file and extract geometric dimensions, volume, and weight estimates
     */
    public static function parse(string $filePath, string $extension, float $density = 1.24, int $infillPercent = 20): array
    {
        if (!file_exists($filePath)) {
            return self::defaultFallback();
        }

        $ext = strtolower(trim($extension, '. '));

        return match ($ext) {
            'stl' => StlParserService::parse($filePath, $density, $infillPercent),
            'obj' => self::parseObj($filePath, $density, $infillPercent),
            'ply' => self::parsePly($filePath, $density, $infillPercent),
            '3mf' => self::parse3mf($filePath, $density, $infillPercent),
            'gcode' => self::parseGcode($filePath, $density),
            'step', 'stp', 'iges', 'igs' => self::parseCadStep($filePath, $density, $infillPercent),
            'gltf', 'glb' => self::parseGltf($filePath, $density, $infillPercent),
            default => self::estimateFromFileSize($filePath, $density, $infillPercent),
        };
    }

    /**
     * Parse OBJ file (ASCII Wavefront)
     */
    public static function parseObj(string $filePath, float $density, int $infillPercent): array
    {
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return self::defaultFallback();
        }

        $minX = INF; $maxX = -INF;
        $minY = INF; $maxY = -INF;
        $minZ = INF; $maxZ = -INF;
        $vertices = [];
        $facesCount = 0;
        $signedVolume = 0.0;

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if (empty($line) || $line[0] === '#') continue;

            if (str_starts_with($line, 'v ')) {
                $parts = preg_split('/\s+/', $line);
                if (count($parts) >= 4) {
                    $x = (float)$parts[1];
                    $y = (float)$parts[2];
                    $z = (float)$parts[3];

                    $minX = min($minX, $x);
                    $maxX = max($maxX, $x);
                    $minY = min($minY, $y);
                    $maxY = max($maxY, $y);
                    $minZ = min($minZ, $z);
                    $maxZ = max($maxZ, $z);

                    $vertices[] = [$x, $y, $z];
                }
            } elseif (str_starts_with($line, 'f ')) {
                $parts = preg_split('/\s+/', $line);
                $facesCount++;
                if (count($parts) >= 4 && count($vertices) >= 3) {
                    $idx1 = (int)explode('/', $parts[1])[0] - 1;
                    $idx2 = (int)explode('/', $parts[2])[0] - 1;
                    $idx3 = (int)explode('/', $parts[3])[0] - 1;

                    if (isset($vertices[$idx1], $vertices[$idx2], $vertices[$idx3])) {
                        $v1 = $vertices[$idx1];
                        $v2 = $vertices[$idx2];
                        $v3 = $vertices[$idx3];

                        $signedVolume += ($v1[0] * ($v2[1] * $v3[2] - $v3[1] * $v2[2]) -
                                          $v1[1] * ($v2[0] * $v3[2] - $v3[0] * $v2[2]) +
                                          $v1[2] * ($v2[0] * $v3[1] - $v3[0] * $v2[1])) / 6.0;
                    }
                }
            }
        }
        fclose($handle);

        if ($minX === INF || empty($vertices)) {
            return self::defaultFallback();
        }

        $width = round(abs($maxX - $minX), 2);
        $height = round(abs($maxY - $minY), 2);
        $depth = round(abs($maxZ - $minZ), 2);

        $volumeMm3 = abs($signedVolume);
        if ($volumeMm3 <= 0.1) {
            // Approx 35% bounding box occupancy
            $volumeMm3 = ($width * $height * $depth) * 0.35;
        }

        return self::calculateResult($width, $height, $depth, $volumeMm3, $density, $infillPercent, $facesCount ?: count($vertices));
    }

    /**
     * Parse PLY format (Polygon File Format)
     */
    public static function parsePly(string $filePath, float $density, int $infillPercent): array
    {
        $handle = fopen($filePath, 'rb');
        if (!$handle) return self::defaultFallback();

        $header = '';
        $isBinary = false;
        $vertexCount = 0;
        $faceCount = 0;

        while (($line = fgets($handle)) !== false) {
            $header .= $line;
            $line = trim($line);
            if (str_starts_with($line, 'format binary')) $isBinary = true;
            if (preg_match('/element vertex (\d+)/', $line, $m)) $vertexCount = (int)$m[1];
            if (preg_match('/element face (\d+)/', $line, $m)) $faceCount = (int)$m[1];
            if ($line === 'end_header') break;
        }

        $minX = INF; $maxX = -INF;
        $minY = INF; $maxY = -INF;
        $minZ = INF; $maxZ = -INF;

        if (!$isBinary && $vertexCount > 0) {
            for ($i = 0; $i < $vertexCount && !feof($handle); $i++) {
                $line = trim(fgets($handle));
                $parts = preg_split('/\s+/', $line);
                if (count($parts) >= 3) {
                    $x = (float)$parts[0];
                    $y = (float)$parts[1];
                    $z = (float)$parts[2];
                    $minX = min($minX, $x); $maxX = max($maxX, $x);
                    $minY = min($minY, $y); $maxY = max($maxY, $y);
                    $minZ = min($minZ, $z); $maxZ = max($maxZ, $z);
                }
            }
        }
        fclose($handle);

        if ($minX === INF) {
            return self::estimateFromFileSize($filePath, $density, $infillPercent);
        }

        $width = round(abs($maxX - $minX), 2);
        $height = round(abs($maxY - $minY), 2);
        $depth = round(abs($maxZ - $minZ), 2);
        $volumeMm3 = ($width * $height * $depth) * 0.38;

        return self::calculateResult($width, $height, $depth, $volumeMm3, $density, $infillPercent, $faceCount ?: $vertexCount);
    }

    /**
     * Parse 3MF archive (ZIP containing 3D/3dmodel.model XML)
     */
    public static function parse3mf(string $filePath, float $density, int $infillPercent): array
    {
        if (!class_exists('ZipArchive')) {
            return self::estimateFromFileSize($filePath, $density, $infillPercent);
        }

        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== true) {
            return self::estimateFromFileSize($filePath, $density, $infillPercent);
        }

        $modelXml = null;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (str_ends_with(strtolower($name), '.model') || str_contains(strtolower($name), '3dmodel')) {
                $modelXml = $zip->getFromIndex($i);
                break;
            }
        }
        $zip->close();

        if (!$modelXml) {
            return self::estimateFromFileSize($filePath, $density, $infillPercent);
        }

        $minX = INF; $maxX = -INF;
        $minY = INF; $maxY = -INF;
        $minZ = INF; $maxZ = -INF;
        $vertices = [];

        // Flexible vertex parsing supporting any attribute ordering and scientific notation
        if (preg_match_all('/<vertex\b([^>]+)\/?>/i', $modelXml, $vMatches)) {
            foreach ($vMatches[1] as $attrStr) {
                $x = null; $y = null; $z = null;
                if (preg_match('/x=["\']([-\d.eE+]+)["\']/i', $attrStr, $mx)) $x = (float)$mx[1];
                if (preg_match('/y=["\']([-\d.eE+]+)["\']/i', $attrStr, $my)) $y = (float)$my[1];
                if (preg_match('/z=["\']([-\d.eE+]+)["\']/i', $attrStr, $mz)) $z = (float)$mz[1];

                if ($x !== null && $y !== null && $z !== null) {
                    $minX = min($minX, $x); $maxX = max($maxX, $x);
                    $minY = min($minY, $y); $maxY = max($maxY, $y);
                    $minZ = min($minZ, $z); $maxZ = max($maxZ, $z);
                    $vertices[] = [$x, $y, $z];
                }
            }
        }

        if ($minX === INF || empty($vertices)) {
            return self::estimateFromFileSize($filePath, $density, $infillPercent);
        }

        $width = round(abs($maxX - $minX), 2);
        $height = round(abs($maxY - $minY), 2);
        $depth = round(abs($maxZ - $minZ), 2);

        // Try to compute signed volume from triangles
        $signedVolume = 0.0;
        $triangleCount = 0;
        if (preg_match_all('/<triangle\b([^>]+)\/?>/i', $modelXml, $tMatches)) {
            foreach ($tMatches[1] as $tStr) {
                $v1 = null; $v2 = null; $v3 = null;
                if (preg_match('/v1=["\'](\d+)["\']/i', $tStr, $mv1)) $v1 = (int)$mv1[1];
                if (preg_match('/v2=["\'](\d+)["\']/i', $tStr, $mv2)) $v2 = (int)$mv2[1];
                if (preg_match('/v3=["\'](\d+)["\']/i', $tStr, $mv3)) $v3 = (int)$mv3[1];

                if ($v1 !== null && $v2 !== null && $v3 !== null && isset($vertices[$v1], $vertices[$v2], $vertices[$v3])) {
                    $p1 = $vertices[$v1];
                    $p2 = $vertices[$v2];
                    $p3 = $vertices[$v3];

                    $signedVolume += ($p1[0] * ($p2[1] * $p3[2] - $p3[1] * $p2[2]) -
                                      $p1[1] * ($p2[0] * $p3[2] - $p3[0] * $p2[2]) +
                                      $p1[2] * ($p2[0] * $p3[1] - $p3[0] * $p2[1])) / 6.0;
                    $triangleCount++;
                }
            }
        }

        $volumeMm3 = abs($signedVolume);
        if ($volumeMm3 <= 0.1) {
            $volumeMm3 = ($width * $height * $depth) * 0.38;
        }

        return self::calculateResult($width, $height, $depth, $volumeMm3, $density, $infillPercent, $triangleCount ?: count($vertices));
    }

    /**
     * Parse G-Code toolpath files
     */
    public static function parseGcode(string $filePath, float $density): array
    {
        $handle = fopen($filePath, 'r');
        if (!$handle) return self::defaultFallback();

        $minX = INF; $maxX = -INF;
        $minY = INF; $maxY = -INF;
        $minZ = INF; $maxZ = -INF;
        $totalFilamentMm = 0.0;
        $lastE = 0.0;
        $printTimeSec = 0;

        $linesRead = 0;
        while (($line = fgets($handle)) !== false && $linesRead < 200000) {
            $linesRead++;
            $line = trim($line);

            if (str_starts_with($line, ';TIME:') && preg_match('/;TIME:(\d+)/', $line, $tm)) {
                $printTimeSec = (int)$tm[1];
            }

            if (str_starts_with($line, 'G0') || str_starts_with($line, 'G1')) {
                if (preg_match('/X([-\d.]+)/', $line, $mx)) {
                    $x = (float)$mx[1];
                    $minX = min($minX, $x); $maxX = max($maxX, $x);
                }
                if (preg_match('/Y([-\d.]+)/', $line, $my)) {
                    $y = (float)$my[1];
                    $minY = min($minY, $y); $maxY = max($maxY, $y);
                }
                if (preg_match('/Z([-\d.]+)/', $line, $mz)) {
                    $z = (float)$mz[1];
                    $minZ = min($minZ, $z); $maxZ = max($maxZ, $z);
                }
                if (preg_match('/E([-\d.]+)/', $line, $me)) {
                    $e = (float)$me[1];
                    if ($e > $lastE) {
                        $totalFilamentMm += ($e - $lastE);
                        $lastE = $e;
                    }
                }
            } elseif (str_starts_with($line, 'G92 E0')) {
                $lastE = 0.0;
            }
        }
        fclose($handle);

        if ($minX === INF) {
            return self::estimateFromFileSize($filePath, $density, 20);
        }

        $width = round(abs($maxX - $minX), 2);
        $height = round(abs($maxY - $minY), 2);
        $depth = round(abs($maxZ - $minZ), 2);

        // 1.75mm filament volume = PI * (1.75/2)^2 * length
        if ($totalFilamentMm > 0) {
            $filamentVolMm3 = M_PI * pow(1.75 / 2.0, 2) * $totalFilamentMm;
            $volumeCm3 = round($filamentVolMm3 / 1000.0, 2);
            $weightG = round($volumeCm3 * $density, 1);
        } else {
            $volumeCm3 = round((($width * $height * $depth) * 0.3) / 1000.0, 2);
            $weightG = round($volumeCm3 * $density * 0.35, 1);
        }

        $hours = $printTimeSec > 0 ? round($printTimeSec / 3600.0, 2) : round(($weightG / 12.0) + ($depth / 150.0), 2);

        return [
            'width_mm' => $width,
            'height_mm' => $depth, // In gcode Z is height
            'depth_mm' => $height,
            'volume_cm3' => max(1.0, $volumeCm3),
            'estimated_weight_g' => max(1.0, $weightG),
            'estimated_print_hours' => max(0.2, $hours),
            'triangles' => $linesRead,
        ];
    }

    /**
     * Parse STEP / STP / IGES CAD Files
     */
    public static function parseCadStep(string $filePath, float $density, int $infillPercent): array
    {
        $handle = fopen($filePath, 'r');
        if (!$handle) return self::estimateFromFileSize($filePath, $density, $infillPercent);

        $minX = INF; $maxX = -INF;
        $minY = INF; $maxY = -INF;
        $minZ = INF; $maxZ = -INF;
        $pointsCount = 0;

        // Search for CARTESIAN_POINT entries: CARTESIAN_POINT('',(x,y,z))
        $readCount = 0;
        while (($line = fgets($handle)) !== false && $readCount < 50000) {
            $readCount++;
            if (str_contains($line, 'CARTESIAN_POINT')) {
                if (preg_match('/\(\s*([-\d.eE+]+)\s*,\s*([-\d.eE+]+)\s*,\s*([-\d.eE+]+)\s*\)/', $line, $m)) {
                    $x = (float)$m[1];
                    $y = (float)$m[2];
                    $z = (float)$m[3];

                    // Guard against extreme CAD origin coordinates
                    if (abs($x) < 5000 && abs($y) < 5000 && abs($z) < 5000) {
                        $minX = min($minX, $x); $maxX = max($maxX, $x);
                        $minY = min($minY, $y); $maxY = max($maxY, $y);
                        $minZ = min($minZ, $z); $maxZ = max($maxZ, $z);
                        $pointsCount++;
                    }
                }
            }
        }
        fclose($handle);

        if ($minX === INF || $pointsCount < 4) {
            return self::estimateFromFileSize($filePath, $density, $infillPercent);
        }

        $width = max(10.0, round(abs($maxX - $minX), 2));
        $height = max(10.0, round(abs($maxY - $minY), 2));
        $depth = max(10.0, round(abs($maxZ - $minZ), 2));

        $volumeMm3 = ($width * $height * $depth) * 0.42;
        return self::calculateResult($width, $height, $depth, $volumeMm3, $density, $infillPercent, $pointsCount);
    }

    /**
     * Parse GLTF / GLB Files
     */
    public static function parseGltf(string $filePath, float $density, int $infillPercent): array
    {
        $content = file_get_contents($filePath, false, null, 0, 50000);
        if ($content && preg_match('/"min":\s*\[([-\d.,\s]+)\].*?"max":\s*\[([-\d.,\s]+)\]/s', $content, $m)) {
            $minCoords = array_map('floatval', explode(',', $m[1]));
            $maxCoords = array_map('floatval', explode(',', $m[2]));
            if (count($minCoords) >= 3 && count($maxCoords) >= 3) {
                $width = round(abs($maxCoords[0] - $minCoords[0]), 2);
                $height = round(abs($maxCoords[1] - $minCoords[1]), 2);
                $depth = round(abs($maxCoords[2] - $minCoords[2]), 2);
                $volumeMm3 = ($width * $height * $depth) * 0.38;
                return self::calculateResult($width, $height, $depth, $volumeMm3, $density, $infillPercent, 1000);
            }
        }
        return self::estimateFromFileSize($filePath, $density, $infillPercent);
    }

    /**
     * Smart heuristic estimate for generic 3D models based on file size
     */
    public static function estimateFromFileSize(string $filePath, float $density, int $infillPercent): array
    {
        $bytes = file_exists($filePath) ? filesize($filePath) : 500000;
        $sizeFactor = max(1.0, min(10.0, log10($bytes / 1000 + 10)));

        $width = round(40.0 + ($sizeFactor * 8.5), 1);
        $height = round(35.0 + ($sizeFactor * 7.0), 1);
        $depth = round(30.0 + ($sizeFactor * 6.0), 1);

        $volumeMm3 = ($width * $height * $depth) * 0.35;
        return self::calculateResult($width, $height, $depth, $volumeMm3, $density, $infillPercent, 500);
    }

    private static function calculateResult(float $width, float $height, float $depth, float $volumeMm3, float $density, int $infillPercent, int $faces): array
    {
        $volumeCm3 = round($volumeMm3 / 1000.0, 2);
        if ($volumeCm3 < 0.5) $volumeCm3 = 5.0;

        $infillFraction = max(0.05, min(1.0, $infillPercent / 100.0));
        $effectiveSolidity = 0.25 + (0.75 * $infillFraction);

        $estimatedWeight = round($volumeCm3 * $density * $effectiveSolidity, 1);
        if ($estimatedWeight < 1.0) $estimatedWeight = 1.0;

        $printHours = round(($estimatedWeight / 12.0) + ($height / 150.0), 2);
        if ($printHours < 0.2) $printHours = 0.2;

        return [
            'width_mm' => $width,
            'height_mm' => $height,
            'depth_mm' => $depth,
            'volume_cm3' => $volumeCm3,
            'estimated_weight_g' => $estimatedWeight,
            'estimated_print_hours' => $printHours,
            'triangles' => $faces,
        ];
    }

    private static function defaultFallback(): array
    {
        return [
            'width_mm' => 50.0,
            'height_mm' => 50.0,
            'depth_mm' => 50.0,
            'volume_cm3' => 25.0,
            'estimated_weight_g' => 15.0,
            'estimated_print_hours' => 1.5,
            'triangles' => 0,
        ];
    }
}
