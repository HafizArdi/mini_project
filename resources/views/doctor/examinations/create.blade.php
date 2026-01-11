@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-semibold mb-4">Tambah Pemeriksaan</h1>
    @include('doctor.examinations._form', [
        'action' => route('doctor.examinations.store'),
        'method' => 'POST',
        'exam' => null,
        'patients' => $patients,
    ])
@endsection
