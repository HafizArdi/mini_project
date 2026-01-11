@extends('layouts.app')

@section('content')
  <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between mb-5">
    <div>
      <div class="flex items-center gap-2">
        <div class="badge badge-outline">Dokter</div>
        <h1 class="text-2xl font-semibold leading-tight">Tambah Pasien</h1>
      </div>
      <p class="text-sm opacity-70 mt-1">
        Isi data pasien dengan benar. Field opsional boleh dikosongkan.
      </p>
    </div>

    <a class="btn btn-ghost" href="{{ route('doctor.patients.index') }}">Kembali</a>
  </div>

  <div class="card bg-base-100 shadow">
    <div class="card-body gap-6">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-base font-semibold">Identitas Pasien</h2>
          <p class="text-sm opacity-70">Nomor RM wajib unik.</p>
        </div>
        <div class="badge badge-ghost">Form</div>
      </div>

      <form method="POST" action="{{ route('doctor.patients.store') }}" class="space-y-6">
        @csrf

        @include('doctor.patients._form', ['patient' => null])

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2">
          <a class="btn btn-ghost" href="{{ route('doctor.patients.index') }}">Batal</a>
          <button class="btn btn-primary sm:min-w-[160px]" type="submit">
            Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection
