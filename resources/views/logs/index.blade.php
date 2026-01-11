@extends('layouts.app')

@section('content')
  <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Log Aktivitas</h1>
      <p class="text-sm opacity-70">Semua perubahan data (create/update/delete) tercatat di sini.</p>
    </div>
  </div>

  <div class="card bg-base-100 shadow">
    <div class="card-body gap-4">
      <form class="grid md:grid-cols-12 gap-2 items-end">
        <div class="md:col-span-5">
          <label class="form-control">
            <span class="label-text font-semibold">Cari</span>
            <input class="input input-bordered w-full" name="q" value="{{ $q }}" placeholder="model / subject id / url..." />
          </label>
        </div>

        <div class="md:col-span-3">
          <label class="form-control">
            <span class="label-text font-semibold">Aksi</span>
            <select class="select select-bordered w-full" name="action">
              <option value="" {{ $action==='' ? 'selected' : '' }}>Semua</option>
              <option value="created" {{ $action==='created' ? 'selected' : '' }}>created</option>
              <option value="updated" {{ $action==='updated' ? 'selected' : '' }}>updated</option>
              <option value="deleted" {{ $action==='deleted' ? 'selected' : '' }}>deleted</option>
              <option value="restored" {{ $action==='restored' ? 'selected' : '' }}>restored</option>
            </select>
          </label>
        </div>

        <div class="md:col-span-2">
          <label class="form-control">
            <span class="label-text font-semibold">Scope</span>
            <select class="select select-bordered w-full" name="mine">
              <option value="1" {{ $mine==='1' ? 'selected' : '' }}>Saya</option>
              <option value="0" {{ $mine==='0' ? 'selected' : '' }}>Semua</option>
            </select>
          </label>
        </div>

        <div class="md:col-span-2 flex gap-2">
          <button class="btn btn-outline w-full" type="submit">Filter</button>
          <a class="btn btn-ghost w-full" href="{{ route('logs.index') }}">Reset</a>
        </div>
      </form>

      <div class="overflow-x-auto">
        <table class="table table-zebra">
          <thead>
            <tr>
              <th>Waktu</th>
              <th>User</th>
              <th>Aksi</th>
              <th>Object</th>
              <th>Subject ID</th>
              <th>URL</th>
              <th class="text-right">Detail</th>
            </tr>
          </thead>
          <tbody>
            @forelse($logs as $log)
              <tr class="align-top">
                <td class="whitespace-nowrap">
                  <div class="font-semibold">{{ $log->created_at->format('d M Y') }}</div>
                  <div class="text-sm opacity-70">{{ $log->created_at->format('H:i:s') }}</div>
                </td>

                <td class="whitespace-nowrap">
                  <div class="font-semibold">{{ $log->user?->name ?? '-' }}</div>
                  <div class="text-xs opacity-60">{{ $log->user?->email ?? '' }}</div>
                </td>

                <td>
                  @php
                    $badge = match($log->action) {
                      'created' => 'badge-success',
                      'updated' => 'badge-info',
                      'deleted' => 'badge-error',
                      'restored' => 'badge-warning',
                      default => 'badge-ghost',
                    };
                  @endphp
                  <span class="badge {{ $badge }}">{{ $log->action }}</span>
                </td>

                <td class="text-sm">
                  {{ class_basename($log->subject_type) }}
                </td>

                <td class="font-mono text-sm whitespace-nowrap">
                  {{ $log->subject_id }}
                </td>

                <td class="text-xs opacity-70 max-w-[360px]">
                  <div class="truncate">{{ $log->url }}</div>
                  <div class="opacity-60">{{ $log->ip }}</div>
                </td>

                <td class="text-right">
                  <details class="dropdown dropdown-end">
                    <summary class="btn btn-sm btn-outline">Lihat</summary>
                    <div class="dropdown-content z-[1] p-3 shadow bg-base-100 rounded-box w-[520px] border border-base-200">
                      <div class="text-sm font-semibold mb-2">Old → New</div>
                      <div class="grid grid-cols-2 gap-3 text-xs">
                        <div>
                          <div class="font-semibold mb-1">Old</div>
                          <pre class="bg-base-200 p-2 rounded overflow-auto">{{ json_encode($log->old_values, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                        <div>
                          <div class="font-semibold mb-1">New</div>
                          <pre class="bg-base-200 p-2 rounded overflow-auto">{{ json_encode($log->new_values, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                      </div>
                    </div>
                  </details>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7">
                  <div class="text-sm opacity-70">Belum ada log.</div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div>{{ $logs->links() }}</div>
    </div>
  </div>
@endsection
