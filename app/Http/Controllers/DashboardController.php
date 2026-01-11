<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PrescriptionStatus;
use App\Models\Examination;
use App\Models\Prescription;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        abort_unless($user, 401);

        $metrics = [
            'title' => 'Ringkasan',
            'items' => [],
        ];

        if ($user->isDoctor()) {
            $doctorId = (int) $user->id;

            $todayExam = Examination::query()
                ->where('doctor_id', $doctorId)
                ->whereDate('examined_at', today())
                ->count();

            $monthExam = Examination::query()
                ->where('doctor_id', $doctorId)
                ->whereBetween('examined_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->count();

            $draftRx = Prescription::query()
                ->where('doctor_id', $doctorId)
                ->where('status', PrescriptionStatus::Draft->value)
                ->count();

            $servedTodayRx = Prescription::query()
                ->where('doctor_id', $doctorId)
                ->where('status', PrescriptionStatus::Served->value)
                ->whereDate('served_at', today())
                ->count();

            $metrics['items'] = [
                [
                    'label' => 'Pemeriksaan Hari Ini',
                    'value' => $todayExam,
                    'desc'  => 'total input hari ini',
                ],
                [
                    'label' => 'Pemeriksaan Bulan Ini',
                    'value' => $monthExam,
                    'desc'  => now()->format('F Y'),
                ],
                [
                    'label' => 'Resep Draft',
                    'value' => $draftRx,
                    'desc'  => 'belum dilayani apoteker',
                ],
                [
                    'label' => 'Resep Dilayani (Hari Ini)',
                    'value' => $servedTodayRx,
                    'desc'  => 'selesai diproses',
                ],
            ];
        } elseif ($user->isPharmacist()) {
            $draftRx = Prescription::query()
                ->where('status', PrescriptionStatus::Draft->value)
                ->count();

            $servedTodayRx = Prescription::query()
                ->where('status', PrescriptionStatus::Served->value)
                ->whereDate('served_at', today())
                ->count();

            $metrics['items'] = [
                [
                    'label' => 'Resep Menunggu',
                    'value' => $draftRx,
                    'desc'  => 'antrian resep',
                ],
                [
                    'label' => 'Dilayani Hari Ini',
                    'value' => $servedTodayRx,
                    'desc'  => 'total selesai hari ini',
                ],
            ];
        } else {
            abort(403);
        }

        return view('dashboard', [
            'metrics' => $metrics,
        ]);
    }
}
