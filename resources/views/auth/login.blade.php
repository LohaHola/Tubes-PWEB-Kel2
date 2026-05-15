<x-guest-layout>
    <h2 class="guest-form-title">Selamat Datang</h2>
    <p class="guest-form-sub">Masuk ke akun Anda untuk melanjutkan</p>

    @if (session('status'))
        <div style="background:#e8f5e9;color:#2e7d32;padding:0.75rem 1rem;border-radius:8px;margin-bottom:1.25rem;font-size:0.875rem;border-left:4px solid #4caf50;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label class="form-label" for="email">Email</label>
            <input id="email" class="form-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com">
            @error('email') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">
                Password
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                @endif
            </label>
            <input id="password" class="form-input" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            @error('password') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="checkbox-row">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me">Ingat saya</label>
        </div>

        <button type="submit" class="btn-submit" style="margin-top:1.5rem;">Masuk</button>
    </form>

    <div class="form-footer">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>
</x-guest-layout>
