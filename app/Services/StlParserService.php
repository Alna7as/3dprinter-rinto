<?php

namespace App\Services;

class StlParserService
{
    public static function parse(string $filePath, float $density = 1.24, int $infillPercent = 20): array
    {
        if (!file_exists($filePath)) {
            return self::defaultFallback();
        }

        $fileSize = filesize($filePath);
        if ($fileSize < 84) {
            return self::defaultFallback();
        }

        $handle = fopen($filePath, 'rb');
        if (!$handle) {
            return self::defaultFallback();
        }

        // Check if ASCII or Binary
        $header = fread($handle, 80);
        $isAscii = false;

        // Binary check: header + 4 byte uint32 = filesize check
        $triangleCountRaw = fread($handle, 4);
        if (strlen($triangleCountRaw) === 4) {
            $expectedTriangles = unpack('V', $triangleCountRaw)[1];
            $expectedSize = 84 + ($expectedTriangles * 50);
            if ($expectedSize === $fileSize) {
                $isAscii = false;
            } else {
                // If starts with "solid" and has ASCII text, verify
                rewind($handle);
                $sample = fread($handle, 512);
                if (str_starts_with(ltrim($sample), 'solid') && !str_contains($sample, "\0")) {
                    $isAscii = true;
                } else {
                    $isAscii = false;
                }
            }
        }

        rewind($handle);

        if ($isAscii) {
            $result = self::parseAscii($handle, $density, $infillPercent);
        } else {
            $result = self::parseBinary($handle, $fileSize, $density, $infillPercent);
        }

        fclose($handle);
        return $result;
    }

    private static function parseBinary($handle, int $fileSize, float $density, int $infillPercent): array
    {
        // Skip 80-byte header
        fseek($handle, 80);
        $triangleCountData = fread($handle, 4);
        if (strlen($triangleCountData) < 4) {
            return self::defaultFallback();
        }

        $triangleCount = unpack('V', $triangleCountData)[1];
        if ($triangleCount <= 0 || $triangleCount > 5000000) {
            return self::defaultFallback();
        }

        $minX = INF; $maxX = -INF;
        $minY = INF; $maxY = -INF;
        $minZ = INF; $maxZ = -INF;
        $totalSignedVolume = 0.0;

        // Read triangles in chunks for memory efficiency
        $chunkSize = 1000;
        $processed = 0;

        while ($processed < $triangleCount && !feof($handle)) {
            $toRead = min($chunkSize, $triangleCount - $processed);
            $bytes = fread($handle, $toRead * 50);
            $len = strlen($bytes);
            if ($len < 50) break;

            $trianglesInBytes = (int)($len / 50);
            for ($i = 0; $i < $trianglesInBytes; $i++) {
                $offset = $i * 50;
                // Normal: 12 bytes (skip)
                // Vertex 1: 12 bytes (3 floats)
                // Vertex 2: 12 bytes (3 floats)
                // Vertex 3: 12 bytes (3 floats)
                // Attribute: 2 bytes
                $vData = substr($bytes, $offset + 12, 36);
                $coords = unpack('f9', $vData);
                if (!$coords || count($coords) < 9) continue;

                $x1 = $coords[1]; $y1 = $coords[2]; $z1 = $coords[3];
                $x2 = $coords[4]; $y2 = $coords[5]; $z2 = $coords[6];
                $x3 = $coords[7]; $y3 = $coords[8]; $z3 = $coords[9];

                // Update bounding box
                $minX = min($minX, $x1, $x2, $x3);
                $maxX = max($maxX, $x1, $x2, $x3);
                $minY = min($minY, $y1, $y2, $y3);
                $maxY = max($maxY, $y1, $y2, $y3);
                $minZ = min($minZ, $z1, $z2, $z3);
                $maxZ = max($maxZ, $z1, $z2, $z3);

                // Tetrahedron volume contribution
                $vContrib = ($x1 * ($y2 * $z3 - $y3 * $z2) -
                             $y1 * ($x2 * $z3 - $x3 * $z2) +
                             $z1 * ($x2 * $y3 - $x3 * $y2)) / 6.0;

                $totalSignedVolume += $vContrib;
            }

            $processed += $trianglesInBytes;
        }

        return self::calculateMetrics($minX, $maxX, $minY, $maxY, $minZ, $maxZ, $totalSignedVolume, $density, $infillPercent, $triangleCount);
    }

