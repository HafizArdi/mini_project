@extends('layouts.guest')

@section('content')
	<div class="card bg-base-100 shadow-xl border border-base-200">
		<div class="card-body">
			<div class="flex items-center justify-between">
				<h2 class="card-title text-2xl">Login</h2>
				<span class="badge badge-primary">RS</span>
			</div>

			<p class="text-sm opacity-70">Masuk untuk mengakses dashboard.</p>

			@if ($errors->any())
				<div class="alert alert-error mt-4">
					<div class="text-sm">
						<div class="font-semibold mb-1">Gagal login</div>
						<ul class="list-disc ml-5">
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
						</ul>
					</div>
				</div>
			@endif

			<form class="mt-4 space-y-3" method="POST" action="{{ route('login.submit') }}">
				@csrf

				<div class="form-control">
					<label class="label"><span class="label-text">Email</span></label>
					<input type="email" name="email" value="{{ old('email') }}"
							class="input input-bordered w-full" placeholder="admin@rs.test" required autofocus />
				</div>

				<div class="form-control">
					<label class="label"><span class="label-text">Password</span></label>
					<input type="password" name="password"
							class="input input-bordered w-full" placeholder="••••••••" required />
					<label class="label"><span class="label-text-alt opacity-70">Minimal 6 karakter</span></label>
				</div>

				<div class="flex items-center justify-between">
					<label class="label cursor-pointer gap-2">
						<input type="checkbox" class="checkbox checkbox-primary checkbox-sm" name="remember" {{ old('remember') ? 'checked' : '' }}>
						<span class="label-text">Remember me</span>
					</label>
					<span class="text-xs opacity-60">Throttle: 5x/menit</span>
				</div>

				<button class="btn btn-primary w-full">Masuk</button>

				<div class="divider text-xs opacity-70">Demo akun</div>
				<div class="alert alert-info">
					<div class="text-sm">
						<div class="font-semibold mb-1">Demo Akun</div>

						<div class="grid sm:grid-cols-2 gap-3">
							<div class="rounded-lg bg-base-100/60 p-3">
								<div class="text-xs opacity-70">Dokter</div>
								Email: <span class="font-mono font-semibold">doctor@rs.test</span><br>
								Password: <span class="font-mono font-semibold">password</span>
							</div>

							<div class="rounded-lg bg-base-100/60 p-3">
								<div class="text-xs opacity-70">Apoteker</div>
								Email: <span class="font-mono font-semibold">pharmacist@rs.test</span><br>
								Password: <span class="font-mono font-semibold">password</span>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>
@endsection
 