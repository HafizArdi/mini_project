@php
  $value = fn(string $key, $default = '') => old($key, $default);
@endphp

<div class="grid lg:grid-cols-12 gap-4">

  <!-- LEFT: Identitas -->
  <div class="lg:col-span-7 space-y-4">
    <div class="card bg-base-200/40">
      <div class="card-body p-4">
        <div class="flex items-center justify-between mb-2">
          <h3 class="font-semibold">Identitas</h3>
          <span class="text-xs opacity-60">Wajib: Nomor RM, Nama</span>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
          <label class="form-control">
            <span class="label-text font-semibold">Nomor RM</span>
            <input
              class="input input-bordered w-full"
              name="medical_record_no"
              value="{{ $value('medical_record_no', $patient->medical_record_no ?? '') }}"
              placeholder="MR001"
              required
            >
            @error('medical_record_no') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
          </label>

          <label class="form-control">
            <span class="label-text font-semibold">Nama Pasien</span>
            <input
              class="input input-bordered w-full"
              name="name"
              value="{{ $value('name', $patient->name ?? '') }}"
              placeholder="Nama lengkap"
              required
            >
            @error('name') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
          </label>

          <label class="form-control">
            <span class="label-text font-semibold">Jenis Kelamin</span>
            @php $g = $value('gender', $patient->gender ?? ''); @endphp
            <select class="select select-bordered w-full" name="gender">
              <option value="" {{ $g==='' ? 'selected' : '' }}>- Pilih -</option>
              <option value="M" {{ $g==='M' ? 'selected' : '' }}>Laki-laki</option>
              <option value="F" {{ $g==='F' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('gender') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
          </label>

          <label class="form-control">
            <span class="label-text font-semibold">Tanggal Lahir</span>
            <input
              class="input input-bordered w-full"
              type="date"
              name="date_of_birth"
              value="{{ $value('date_of_birth', optional($patient->date_of_birth ?? null)?->format('Y-m-d')) }}"
            >
            @error('date_of_birth') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
          </label>
        </div>
      </div>
    </div>
  </div>

  <!-- RIGHT: Kontak -->
  <div class="lg:col-span-5 space-y-4">
    <div class="card bg-base-200/40">
      <div class="card-body p-4">
        <div class="flex items-center justify-between mb-2">
          <h3 class="font-semibold">Kontak</h3>
          <span class="text-xs opacity-60">Opsional</span>
        </div>

        <div class="grid gap-4">
          <label class="form-control">
            <span class="label-text font-semibold">No. HP</span>
            <input
              class="input input-bordered w-full"
              name="phone"
              value="{{ $value('phone', $patient->phone ?? '') }}"
              placeholder="08xxxx"
            >
            @error('phone') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
          </label>

          <label class="form-control">
            <span class="label-text font-semibold">Email</span>
            <input
              class="input input-bordered w-full"
              type="email"
              name="email"
              value="{{ $value('email', $patient->email ?? '') }}"
              placeholder="opsional"
            >
            @error('email') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
          </label>

          <label class="form-control">
            <span class="label-text font-semibold">Alamat</span>
            <textarea
              class="textarea textarea-bordered w-full"
              name="address"
              rows="4"
              placeholder="opsional"
            >{{ $value('address', $patient->address ?? '') }}</textarea>
            @error('address') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
          </label>
        </div>
      </div>
    </div>
  </div>

</div>
