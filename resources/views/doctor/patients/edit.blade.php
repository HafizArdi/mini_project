
@extends('layouts.app')

@section('content')
  <div class="flex items-center justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Edit Pasien</h1>
      <p class="text-sm opacity-70">Perbarui data pasien.</p>
    </div>
    <a class="btn btn-ghost" href="{{ route('doctor.patients.index') }}">Kembali</a>
  </div>

  <div class="card bg-base-100 shadow">
    <div class="card-body">
      <form method="POST" action="{{ route('doctor.patients.update', $patient) }}" class="space-y-4">
        @csrf
        @method('PUT')

        @include('doctor.patients._form', ['patient' => $patient])

        <div class="flex justify-end gap-2">
          <a class="btn btn-ghost" href="{{ route('doctor.patients.index') }}">Batal</a>
          <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endsection
