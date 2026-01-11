<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Medicine;
use App\Models\MedicinePrice;
use App\Services\External\RsdApiClient;
use Illuminate\Support\Facades\DB;

class MedicineSyncService
{
    public function __construct(private readonly RsdApiClient $client)
    {
    }

    public function syncAll(): int
    {
        $medicines = $this->client->fetchMedicines();

        return DB::transaction(function () use ($medicines): int {
            $now = now();


            Medicine::query()->upsert(
                collect($medicines)->map(fn (array $m) => [
                    'id' => (string) $m['id'],
                    'name' => (string) $m['name'],
                    'synced_at' => $now,
                    'updated_at' => $now,
                    'created_at' => $now,
                ])->all(),
                ['id'],
                ['name', 'synced_at', 'updated_at']
            );

            foreach ($medicines as $m) {
                $medicineId = (string) $m['id'];
                $prices = $this->client->fetchMedicinePrices($medicineId);

                MedicinePrice::query()->upsert(
                    collect($prices)->map(fn (array $p) => [
                        'id' => (string) $p['id'],
                        'medicine_id' => $medicineId,
                        'unit_price' => (int) $p['unit_price'],
                        'start_date' => (string) ($p['start_date']['value'] ?? null),
                        'end_date' => $p['end_date']['value'] ?? null,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ])->all(),
                    ['id'],
                    ['unit_price', 'start_date', 'end_date', 'updated_at']
                );
            }

            return count($medicines);
        });
    }
}
