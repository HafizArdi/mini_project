<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\MedicinePrice;
use Carbon\CarbonInterface;
use Illuminate\Validation\ValidationException;

class MedicinePricingService
{
    public function getUnitPriceByDate(string $medicineId, CarbonInterface $at): int
    {
        $date = $at->toDateString();

        $price = MedicinePrice::query()
            ->where('medicine_id', $medicineId)
            ->whereDate('start_date', '<=', $date)
            ->where(function ($q) use ($date): void {
                $q->whereNull('end_date')
                  ->orWhereDate('end_date', '>=', $date);
            })
            ->orderByDesc('start_date')
            ->first();

        if (!$price) {
            throw ValidationException::withMessages([
                'items' => ["Harga obat belum tersedia untuk tanggal pemeriksaan ({$date}). Silakan sync data obat/harga."],
            ]);
        }

        return (int) $price->unit_price;
    }
}
