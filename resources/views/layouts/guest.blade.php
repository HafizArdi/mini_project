<!doctype html>
<html lang="id" data-theme="corporate">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>{{ config('app.name', 'RS Mini Project') }}</title>
	@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen">
	<div class="min-h-screen grid lg:grid-cols-2">
		<div class="hidden lg:flex items-center justify-center p-10 bg-base-200">
			<div class="max-w-md">
				<div class="flex items-center gap-3 mb-6">
					<div class="avatar placeholder">
						<div class="bg-primary text-primary-content rounded-full w-12 h-12 flex items-center justify-center">
						<span class="text-xl font-bold leading-none tracking-wide">RS</span>
						</div>
					</div>

					<div>
						<p class="text-lg font-semibold">RS Mini Project</p>
						<p class="text-sm opacity-70">Sistem Informasi Rumah Sakit</p>
					</div>
				</div>

				<h1 class="text-4xl font-bold leading-tight">
					Kelola operasional rumah sakit dengan cepat & rapi
				</h1>

				<p class="mt-4 opacity-80">
					Login untuk masuk ke dashboard.
				</p>

				<div class="mt-8 grid sm:grid-cols-2 gap-3">
					<div class="flex items-start gap-3 rounded-2xl bg-base-100 border border-base-200 p-4 hover:shadow transition">
						<div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/10 text-primary">
							<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
								<path d="M12 2a7 7 0 00-7 7v3.586l-1.707 1.707A1 1 0 004 16h16a1 1 0 00.707-1.707L19 12.586V9a7 7 0 00-7-7zm0 20a3 3 0 003-3H9a3 3 0 003 3z"/>
							</svg>
						</div>
						<div>
							<p class="font-semibold">Aman</p>
							<p class="text-sm opacity-70">Session auth, CSRF, & throttle login.</p>
						</div>
					</div>

					<div class="flex items-start gap-3 rounded-2xl bg-base-100 border border-base-200 p-4 hover:shadow transition">
						<div class="flex h-10 w-10 items-center justify-center rounded-xl bg-secondary/10 text-secondary">
							<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
								<path d="M13 2L3 14h7l-1 8 10-12h-7l1-8z"/>
							</svg>
						</div>

						<div>
							<p class="font-semibold">Cepat</p>
							<p class="text-sm opacity-70">UI DaisyUI clean, siap dipakai.</p>
						</div>
					</div>

					<div class="flex items-start gap-3 rounded-2xl bg-base-100 border border-base-200 p-4 hover:shadow transition">
						<div class="flex h-10 w-10 items-center justify-center rounded-xl bg-accent/10 text-accent">
							<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
								<path d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm4 2h8v2H8V8zm0 4h8v2H8v-2z"/>
							</svg>
						</div>

						<div>
							<p class="font-semibold">Rapi</p>
							<p class="text-sm opacity-70">Layout terpisah: guest & app.</p>
						</div>
					</div>

					<div class="flex items-start gap-3 rounded-2xl bg-base-100 border border-base-200 p-4 hover:shadow transition">
						<div class="flex h-10 w-10 items-center justify-center rounded-xl bg-info/10 text-info">
							<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
								<path d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 5v6h5v2h-7V7h2z"/>
							</svg>
						</div>

						<div>
							<p class="font-semibold">Siap scale</p>
							<p class="text-sm opacity-70">Mudah tambah role & module RS.</p>
						</div>
					</div>
				</div>


				<div class="mt-8">
					<div class="alert">
						<span class="text-sm">
						Author: Hafiz Ardi Hidayat
						</span>
					</div>
				</div>
			</div>
		</div>

		<div class="flex items-center justify-center p-6 bg-base-100">
			<div class="w-full max-w-md">
				@yield('content')
				<p class="mt-6 text-center text-xs opacity-60">
				© {{ date('Y') }} {{ config('app.name', 'RS Mini') }}
				</p>
			</div>
		</div>
	</div>
</body>
</html>
