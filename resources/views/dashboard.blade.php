@extends('layouts.app')

@section('content')
	@php
		$user = auth()->user();
		$isDoctor = $user?->isDoctor();
		$isPharmacist = $user?->isPharmacist();
	@endphp

	<div class="grid gap-4 lg:grid-cols-3">
		<div class="card bg-base-100 shadow">
			<div class="card-body">
				<h3 class="card-title">{{ $metrics['title'] ?? 'Ringkasan' }}</h3>
				<p class="text-sm opacity-70">
				Ringkasan cepat yang relevan dengan role kamu.
				</p>

				<div class="stats stats-vertical sm:stats-horizontal bg-base-200 mt-3">
				@foreach(($metrics['items'] ?? []) as $m)
					<div class="stat">
						<div class="stat-title">{{ $m['label'] }}</div>
						<div class="stat-value">{{ $m['value'] }}</div>
						<div class="stat-desc">{{ $m['desc'] }}</div>
					</div>
				@endforeach
				</div>
			</div>
		</div>


		<div class="card bg-base-100 shadow lg:col-span-2">
			<div class="card-body">
				<div class="flex items-center justify-between">
					<h3 class="card-title">Menu Cepat</h3>
					<div class="badge badge-outline">
						{{ $isDoctor ? 'Dokter' : ($isPharmacist ? 'Apoteker' : 'User') }}
					</div>
				</div>

				<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 mt-2">
					@if($isDoctor)
						<a href="{{ route('doctor.examinations.index') }}" class="btn btn-outline justify-start">🩺 Pemeriksaan</a>
						<a href="{{ route('doctor.examinations.create') }}" class="btn btn-outline justify-start">➕ Input Pemeriksaan</a>
						<a href="{{ route('medicines.index') }}" class="btn btn-outline justify-start">💊 Daftar Obat</a>
						
						<a class="btn btn-outline justify-start" href="{{ route('doctor.patients.index') }}">
							👤 Pasien
						</a>

						<a class="btn btn-outline justify-start" href="{{ route('logs.index') }}">
							🧾 Log Aktivitas
						</a>

						<button class="btn btn-outline justify-start" disabled>🏥 Poli (soon)</button>
						<button class="btn btn-outline justify-start" disabled>📄 Rekam Medis (soon)</button>
					@elseif($isPharmacist)
						<a href="{{ route('pharmacy.prescriptions.index') }}" class="btn btn-outline justify-start">🧾 Antrian Resep</a>
						<a href="{{ route('medicines.index') }}" class="btn btn-outline justify-start">💊 Daftar Obat</a>
						<a class="btn btn-outline justify-start" href="{{ route('logs.index') }}">
						🧾 Log Aktivitas
						</a>
						<button class="btn btn-outline justify-start" disabled>💸 Harga Obat (soon)</button>
						<button class="btn btn-outline justify-start" disabled>🧾 Riwayat Layanan (soon)</button>
						<button class="btn btn-outline justify-start" disabled>👤 Pasien (soon)</button>
						<button class="btn btn-outline justify-start" disabled>📄 Laporan (soon)</button>
					@else
						<button class="btn btn-outline justify-start" disabled>Menu belum tersedia</button>
					@endif
				</div>

				<div class="alert mt-4">
					<span class="text-sm">
						Kamu sudah login sebagai <b>{{ $user->name }}</b>
						({{ $isDoctor ? 'Dokter' : ($isPharmacist ? 'Apoteker' : 'User') }}).
					</span>
				</div>
			</div>
		</div>
	</div>
@endsection
