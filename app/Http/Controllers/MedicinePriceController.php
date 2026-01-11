<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Services\MedicinePricingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MedicinePriceController extends Controller
{
    public function show(Request $request, Medicine $medicine, MedicinePricingService $pricing): JsonResponse
    {
        $at = $request->query('at'); // format: Y-m-d H:i or Y-m-d\TH:i
        $dateTime = $at ? now()->parse($at) : now();

        $unitPrice = $pricing->getUnitPriceByDate((string) $medicine->id, $dateTime);

        return response()->json([
            'medicine_id' => (string) $medicine->id,
            'unit_price' => $unitPrice,
        ]);
    }
}
