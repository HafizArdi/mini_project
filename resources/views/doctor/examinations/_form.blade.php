@php
  $isServed = ($exam?->prescription?->status?->value ?? 'draft') === 'served';
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-4">
  @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <div>
                <div class="font-semibold mb-1">Validasi gagal:</div>
                <ul class="list-disc ml-5">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="grid lg:grid-cols-2 gap-4">
        <div class="card bg-base-100 shadow">
            <div class="card-body">
                <h2 class="card-title">Data Pemeriksaan</h2>

                <label class="form-control">
                    <span class="label-text">Pasien</span>
                    <select class="select select-bordered" name="patient_id" {{ $exam ? 'disabled' : '' }}>
                        <option value="">Pilih pasien</option>
                        @foreach($patients as $p)
                        <option value="{{ $p->id }}"
                            {{ (old('patient_id') ?? $exam?->patient_id) == $p->id ? 'selected' : '' }}>
                            {{ $p->name }} — MR: {{ $p->medical_record_no }}
                        </option>
                        @endforeach
                    </select>
                    
                    @if($exam)
                        <input type="hidden" name="patient_id" value="{{ $exam->patient_id }}">
                    @endif
                </label>

                <label class="form-control mt-3">
                    <span class="label-text">Waktu Pemeriksaan</span>
                    <input class="input input-bordered" type="datetime-local" name="examined_at"
                        value="{{ old('examined_at') ?? ($exam?->examined_at?->format('Y-m-d\\TH:i') ?? now()->format('Y-m-d\\TH:i')) }}"
                        {{ $isServed ? 'disabled' : '' }}
                    />
                </label>

                <label class="form-control mt-3">
                    <span class="label-text">Catatan Dokter</span>
                    <textarea class="textarea textarea-bordered min-h-28" name="doctor_note" {{ $isServed ? 'disabled' : '' }}>{{ old('doctor_note') ?? $exam?->doctor_note }}</textarea>
                </label>

                <label class="form-control mt-3">
                    <span class="label-text">Upload Berkas (pdf/jpg/png, max 5MB, bisa banyak)</span>
                    <input class="file-input file-input-bordered w-full" type="file" name="attachments[]" multiple {{ $isServed ? 'disabled' : '' }}>
                    @if($exam && $exam->attachments->count())
                        <div class="mt-3 space-y-1">
                            <div class="text-sm font-semibold">Berkas tersimpan:</div>
                            @foreach($exam->attachments as $a)
                                <a class="link link-primary text-sm" href="{{ asset('storage/'.$a->path) }}" target="_blank">
                                {{ $a->original_name }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </label>
            </div>
        </div>

        <div class="card bg-base-100 shadow">
            <div class="card-body">
                <h2 class="card-title">Tanda Vital</h2>

                <div class="grid grid-cols-2 gap-3">
                    <label class="form-control">
                        <span class="label-text">Tinggi (cm)</span>
                        <input class="input input-bordered" name="height_cm" type="number" value="{{ old('height_cm') ?? $exam?->height_cm }}" {{ $isServed ? 'disabled' : '' }}>
                    </label>
                        
                    <label class="form-control">
                        <span class="label-text">Berat (kg)</span>
                        <input class="input input-bordered" name="weight_kg" type="number" value="{{ old('weight_kg') ?? $exam?->weight_kg }}" {{ $isServed ? 'disabled' : '' }}>
                    </label>

                    <label class="form-control">
                        <span class="label-text">Systole</span>
                        <input class="input input-bordered" name="systole" type="number" value="{{ old('systole') ?? $exam?->systole }}" {{ $isServed ? 'disabled' : '' }}>
                    </label>

                    <label class="form-control">
                        <span class="label-text">Diastole</span>
                        <input class="input input-bordered" name="diastole" type="number" value="{{ old('diastole') ?? $exam?->diastole }}" {{ $isServed ? 'disabled' : '' }}>
                    </label>

                    <label class="form-control">
                        <span class="label-text">Heart Rate</span>
                        <input class="input input-bordered" name="heart_rate" type="number" value="{{ old('heart_rate') ?? $exam?->heart_rate }}" {{ $isServed ? 'disabled' : '' }}>
                    </label>
                        
                    <label class="form-control">
                        <span class="label-text">Respiration Rate</span>
                        <input class="input input-bordered" name="respiration_rate" type="number" value="{{ old('respiration_rate') ?? $exam?->respiration_rate }}" {{ $isServed ? 'disabled' : '' }}>
                    </label>

                    <label class="form-control">
                        <span class="label-text">Suhu (°C)</span>
                        <input class="input input-bordered" name="temperature_c" type="number" step="0.1" value="{{ old('temperature_c') ?? $exam?->temperature_c }}" {{ $isServed ? 'disabled' : '' }}>
                    </label>

                    <label class="form-control">
                        <span class="label-text">SpO2 (%)</span>
                        <input class="input input-bordered" name="oxygen_saturation" type="number" value="{{ old('oxygen_saturation') ?? $exam?->oxygen_saturation }}" {{ $isServed ? 'disabled' : '' }}>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="card bg-base-100 shadow">
        <div class="card-body">
            <div class="flex items-center justify-between">
                <h2 class="card-title">Resep Obat</h2>
                @if($isServed)
                    <span class="badge badge-success">Sudah dilayani apoteker</span>
                @endif
            </div>

            <div id="items" class="space-y-3">
              @php
                $oldItems = old('items');
                $items = $oldItems ?? (
                    $exam?->prescription?->items?->map(fn($i)=>[
                    'medicine_id' => $i->medicine_id,
                    'qty' => $i->qty,
                    'unit' => $i->unit,
                    'instruction' => $i->instruction,
                    'unit_price' => $i->unit_price,
                    ])->toArray()
                    ?? [['medicine_id'=>'','qty'=>1,'unit'=>'pcs','instruction'=>'','unit_price'=>'']]
                );
            @endphp


                @foreach($items as $idx => $it)
                    <div class="grid lg:grid-cols-12 gap-2 items-end border border-base-200 rounded-xl p-3">
                        <div class="lg:col-span-4">
                            <label class="form-control">
                                <span class="label-text">Nama Obat</span>
                                <select class="select select-bordered medicine-select"
                                    name="items[{{ $idx }}][medicine_id]"
                                    data-idx="{{ $idx }}"
                                    {{ $isServed ? 'disabled' : '' }}>

                                    <option value="">Pilih obat...</option>
                                        @foreach($medicines as $med)
                                        <option value="{{ $med->id }}"
                                            {{ (string)($it['medicine_id'] ?? '') === (string)$med->id ? 'selected' : '' }}>
                                            {{ $med->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="form-control">
                            <span class="label-text">Harga (Rp)</span>
                            <input class="input input-bordered text-right price-input"
                                    name="items[{{ $idx }}][unit_price_display]"
                                    value="{{ $it['unit_price'] ?? '' }}"
                                    readonly>
                            </label>
                        </div>

                        <div class="lg:col-span-2">
                            <label class="form-control">
                            <span class="label-text">Qty</span>
                            <input class="input input-bordered qty-input"
                                    type="number"
                                    name="items[{{ $idx }}][qty]"
                                    value="{{ $it['qty'] ?? 1 }}"
                                    {{ $isServed ? 'disabled' : '' }}>
                            </label>
                        </div>

                        <div class="lg:col-span-1">
                            <label class="form-control">
                            <span class="label-text">Unit</span>
                            <input class="input input-bordered"
                                    name="items[{{ $idx }}][unit]"
                                    value="{{ $it['unit'] ?? 'pcs' }}"
                                    {{ $isServed ? 'disabled' : '' }}>
                            </label>
                        </div>

                        <div class="lg:col-span-3">
                            <label class="form-control">
                            <span class="label-text">Aturan Pakai</span>
                            <input class="input input-bordered"
                                    name="items[{{ $idx }}][instruction]"
                                    value="{{ $it['instruction'] ?? '' }}"
                                    {{ $isServed ? 'disabled' : '' }}>
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>

            @unless($isServed)
                <button type="button" class="btn btn-outline mt-3" onclick="addItem()">+ Tambah Obat</button>
            @endunless
        </div>
    </div>

    <div class="flex justify-end gap-2">
        <a href="{{ route('doctor.examinations.index') }}" class="btn btn-ghost">Kembali</a>
        <button class="btn btn-primary" type="submit" {{ $isServed ? 'disabled' : '' }}>
            Simpan
        </button>
    </div>
</form>

@unless($isServed)
<script>
  const MEDICINES = @json($medicines->map(fn($m)=>['id'=>$m->id,'name'=>$m->name])->values());
  const UNIT_PRICE_ENDPOINT = "{{ route('medicines.unit_price', ['medicine' => '___ID___']) }}";

  function escapeHtml(str) {
    return String(str ?? '')
      .replaceAll('&','&amp;')
      .replaceAll('<','&lt;')
      .replaceAll('>','&gt;')
      .replaceAll('"','&quot;')
      .replaceAll("'","&#039;");
  }

  function getExaminedAtValue() {
    const el = document.querySelector('input[name="examined_at"]');
    return el ? el.value : null; // datetime-local: YYYY-MM-DDTHH:mm
  }

  async function fetchUnitPrice(medicineId, examinedAt) {
    if (!medicineId) return null;

    const url = new URL(UNIT_PRICE_ENDPOINT.replace('___ID___', medicineId), window.location.origin);
    if (examinedAt) url.searchParams.set('at', examinedAt);

    const res = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
    if (!res.ok) return null;

    const data = await res.json();
    return data.unit_price ?? null;
  }

  async function updateRowPrice(rowEl) {
    const select = rowEl.querySelector('.medicine-select');
    const priceInput = rowEl.querySelector('.price-input');

    if (!select || !priceInput) return;

    const unitPrice = await fetchUnitPrice(select.value, getExaminedAtValue());
    priceInput.value = (unitPrice !== null) ? unitPrice : '';
  }

  function buildMedicineOptions(selectedId = '') {
    let html = `<option value="">Pilih obat...</option>`;
    for (const m of MEDICINES) {
      const selected = String(selectedId) === String(m.id) ? 'selected' : '';
      html += `<option value="${escapeHtml(m.id)}" ${selected}>${escapeHtml(m.name)}</option>`;
    }
    return html;
  }

  function bindRow(rowEl) {
    const select = rowEl.querySelector('.medicine-select');
    if (select) {
      select.addEventListener('change', () => updateRowPrice(rowEl));
    }
  }

  function addItem() {
    const container = document.getElementById('items');
    const idx = container.children.length;

    const row = document.createElement('div');
    row.className = 'grid lg:grid-cols-12 gap-2 items-end border border-base-200 rounded-xl p-3';

    row.innerHTML = `
      <div class="lg:col-span-4">
        <label class="form-control">
          <span class="label-text">Nama Obat</span>
          <select class="select select-bordered medicine-select" name="items[${idx}][medicine_id]">
            ${buildMedicineOptions('')}
          </select>
        </label>
      </div>

      <div class="lg:col-span-2">
        <label class="form-control">
          <span class="label-text">Harga (Rp)</span>
          <input class="input input-bordered text-right price-input" name="items[${idx}][unit_price_display]" value="" readonly>
        </label>
      </div>

      <div class="lg:col-span-2">
        <label class="form-control">
          <span class="label-text">Qty</span>
          <input class="input input-bordered" type="number" name="items[${idx}][qty]" value="1" min="1">
        </label>
      </div>

      <div class="lg:col-span-1">
        <label class="form-control">
          <span class="label-text">Unit</span>
          <input class="input input-bordered" name="items[${idx}][unit]" value="pcs">
        </label>
      </div>

      <div class="lg:col-span-3">
        <label class="form-control">
          <span class="label-text">Aturan Pakai</span>
          <input class="input input-bordered" name="items[${idx}][instruction]" value="">
        </label>
      </div>
    `;

    container.appendChild(row);
    bindRow(row);
  }

  // expose ke onclick
  window.addItem = addItem;

  // bind rows yang sudah ada (row pertama, atau edit page)
  document.querySelectorAll('#items > div').forEach((row) => {
    bindRow(row);
    updateRowPrice(row);
  });

  // kalau examined_at berubah → refresh semua harga
  const examinedAtEl = document.querySelector('input[name="examined_at"]');
  if (examinedAtEl) {
    examinedAtEl.addEventListener('change', () => {
      document.querySelectorAll('#items > div').forEach((row) => updateRowPrice(row));
    });
  }
</script>
@endunless


