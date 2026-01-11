<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\PrescriptionStatus;
use App\Models\Prescription;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PrescriptionPaymentService
{
    public function pay(Prescription $prescription, array $data, int $pharmacistId): Prescription
    {
        return DB::transaction(function () use ($prescription, $data, $pharmacistId): Prescription {
            $prescription = Prescription::query()
                ->with(['items', 'examination.patient', 'doctor'])
                ->lockForUpdate()
                ->findOrFail($prescription->id);

            if ($prescription->status !== PrescriptionStatus::Released) {
                throw ValidationException::withMessages([
                    'payment' => ['Resep belum di-release oleh dokter.'],
                ]);
            }


            if ($prescription->isServed()) {
                throw ValidationException::withMessages([
                    'payment' => ['Resep sudah dilayani/dibayar.'],
                ]);
            }

            $total = $prescription->items->sum(fn ($it) => (int) $it->unit_price * (int) $it->qty);
            if ($total <= 0) {
                throw ValidationException::withMessages([
                    'payment' => ['Total pembayaran tidak valid. Pastikan item resep punya harga.'],
                ]);
            }

            $method = (string) $data['payment_method'];

            $cashReceived = null;
            $change = null;

            if ($method === 'cash') {
                $cashReceived = (int) ($data['cash_received'] ?? 0);

                if ($cashReceived < $total) {
                    throw ValidationException::withMessages([
                        'cash_received' => ["Uang diterima kurang. Minimal: {$total}"],
                    ]);
                }

                $change = $cashReceived - $total;
            }

            $receiptNo = $this->generateReceiptNo();
            // dd(now());

            $prescription->update([
                'receipt_no' => $receiptNo,
                'total_amount' => $total,
                'payment_method' => $method,
                'cash_received' => $cashReceived,
                'change_amount' => $change,
                'paid_at' => now(),
                'paid_by' => $pharmacistId,
                'status' => PrescriptionStatus::Served,
                'served_at' => now(),
                'served_by' => $pharmacistId,
            ]);

            return $prescription->fresh(['items', 'examination.patient', 'doctor', 'servedByUser', 'servedByUser']);
        });
    }

    private function generateReceiptNo(): string
    {
        $date = now()->format('Ymd');

        $last = Prescription::query()
            ->whereNotNull('receipt_no')
            ->where('receipt_no', 'like', "RX-{$date}-%")
            ->orderByDesc('receipt_no')
            ->value('receipt_no');

        $next = 1;

        if (is_string($last) && preg_match('/RX-\d{8}-(\d{4})$/', $last, $m)) {
            $next = ((int) $m[1]) + 1;
        }

        return sprintf('RX-%s-%04d', $date, $next);
    }
}
