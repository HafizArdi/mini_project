@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between mb-4">
        <div>
            <h1 class="text-2xl font-semibold">Detail Obat</h1>
            <div class="mt-1">
                <div class="font-semibold">{{ $medicine->name }}</div>
                <div class="text-xs opacity-60 font-mono">{{ $medicine->id }}</div>
                <div class="text-xs opacity-60 mt-1">
                    Terakhir sync: <b>{{ $medicine->synced_at?->format('d M Y H:i') ?? '-' }}</b>
                </div>
            </div>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('medicines.index') }}" class="btn btn-ghost">Kembali</a>
            <form method="POST" action="{{ route('medicines.sync') }}">
                @csrf
                <button class="btn btn-primary">🔄 Sync dari API</button>
            </form>
        </div>
    </div>

    @php
        $active = $medicine->prices
            ->filter(function ($p) use ($today) {
            if ($p->start_date > $today) {
                return false;
            }

            if (is_null($p->end_date)) {
                return true;
            }

            return $p->end_date >= $today;
            })
            ->sortByDesc('start_date')
            ->first();

        $activeId = $active?->id;
    @endphp

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="card bg-base-100 shadow lg:col-span-1">
            <div class="card-body">
                <h2 class="card-title">Harga Aktif (Hari Ini)</h2>

                @if($active)
                    <div class="text-3xl font-bold">
                        Rp {{ number_format($active->unit_price, 0, ',', '.') }}
                    </div>

                    <div class="text-sm opacity-70 mt-1">
                        Berlaku: <b>{{ $active->start_date->format('d M Y') }}</b>
                        @if($active->end_date)
                        s/d <b>{{ $active->end_date->format('d M Y') }}</b>
                        @else
                        s/d <b>sekarang</b>
                        @endif
                    </div>
                    <div class="badge badge-success mt-3">AKTIF</div>
                @else
                    <div class="text-sm opacity-70">Belum ada harga tersimpan untuk obat ini.</div>
                    <div class="badge badge-warning mt-3">BELUM ADA</div>
                @endif

                <div class="divider"></div>
                <div class="text-xs opacity-60">
                    Catatan: Harga dapat berubah sewaktu-waktu
                </div>
            </div>
        </div>

        <div class="card bg-base-100 shadow lg:col-span-2">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <h2 class="card-title">Riwayat Harga</h2>
                    <span class="badge badge-outline">{{ $medicine->prices->count() }} periode</span>
                </div>

                <div class="overflow-x-auto mt-2">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th class="text-right">Harga</th>
                                <th class="text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($medicine->prices as $p)
                                @php
                                    $isActive = ($activeId !== null) && ($p->id === $activeId);
                                @endphp
                                <tr>
                                    <td>
                                        <div class="font-semibold">
                                            {{ $p->start_date->format('d M Y') }}
                                            @if($p->end_date)
                                                — {{ $p->end_date->format('d M Y') }}
                                            @else
                                                —
                                            @endif
                                        </div>
                                        <div class="text-xs opacity-60 font-mono">{{ $p->id }}</div>
                                    </td>

                                    <td class="text-right font-semibold">
                                        Rp {{ number_format($p->unit_price, 0, ',', '.') }}
                                    </td>
                                    
                                    <td class="text-right">
                                        @if($isActive)
                                            <span class="badge badge-success">AKTIF</span>
                                        @else
                                            <span class="badge badge-ghost">NONAKTIF</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="text-sm opacity-70">Belum ada data harga. Klik <b>Sync dari API</b>.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
