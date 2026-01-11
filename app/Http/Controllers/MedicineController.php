<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Services\MedicineSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $medicines = Medicine::query()
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('medicines.index', compact('medicines', 'q'));
    }

    public function sync(MedicineSyncService $service): RedirectResponse
    {
        $count = $service->syncAll();

        return back()->with('success', "Sync berhasil. Total obat tersinkron: {$count}");
    }

    public function show(Medicine $medicine): View
    {
        $medicine->load([
            'prices' => fn ($q) => $q->orderByDesc('start_date'),
        ]);

        $today = today();

        return view('medicines.show', [
            'medicine' => $medicine,
            'today' => $today,
        ]);
    }

}