    private static function parseAscii($handle, float $density, int $infillPercent): array
    {
        $minX = INF; $maxX = -INF;
        $minY = INF; $maxY = -INF;
        $minZ = INF; $maxZ = -INF;
        $totalSignedVolume = 0.0;
        $triangleCount = 0;

        $vertices = [];

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if (str_starts_with($line, 'vertex')) {
                $parts = preg_split('/\s+/', $line);
                if (count($parts) >= 4) {
                    $x = (float)$parts[1];
                    $y = (float)$parts[2];
                    $z = (float)$parts[3];

                    $vertices[] = [$x, $y, $z];

                    $minX = min($minX, $x);
                    $maxX = max($maxX, $x);
                    $minY = min($minY, $y);
                    $maxY = max($maxY, $y);
                    $minZ = min($minZ, $z);
                    $maxZ = max($maxZ, $z);

                    if (count($vertices) === 3) {
                        $v1 = $vertices[0]; $v2 = $vertices[1]; $v3 = $vertices[2];
                        $vContrib = ($v1[0] * ($v2[1] * $v3[2] - $v3[1] * $v2[2]) -
                                     $v1[1] * ($v2[0] * $v3[2] - $v3[0] * $v2[2]) +
                                     $v1[2] * ($v2[0] * $v3[1] - $v3[0] * $v2[1])) / 6.0;

                        $totalSignedVolume += $vContrib;
                        $triangleCount++;
                        $vertices = [];
                    }
                }
            }
        }

        return self::calculateMetrics($minX, $maxX, $minY, $maxY, $minZ, $maxZ, $totalSignedVolume, $density, $infillPercent, $triangleCount);
    }

    private static function calculateMetrics($minX, $maxX, $minY, $maxY, $minZ, $maxZ, float $signedVolume, float $density, int $infillPercent, int $triangleCount): array
    {
        if ($minX === INF || $maxX === -INF) {
            return self::defaultFallback();
        }

        $width = round(abs($maxX - $minX), 2);
        $height = round(abs($maxY - $minY), 2);
        $depth = round(abs($maxZ - $minZ), 2);

        // Volume in mm3 -> cm3
        $volumeMm3 = abs($signedVolume);
        $volumeCm3 = round($volumeMm3 / 1000.0, 2);

        // Infill factor: Shell (walls/top/bottom = ~30%) + Infill (70% of volume * infill_percent)
        $infillFraction = max(0.05, min(1.0, $infillPercent / 100.0));
        $effectiveSolidity = 0.25 + (0.75 * $infillFraction);

        // Estimated Weight (g) = Volume (cm3) * Density (g/cm3) * Solidity
        $estimatedWeight = round($volumeCm3 * $density * $effectiveSolidity, 1);
        if ($estimatedWeight < 1.0 && $volumeCm3 > 0) {
            $estimatedWeight = 1.0;
        }

        // Print Time Heuristic (Hours)
        // Rate: ~12-15 grams of plastic per hour on standard speed + height layer time
        $printHours = round(($estimatedWeight / 12.0) + ($height / 150.0), 2);
        if ($printHours < 0.2) {
            $printHours = 0.2;
        }

        return [
            'width_mm' => $width,
            'height_mm' => $height,
            'depth_mm' => $depth,
            'volume_cm3' => $volumeCm3,
            'estimated_weight_g' => $estimatedWeight,
            'estimated_print_hours' => $printHours,
            'triangles' => $triangleCount,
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
