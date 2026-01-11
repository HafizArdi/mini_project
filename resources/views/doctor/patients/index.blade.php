@extends('layouts.app')

@section('content')
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Pasien</h1>
      <p class="text-sm opacity-70">Kelola data pasien untuk pemeriksaan.</p>
    </div>

    <a class="btn btn-primary" href="{{ route('doctor.patients.create') }}">
      + Tambah Pasien
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success mb-4"><span>{{ session('success') }}</span></div>
  @endif

  <div class="card bg-base-100 shadow">
    <div class="card-body gap-4">
      <form class="flex flex-col sm:flex-row gap-2 sm:items-center">
        <input
          type="text"
          name="q"
          value="{{ $q }}"
          class="input input-bordered w-full sm:max-w-md"
          placeholder="Cari: nama / nomor RM / hp…"
        />
        <div class="flex gap-2">
          <button class="btn btn-outline" type="submit">Cari</button>
          <a class="btn btn-ghost" href="{{ route('doctor.patients.index') }}">Reset</a>
        </div>
      </form>

      <div class="overflow-x-auto">
        <table class="table table-zebra">
          <thead>
            <tr>
              <th>Nomor RM</th>
              <th>Nama</th>
              <th>JK</th>
              <th>Tgl Lahir</th>
              <th>HP</th>
              <th class="text-right">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($patients as $p)
              <tr>
                <td class="font-mono font-semibold">{{ $p->medical_record_no }}</td>
                <td class="font-semibold">{{ $p->name }}</td>
                <td class="uppercase text-sm opacity-80">
                  {{ $p->gender === 'male' ? 'L' : ($p->gender === 'female' ? 'P' : '-') }}
                </td>
                <td class="text-sm opacity-80">
                  {{ $p->date_of_birth?->format('d M Y') ?? '-' }}
                </td>
                <td class="text-sm opacity-80">{{ $p->phone ?? '-' }}</td>
                <td class="text-right whitespace-nowrap">
                  <div class="flex justify-end gap-2">
                    <a class="btn btn-sm btn-outline" href="{{ route('doctor.patients.edit', $p) }}">Edit</a>

                    <form method="POST" action="{{ route('doctor.patients.destroy', $p) }}"
                          onsubmit="return confirm('Hapus pasien ini?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-error btn-outline" type="submit">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6">
                  <div class="text-sm opacity-70">Data pasien belum ada.</div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div>{{ $patients->links() }}</div>
    </div>
  </div>
@endsection
