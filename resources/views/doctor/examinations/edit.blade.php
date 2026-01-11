@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-semibold">Edit Pemeriksaan</h1>

        @if($exam->prescription?->status?->value === 'served')
        <span class="badge badge-success">RESEP SUDAH DILAYANI — TIDAK BISA EDIT</span>
        @else
        <span class="badge badge-warning">DRAFT</span>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4"><span>{{ session('success') }}</span></div>
    @endif

    @include('doctor.examinations._form', [
        'action' => route('doctor.examinations.update', $exam),
        'method' => 'PUT',
        'exam' => $exam,
        'patients' => $patients,
    ])
@endsection
