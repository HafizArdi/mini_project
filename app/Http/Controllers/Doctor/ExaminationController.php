<?php

declare(strict_types=1);

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExaminationRequest;
use App\Http\Requests\UpdateExaminationRequest;
use App\Models\Examination;
use App\Models\Patient;
use App\Services\ExaminationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Enums\PrescriptionStatus;
use Illuminate\Support\Facades\DB;


class ExaminationController extends Controller
{
    public function __construct(private readonly ExaminationService $service)
    {
    }

    public function index(): View
    {
        $exams = Examination::query()
            ->with(['patient', 'prescription'])
            ->where('doctor_id', auth()->id())
            ->latest('examined_at')
            ->paginate(10);

        return view('doctor.examinations.index', compact('exams'));
    }

    public function create(): View
    {
        $medicines = \App\Models\Medicine::query()->orderBy('name')->get(['id', 'name']);
        $patients = Patient::query()->orderBy('name')->get();

        return view('doctor.examinations.create', compact('patients', 'medicines'));
    }

    public function store(StoreExaminationRequest $request): RedirectResponse
    {
        $exam = $this->service->createWithPrescription($request->validated(), (int) auth()->id());

        return redirect()
            ->route('doctor.examinations.edit', $exam)
            ->with('success', 'Pemeriksaan berhasil disimpan.');
    }

    public function edit(Examination $examination): View
    {
        abort_unless($examination->doctor_id === auth()->id(), 403);

        $medicines = \App\Models\Medicine::query()->orderBy('name')->get(['id', 'name']);
        $patients = Patient::query()->orderBy('name')->get();
        $examination->load(['attachments', 'prescription.items']);

        return view('doctor.examinations.edit', [
            'exam'      => $examination,
            'patients'  => $patients,
            'medicines' =>  $medicines
        ]);
    }

    public function update(UpdateExaminationRequest $request, Examination $examination): RedirectResponse
    {
        abort_unless($examination->doctor_id === auth()->id(), 403);

        $prescription = $examination->prescription;
        if ($prescription) {
            $this->authorize('update', $prescription);
        }

        $this->service->updateWithPrescription($examination, $request->validated());

        return back()->with('success', 'Pemeriksaan & resep berhasil diperbarui.');
    }

    
    public function release(Examination $examination): RedirectResponse
    {
        $prescription = $examination->prescription;
        // dd($examination);
        
        abort_if(!$prescription, 404, 'Resep tidak ditemukan untuk pemeriksaan ini.');

        $this->authorize('update', $prescription);

        if ($prescription->status !== PrescriptionStatus::Draft) {
            return back()->with('success', 'Resep sudah tidak dalam status DRAFT.');
        }

        DB::transaction(function () use ($prescription): void {
            $prescription->update([
                'status' => PrescriptionStatus::Released,
            ]);
        });

        return back()->with('success', 'Resep berhasil di-release. Siap diproses apoteker.');
    }

}
