<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Tugas Together</title>
    @vite(['resources/css/app.css', 'resources/js/auth.js'])
    @include('partials.clarity')
    <style>
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: var(--color-blue-dark);
            box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.18);
        }
    </style>
</head>
<body>
    @include('partials.header')

    <main class="site-main">
        <div class="container">
            <a href="{{ route('home') }}" class="back-link">&larr; Beranda</a>

            <h1 class="page-title">Buat Akun Baru</h1>
            <p class="page-subtitle">Daftar untuk mulai mengelola tugas.</p>

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    @if ($errors->count() === 1)
                        {{ $errors->first() }}
                    @else
                        Periksa kembali isian berikut:
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                <div class="field {{ $errors->has('name') ? 'field--has-error' : '' }}">
                    <label for="name" class="field__label">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama Anda">
                    @error('name')
                        <p class="field__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field {{ $errors->has('email') ? 'field--has-error' : '' }}">
                    <label for="email" class="field__label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@contoh.com">
                    <p class="field__hint">Gunakan email aktif yang belum terdaftar.</p>
                    @error('email')
                        <p class="field__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field {{ $errors->has('password') ? 'field--has-error' : '' }}">
                    <label for="password" class="field__label">Password</label>
                    <div class="password-wrap">
                        <input type="password" id="password" name="password" required autocomplete="new-password" placeholder="Buat password" data-password-input>
                        <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Tampilkan password">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-icon-show><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-icon-hide style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="field__error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation" class="field__label">Konfirmasi Password</label>
                    <div class="password-wrap">
                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Ketik ulang password" data-password-input>
                        <button type="button" class="password-toggle" data-password-toggle="password_confirmation" aria-label="Tampilkan password">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-icon-show><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" data-icon-hide style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-blue btn-block">Daftar Sekarang</button>
            </form>

            <p class="form-footer">
                Sudah punya akun? <a href="{{ route('login') }}" class="link-green">Login di sini</a>
            </p>
        </div>
    </main>
</body>
</html>
