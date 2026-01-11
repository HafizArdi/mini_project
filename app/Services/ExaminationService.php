<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\PrescriptionStatus;
use App\Models\Examination;
use App\Models\Prescription;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ExaminationService
{
    public function __construct(private readonly \App\Services\MedicinePricingService $pricing)
    {
    }


    public function createWithPrescription(array $data, int $doctorId): Examination
    {
        return DB::transaction(function () use ($data, $doctorId): Examination {
            $exam = Examination::create([
                'patient_id' => (int) $data['patient_id'],
                'doctor_id' => $doctorId,
                'examined_at' => $data['examined_at'],

                'height_cm' => $data['height_cm'] ?? null,
                'weight_kg' => $data['weight_kg'] ?? null,
                'systole' => $data['systole'] ?? null,
                'diastole' => $data['diastole'] ?? null,
                'heart_rate' => $data['heart_rate'] ?? null,
                'respiration_rate' => $data['respiration_rate'] ?? null,
                'temperature_c' => $data['temperature_c'] ?? null,
                'oxygen_saturation' => $data['oxygen_saturation'] ?? null,

                'doctor_note' => $data['doctor_note'] ?? null,
            ]);

            $this->storeAttachments($exam, $data['attachments'] ?? []);

            $prescription = Prescription::create([
                'examination_id' => $exam->id,
                'doctor_id' => $doctorId,
                'status' => PrescriptionStatus::Draft,
            ]);

            $examinedAt = $exam->examined_at;
            $this->syncItems($prescription, $data['items'] ?? [], $examinedAt);

            return $exam->load(['patient', 'attachments', 'prescription.items']);
        });
    }

    public function updateWithPrescription(Examination $exam, array $data): Examination
    {
        return DB::transaction(function () use ($exam, $data): Examination {
            $exam->update([
                'examined_at' => $data['examined_at'],
                'height_cm' => $data['height_cm'] ?? null,
                'weight_kg' => $data['weight_kg'] ?? null,
                'systole' => $data['systole'] ?? null,
                'diastole' => $data['diastole'] ?? null,
                'heart_rate' => $data['heart_rate'] ?? null,
                'respiration_rate' => $data['respiration_rate'] ?? null,
                'temperature_c' => $data['temperature_c'] ?? null,
                'oxygen_saturation' => $data['oxygen_saturation'] ?? null,
                'doctor_note' => $data['doctor_note'] ?? null,
            ]);

            $this->storeAttachments($exam, $data['attachments'] ?? []);

            $prescription = $exam->prescription;
            if ($prescription) {
                $examinedAt = $exam->examined_at;
                $this->syncItems($prescription, $data['items'] ?? [], $examinedAt);

            }

            return $exam->load(['patient', 'attachments', 'prescription.items']);
        });
    }


    private function storeAttachments(Examination $exam, array $files): void
    {
        foreach ($files as $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }

            $path = $file->store('examinations', 'public');

            $exam->attachments()->create([
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'mime' => (string) $file->getMimeType(),
                'size' => (int) $file->getSize(),
            ]);
        }
    }

    private function syncItems(Prescription $prescription, array $items, \Carbon\CarbonInterface $examinedAt): void
    {
        $prescription->items()->delete();

        foreach ($items as $item) {
            $medicineId = (string) $item['medicine_id'];

            $unitPrice = $this->pricing->getUnitPriceByDate($medicineId, $examinedAt);

            $medicine = \App\Models\Medicine::query()->find($medicineId);

            $prescription->items()->create([
                'medicine_id' => $medicineId,
                'drug_name' => $medicine?->name, // snapshot
                'unit_price' => $unitPrice,
                'qty' => (int) $item['qty'],
                'unit' => (string) ($item['unit'] ?? 'pcs'),
                'instruction' => $item['instruction'] ?? null,
            ]);
        }
    }

}
