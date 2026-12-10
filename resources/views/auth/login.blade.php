@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <section class="uam-auth-card" aria-labelledby="login-heading">
        <div class="uam-auth-header">
            <div class="d-flex align-items-center gap-3">
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background-color: var(--uam-yellow); color: var(--uam-ink);">
                    <i class="bi bi-shop-window fs-4" aria-hidden="true"></i>
                </span>
                <div>
                    <h1 class="h4 fw-bold mb-0" id="login-heading">SIM Kopma UAM Mart</h1>
                    <p class="small mb-0 text-white-50">Silakan masuk dengan akun Admin/Kasir atau Pemilik</p>
                </div>
            </div>
        </div>
        <div class="uam-auth-accent-bar"></div>

        <div class="p-4">
            @if (session('status'))
                <div class="alert alert-success d-flex align-items-center gap-2 small" role="status">
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-start gap-2 small" role="alert">
                    <i class="bi bi-exclamation-circle-fill mt-1" aria-hidden="true"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" data-prevent-double-submit>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">
                        Email <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        autocomplete="username"
                        spellcheck="false"
                        enterkeyhint="next"
                        required
                        autofocus
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    >
                    @error('email')
                        <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">
                        Password <span class="text-danger" aria-hidden="true">*</span>
                    </label>
                    <div class="input-group">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            autocomplete="current-password"
                            enterkeyhint="done"
                            required
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        >
                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            data-password-toggle="password"
                            aria-pressed="false"
                            aria-label="Tampilkan password"
                        >
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    @error('password')
                        <div id="password-error" class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        value="1"
                        class="form-check-input"
                        @checked(old('remember'))
                    >
                    <label for="remember" class="form-check-label small">Ingat sesi saya di perangkat ini</label>
                </div>

                <button type="submit" class="btn btn-uam-cta w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>
                    Masuk ke SIM Kopma
                </button>
            </form>
        </div>
    </section>
@endsection

