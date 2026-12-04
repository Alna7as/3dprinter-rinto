<?php

namespace App\Services;

use App\Models\Material;
use App\Models\Setting;

class PricingEngineService
{
    public static function calculate(
        int $materialId,
        float $weightGrams,
        float $printHours,
        int $quantity = 1,
        string $quality = 'standard'
    ): array {
        $material = Material::find($materialId);
        $costPerGram = $material ? (float)$material['cost_per_gram'] : 1.60;

        // Settings
        $machineHourRate = (float)Setting::getVal('machine_hour_rate', 65.00);
        $baseServiceFee = (float)Setting::getVal('base_service_fee', 35.00);
        $profitMarginPercent = (float)Setting::getVal('profit_margin_percent', 30.00);
        $minimumOrderPrice = (float)Setting::getVal('minimum_order_price', 50.00);

        // Quality multiplier for print time
        $qualityMultiplier = match ($quality) {
            'draft' => 0.75,
            'high' => 1.45,
            default => 1.0,
        };
        $adjustedPrintHours = round($printHours * $qualityMultiplier, 2);

        // 1. Material Cost
        $materialCost = round($weightGrams * $costPerGram, 2);

        // 2. Machine Cost
        $machineCost = round($adjustedPrintHours * $machineHourRate, 2);

        // 3. Base Service Fee
        $baseFee = $baseServiceFee;

        // 4. Subtotal
        $subtotal = $materialCost + $machineCost + $baseFee;

        // 5. Profit Margin
        $marginAmount = round($subtotal * ($profitMarginPercent / 100.0), 2);

        // 6. Unit Price (with minimum check)
        $unitPrice = max($minimumOrderPrice, round($subtotal + $marginAmount, 2));

        // 7. Quantity Discount (5% off for >= 5 pieces, 10% off for >= 10 pieces)
        $quantity = max(1, $quantity);
        $discountPercent = 0;
        if ($quantity >= 10) {
            $discountPercent = 10;
        } elseif ($quantity >= 5) {
            $discountPercent = 5;
        }

        $grossTotal = round($unitPrice * $quantity, 2);
        $discountAmount = round($grossTotal * ($discountPercent / 100.0), 2);
        $totalPrice = round($grossTotal - $discountAmount, 2);

        return [
            'material_id' => $materialId,
            'material_name' => $material['name'] ?? 'Custom Material',
            'cost_per_gram' => $costPerGram,
            'weight_grams' => $weightGrams,
            'print_hours' => $adjustedPrintHours,
            'material_cost' => $materialCost,
            'machine_cost' => $machineCost,
            'base_fee' => $baseFee,
            'profit_margin_percent' => $profitMarginPercent,
            'profit_margin_amount' => $marginAmount,
            'unit_price' => $unitPrice,
            'quantity' => $quantity,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'total_price' => $totalPrice,
        ];
    }
}
