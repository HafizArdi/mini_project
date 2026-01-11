@extends('layouts.app')

@section('content')
	<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
		<div>
			<h1 class="text-2xl font-semibold">Resep Apotek</h1>
			<p class="text-sm opacity-70">Kelola pembayaran resep dari dokter dan cetak resi.</p>
		</div>

		<div class="join">
			<a class="btn join-item {{ $tab==='waiting' ? 'btn-active' : '' }}" href="{{ route('pharmacy.prescriptions.index', ['tab'=>'waiting']) }}">
				Menunggu Pembayaran
			</a>
			<a class="btn join-item {{ $tab==='served' ? 'btn-active' : '' }}" href="{{ route('pharmacy.prescriptions.index', ['tab'=>'served']) }}">
				Sudah Dibayar
			</a>
		</div>
	</div>

	@if(session('success'))
		<div class="alert alert-success mb-4"><span>{{ session('success') }}</span></div>
	@endif

	<div class="card bg-base-100 shadow">
		<div class="card-body">
			<div class="overflow-x-auto">
				<table class="table table-zebra">
					<thead>
						<tr>
							<th>Waktu</th>
							<th>Pasien</th>
							<th>Dokter</th>
							<th>Item</th>
							<th class="text-right">Total</th>
							<th class="text-right">Aksi</th>
						</tr>
					</thead>

					<tbody>
						@forelse($prescriptions as $p)
							@php
								$items = $p->items;
								$total = $items->sum(fn($it)=> (int)$it->unit_price * (int)$it->qty);

								$firstItems = $items->take(2);
								$remaining = max(0, $items->count() - $firstItems->count());
							@endphp

							<tr class="align-top">
								<!-- WAKTU -->
								<td class="whitespace-nowrap">
									<div class="flex flex-col gap-1">
										<div class="font-semibold">
											{{ $p->examination->examined_at?->format('d M Y') }}
										</div>

										<div class="text-sm opacity-70">
											{{ $p->examination->examined_at?->format('H:i') }}
										</div>

										<div class="badge badge-ghost badge-sm w-fit mt-1">
											{{ $p->status === \App\Enums\PrescriptionStatus::Draft ? 'Menunggu' : 'Dibayar' }}
										</div>
									</div>
								</td>

								<!-- PASIEN -->
								<td>
									<div class="font-semibold leading-tight">{{ $p->examination->patient->name }}</div>
									<div class="text-xs opacity-60 mt-1">
										MR: <span class="font-mono">{{ $p->examination->patient->medical_record_no }}</span>
									</div>
								</td>

								<!-- DOKTER -->
								<td>
									<div class="font-semibold leading-tight">{{ $p->doctor->name }}</div>
									<div class="text-xs opacity-60 mt-1">Dokter</div>
								</td>

								<!-- ITEM -->
								<td class="min-w-[420px]">
									<div class="space-y-1">
										@forelse($firstItems as $it)
											<div class="flex items-start justify-between gap-3">
												<div class="min-w-0">
													<div class="font-medium truncate">
														{{ $it->drug_name ?? $it->medicine_id }}
													</div>

													<div class="text-xs opacity-70 mt-0.5">
														{{ $it->qty }} {{ $it->unit }}
														@if($it->instruction) — {{ $it->instruction }} @endif
													</div>
												</div>

												<div class="text-sm font-semibold whitespace-nowrap">
													Rp {{ number_format((int)$it->unit_price, 0, ',', '.') }}
												</div>
											</div>
										@empty
											<div class="text-sm opacity-70">Tidak ada item.</div>
										@endforelse

										@if($remaining > 0)
											<div class="text-xs opacity-60 mt-1">
												+{{ $remaining }} item lainnya
											</div>
										@endif
									</div>
								</td>

								<!-- TOTAL -->
								<td class="text-right whitespace-nowrap">
									<div class="font-bold">
										Rp {{ number_format($total, 0, ',', '.') }}
									</div>

									@if($p->paid_at)
										<div class="text-xs opacity-60 mt-1">
											Resi: <span class="font-mono">{{ $p->receipt_no }}</span>
										</div>
									@endif
								</td>

								<!-- AKSI -->
								<td class="text-right whitespace-nowrap">
									<div class="flex justify-end items-center gap-2">
										@if($p->status === \App\Enums\PrescriptionStatus::Released)
											<button
												class="btn btn-sm btn-primary"
												onclick="openPayModal('{{ $p->id }}', {{ $total }})"
											>
												Bayar
											</button>
										@else
											<a class="btn btn-sm btn-outline" href="{{ route('pharmacy.prescriptions.receipt', $p) }}">
												Cetak Resi
											</a>
										@endif
									</div>
								</td>
							</tr>

							@if($p->status === \App\Enums\PrescriptionStatus::Released)
								<dialog id="pay-{{ $p->id }}" class="modal">
									<div class="modal-box w-11/12 max-w-3xl p-0">
										<!-- HEADER -->
										<div class="px-6 py-4 border-b border-base-200">
											<div class="flex items-start justify-between gap-4">
												<div>
													<h3 class="text-lg font-bold leading-tight">Pembayaran Resep</h3>
													<p class="text-sm opacity-70 mt-1">
													Pasien: <b>{{ $p->examination->patient->name }}</b>
													<span class="opacity-60">—</span>
													MR: <span class="font-mono">{{ $p->examination->patient->medical_record_no }}</span>
													</p>
												</div>

												<button
													type="button"
													class="btn btn-sm btn-ghost"
													onclick="document.getElementById('pay-{{ $p->id }}').close()"
												>✕</button>
											</div>
										</div>

										<!-- BODY -->
										<div class="px-6 py-5">
											<div class="grid lg:grid-cols-12 gap-4 items-start">

												<!-- LEFT -->
												<div class="lg:col-span-4 space-y-3">
													<div class="card bg-base-200">
														<div class="card-body p-4">
															<div class="text-sm opacity-70">Total Tagihan</div>
															<div class="text-3xl font-extrabold tracking-tight">
															Rp {{ number_format($total, 0, ',', '.') }}
															</div>
															<div class="text-xs opacity-60 mt-2">
															Waktu periksa: {{ $p->examination->examined_at?->format('d M Y H:i') }}
															</div>
														</div>
													</div>

													<div class="alert alert-warning text-sm">
														<span>Cash harus minimal sebesar tagihan. Transfer tidak membutuhkan uang diterima.</span>
													</div>
												</div>

												<!-- RIGHT -->
												<div class="lg:col-span-8">
													<form
													method="POST"
													action="{{ route('pharmacy.prescriptions.pay', $p) }}"
													class="space-y-4"
													onsubmit="return validatePayForm('{{ $p->id }}')"
													>
														@csrf
														<input type="hidden" id="total-hidden-{{ $p->id }}" value="{{ $total }}">

														<div id="pay-error-{{ $p->id }}" class="alert alert-error hidden">
															<span id="pay-error-text-{{ $p->id }}"></span>
														</div>

														<div class="grid md:grid-cols-2 gap-3">
															<label class="form-control">
																<span class="label-text font-semibold">Metode Pembayaran</span>
																<select
																	class="select select-bordered w-full"
																	name="payment_method"
																	id="method-{{ $p->id }}"
																	onchange="toggleCash('{{ $p->id }}')"
																	required
																>
																	<option value="cash">Cash</option>
																	<option value="transfer">Transfer</option>
																</select>
																<span class="label-text-alt opacity-70">Transfer: uang diterima otomatis nonaktif.</span>
															</label>

															<label class="form-control">
																<span class="label-text font-semibold">Uang Diterima</span>
																<input
																	class="input input-bordered w-full"
																	type="number"
																	name="cash_received"
																	id="cash-{{ $p->id }}"
																	min="0"
																	inputmode="numeric"
																	placeholder="{{ $total }}"
																	oninput="calcChange('{{ $p->id }}')"
																>
																<span class="label-text-alt opacity-70">Isi hanya untuk cash.</span>
															</label>
														</div>

														<div class="grid md:grid-cols-2 gap-3">
															<div class="card bg-base-200">
																<div class="card-body p-4">
																	<div class="text-sm opacity-70">Kembalian</div>
																	<div class="text-2xl font-bold">
																	Rp <span id="change-text-{{ $p->id }}">0</span>
																	</div>
																	<div class="text-xs opacity-60 mt-1">Dihitung otomatis</div>
																</div>
															</div>

															<div class="card bg-base-200">
																<div class="card-body p-4">
																	<div class="text-sm opacity-70">Status</div>
																	<div class="text-2xl font-bold" id="status-text-{{ $p->id }}">Siap dibayar</div>
																	<div class="text-xs opacity-60 mt-1">Validasi final di server</div>
																</div>
															</div>
														</div>

														<div class="flex items-center justify-end gap-2 pt-2">
															<button
															type="button"
															class="btn btn-ghost"
															onclick="document.getElementById('pay-{{ $p->id }}').close()"
															>Batal</button>

															<button class="btn btn-primary min-w-[180px]" type="submit">
															Simpan Pembayaran
															</button>
														</div>
													</form>
												</div>
											</div>
										</div>
									</div>

									<form method="dialog" class="modal-backdrop">
										<button>close</button>
									</form>
								</dialog>
							@endif
						@empty
							<tr>
								<td colspan="6">
									<div class="text-sm opacity-70">Tidak ada data.</div>
								</td>
							</tr>
						@endforelse
					</tbody>

				</table>
			</div>

			<div class="mt-4">{{ $prescriptions->links() }}</div>
		</div>
	</div>
