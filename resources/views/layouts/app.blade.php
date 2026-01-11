<!doctype html>
<html lang="id" data-theme="corporate">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name', 'RS Mini') }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-base-200">
  {{-- Topbar --}}
  <div class="sticky top-0 z-50 bg-base-100/90 backdrop-blur border-b border-base-200">
    <div class="max-w-6xl mx-auto px-4">
      <div class="navbar px-0">
        {{-- Left --}}
        <div class="navbar-start gap-2">
          <a href="{{ route('dashboard') }}" class="btn btn-ghost px-2">
            <div class="avatar placeholder">
              <div class="bg-primary text-primary-content rounded-xl w-10 h-10 flex items-center justify-center">
                <span class="font-bold leading-none">RS</span>
              </div>
            </div>
            <div class="ml-3 text-left">
              <div class="font-semibold leading-tight">RS Mini</div>
              <div class="text-xs opacity-60 leading-tight hidden sm:block">Dashboard</div>
            </div>
          </a>
        </div>

        {{-- Center (optional search) --}}
        <div class="navbar-center hidden md:flex">
          <div class="form-control">
            <label class="input input-bordered flex items-center gap-2 w-80">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-60" viewBox="0 0 24 24" fill="currentColor">
                <path d="M10 2a8 8 0 105.293 14.293l4.707 4.707 1.414-1.414-4.707-4.707A8 8 0 0010 2zm0 2a6 6 0 110 12 6 6 0 010-12z"/>
              </svg>
              <input type="text" class="grow text-sm" placeholder="Cari pasien / dokter / poli (soon)" disabled />
              <span class="badge badge-ghost badge-sm">Soon</span>
            </label>
          </div>
        </div>

        {{-- Right --}}
        <div class="navbar-end gap-2">
          {{-- Theme indicator / status --}}
          <div class="hidden sm:flex items-center gap-2">
            <span class="badge badge-outline">Online</span>
          </div>

          {{-- User dropdown --}}
          <div class="dropdown dropdown-end">
            <label tabindex="0" class="btn btn-ghost rounded-full px-2">
              <div class="avatar placeholder">
                <div class="bg-base-200 text-base-content rounded-full w-10 h-10 flex items-center justify-center">
                  <span class="font-semibold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                  </span>
                </div>
              </div>

              <div class="ml-2 hidden sm:block text-left">
                <div class="text-sm font-semibold leading-tight">
                  {{ auth()->user()->name ?? 'User' }}
                </div>
                <div class="text-xs opacity-60 leading-tight">
                  Administrator
                </div>
              </div>

              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-60 ml-2 hidden sm:block" viewBox="0 0 24 24" fill="currentColor">
                <path d="M7 10l5 5 5-5H7z"/>
              </svg>
            </label>

            <ul tabindex="0" class="dropdown-content z-[1] menu p-2 shadow bg-base-100 rounded-box w-56 border border-base-200">
              <li class="menu-title"><span>Akun</span></li>
              <li>
                <a class="gap-2">
                  <span class="badge badge-primary badge-sm">RS</span>
                  Profil (soon)
                </a>
              </li>
              <li>
                <a class="gap-2">
                  <span class="badge badge-ghost badge-sm">⚙️</span>
                  Pengaturan (soon)
                </a>
              </li>
              <li><div class="divider my-1"></div></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="text-error gap-2">
                    <span class="badge badge-error badge-sm text-white">⎋</span>
                    Logout
                  </button>
                </form>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Page --}}
  <main class="max-w-6xl mx-auto p-4 lg:p-6">
    @yield('content')
  </main>
</body>
</html>
