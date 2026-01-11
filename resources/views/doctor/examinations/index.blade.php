@extends('layouts.app')

@section('content')
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-semibold">Pemeriksaan Saya</h1>
    <a href="{{ route('doctor.examinations.create') }}" class="btn btn-primary">+ Pemeriksaan</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success mb-4"><span>{{ session('success') }}</span></div>
  @endif

  <div class="card bg-base-100 shadow">
    <div class="card-body">
      <div class="overflow-x-auto">
        <table class="table">
          <thead>
            <tr>
              <th>Waktu</th>
              <th>Pasien</th>
              <th>Status Resep</th>
              <th class="text-right">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($exams as $exam)
              <tr>
                <td>{{ $exam->examined_at?->format('d M Y H:i') }}</td>
                <td>
                  <div class="font-semibold">{{ $exam->patient->name }}</div>
                  <div class="text-xs opacity-60">MR: {{ $exam->patient->medical_record_no }}</div>
                </td>
                <td>
                  @php($st = $exam->prescription?->status?->value ?? 'draft')
                  <span class="badge {{ $st === 'served' ? 'badge-success' : 'badge-warning' }}">
                    {{ strtoupper($st) }}
                  </span>
                </td>

                @php ($status = $exam->prescription?->status?->value ?? 'draft')

<td class="text-right">
  <div class="flex justify-end gap-2">
   <a class="btn btn-sm btn-outline" href="{{ route('doctor.examinations.edit', $exam) }}">Detail / Edit</a>

    @if($status === 'draft')
      <form method="POST" action="{{ route('doctor.examinations.release', $exam) }}"
            onsubmit="return confirm('Release resep ini? Setelah release, dokter tidak bisa mengubah resep lagi.')">
        @csrf
        <button class="btn btn-sm btn-primary" type="submit">
          Release
        </button>
      </form>
    @else
      <button class="btn btn-sm btn-disabled" type="button">
        Release
      </button>
    @endif
  </div>
</td>

              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-4">{{ $exams->links() }}</div>
    </div>
  </div>
@endsection
