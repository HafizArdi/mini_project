<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pharmacist;

use App\Enums\PrescriptionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\PayPrescriptionRequest;
use App\Models\Prescription;
use App\Services\PrescriptionPaymentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PrescriptionController extends Controller
{
    public function index(): View
    {
        $tab = request()->query('tab', 'waiting'); // waiting|served

        $query = Prescription::query()
            ->with(['examination.patient', 'items', 'doctor']);

        if ($tab === 'served') {
            $query->where('status', PrescriptionStatus::Served->value);
        } else {
            $query->where('status', PrescriptionStatus::Released->value);
        }

        $prescriptions = $query->latest()->paginate(10)->withQueryString();

        return view('pharmacist.prescriptions.index', compact('prescriptions', 'tab'));
    }

    public function pay(PayPrescriptionRequest $request, Prescription $prescription, PrescriptionPaymentService $service): RedirectResponse
    {
        $service->pay($prescription, $request->validated(), (int) auth()->id());

        return back()->with('success', 'Pembayaran berhasil. Resep ditandai: dilayani.');
    }

    public function receipt(Prescription $prescription)
    {
        $this->authorize('view', $prescription);
        // dd('masok');
        
        abort_unless($prescription->paid_at, 404, 'Resi belum tersedia (belum dibayar).');

       $prescription->load(['items', 'examination.patient', 'doctor', 'servedByUser']);

        $pdf = Pdf::loadView('pharmacist.prescriptions.receipt', [
            'p' => $prescription,
        ])->setPaper('a5');

        return $pdf->download($prescription->receipt_no . '.pdf');
    }
}