@endsection

<script>
	function formatRp(n) {
		const num = Number.isFinite(n) ? n : 0;
		return new Intl.NumberFormat('id-ID').format(num);
	}

	function showPayError(id, msg) {
		const box = document.getElementById(`pay-error-${id}`);
		const text = document.getElementById(`pay-error-text-${id}`);
		if (!box || !text) return;

		text.textContent = msg;
		box.classList.remove('hidden');
	}

	function clearPayError(id) {
		const box = document.getElementById(`pay-error-${id}`);
		if (!box) return;
		box.classList.add('hidden');
	}

	function openPayModal(id, total) {
		const modal = document.getElementById(`pay-${id}`);
		// console.log(modal);
		const totalHidden = document.getElementById(`total-hidden-${id}`);
		const cash = document.getElementById(`cash-${id}`);
		const method = document.getElementById(`method-${id}`);

		if (totalHidden) totalHidden.value = total;

		// default state
		if (method) method.value = 'cash';
		if (cash) cash.value = total;
		clearPayError(id);

		toggleCash(id);
		calcChange(id);

		modal?.showModal();
	}

	function toggleCash(id) {
		const method = document.getElementById(`method-${id}`);
		const cash = document.getElementById(`cash-${id}`);
		const status = document.getElementById(`status-text-${id}`);

		if (!method || !cash) return;

		if (method.value === 'transfer') {
				cash.disabled = true;
				cash.value = '';
				if (status) status.textContent = 'Transfer';
				clearPayError(id);

				const changeText = document.getElementById(`change-text-${id}`);
				if (changeText) changeText.textContent = '0';
				return;
		}


		cash.disabled = false;
		if (status) status.textContent = 'Cash';
		calcChange(id);
	}

	function calcChange(id) {
		const total = parseInt(document.getElementById(`total-hidden-${id}`)?.value || '0', 10);
		const cashVal = document.getElementById(`cash-${id}`)?.value ?? '';
		const cash = cashVal === '' ? 0 : parseInt(cashVal, 10);

		const change = cash - total;
		const changeText = document.getElementById(`change-text-${id}`);
		const status = document.getElementById(`status-text-${id}`);

		if (changeText) changeText.textContent = formatRp(Math.max(change, 0));

		// status hint
		if (status) {
				if (cashVal === '') status.textContent = 'Cash';
				else if (change < 0) status.textContent = 'Uang kurang';
				else status.textContent = 'Siap dibayar';
		}

		clearPayError(id);
	}

	function validatePayForm(id) {
		const method = document.getElementById(`method-${id}`)?.value;
		const total = parseInt(document.getElementById(`total-hidden-${id}`)?.value || '0', 10);
		const cashInput = document.getElementById(`cash-${id}`);

		clearPayError(id);

		if (method === 'transfer') {
			return true; // server tetap validasi
		}

		const cashVal = (cashInput?.value ?? '').trim();
		const cash = cashVal === '' ? 0 : parseInt(cashVal, 10);

		if (!cashVal) {
			showPayError(id, 'Uang diterima wajib diisi untuk pembayaran cash.');
			cashInput?.focus();
			return false;
		}

		if (cash < total) {
			showPayError(id, `Uang diterima kurang. Minimal Rp ${formatRp(total)}.`);
			cashInput?.focus();
			return false;
		}

		return true;
	}
</script>

