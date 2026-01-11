@extends('layouts.app')

@section('content')
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Daftar Obat</h1>
      <p class="text-sm opacity-70">Klik Sync untuk update daftar obat & harga.</p>
    </div>

    <form method="POST" action="{{ route('medicines.sync') }}">
      @csrf
      <button class="btn btn-primary">🔄 Sync Data</button>
    </form>
  </div>

  @if(session('success'))
    <div class="alert alert-success mb-4"><span>{{ session('success') }}</span></div>
  @endif

  <div class="card bg-base-100 shadow">
    <div class="card-body">
      <form class="flex gap-2 mb-4" method="GET" action="{{ route('medicines.index') }}">
        <input class="input input-bordered w-full" name="q" placeholder="Cari obat..." value="{{ $q }}">
        <button class="btn btn-outline">Cari</button>
      </form>

      <div class="overflow-x-auto">
        <table class="table">
          <thead>
            <tr>
              <th>Nama Obat</th>
              <th class="w-[260px]">Terakhir Sync</th>
              <th class="w-[160px] text-right">Harga Aktif*</th>
              <th class="w-[120px] text-right">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($medicines as $m)
              @php
                // harga aktif (end_date null OR end_date >= today) dan start_date <= today
                $active = $m->prices()
                  ->whereDate('start_date', '<=', today())
                  ->where(function($q){
                      $q->whereNull('end_date')->orWhereDate('end_date','>=', today());
                  })
                  ->orderByDesc('start_date')
                  ->first();
              @endphp
              <tr>
                <td>
                  <div class="font-semibold">{{ $m->name }}</div>
                  <div class="text-xs opacity-60 font-mono">{{ $m->id }}</div>
                </td>
                
                <td class="text-sm">
                  {{ $m->synced_at?->format('d M Y H:i') ?? '-' }}
                </td>

                <td class="text-right font-semibold">
                  {{ $active ? number_format($active->unit_price, 0, ',', '.') : '-' }}
                </td>

                <td class="text-right">
                    <a class="btn btn-sm btn-outline" href="{{ route('medicines.show', $m) }}">Detail</a>
                </td>

              </tr>
            @empty
              <tr>
                <td colspan="3">
                  <div class="text-sm opacity-70">Belum ada data. Klik <b>Sync dari API</b>.</div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-4">{{ $medicines->links() }}</div>

      <div class="text-xs opacity-60 mt-3">
        * Harga aktif dihitung berdasarkan tanggal hari ini (sementara). Nanti saat resep, harga ditentukan berdasarkan <b>waktu pemeriksaan (examined_at)</b>.
      </div>
    </div>
  </div>
@endsection
