<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Tugas — To-Do App</title>
    @vite(['resources/css/app.css'])
    @include('partials.clarity')
</head>
<body>
    @include('partials.header')

    <main class="site-main">
        <div class="container">

            <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Daftar Tugas</a>

            <h1 class="page-title">Tambah Tugas</h1>
            <p class="page-subtitle">Isi form di bawah untuk menambahkan tugas baru.</p>

            @if($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('tasks.store') }}" autocomplete="off">
                @csrf

                <div class="field {{ $errors->has('task') ? 'field--has-error' : '' }}">
                    <label for="task" class="field__label">Nama Tugas</label>
                    <input
                        type="text"
                        id="task"
                        name="task"
                        value="{{ old('task') }}"
                        placeholder="Contoh: Belajar Laravel..."
                        maxlength="255"
                        autofocus
                        required
                    >
                    @error('task')
                        <p class="field__error">{{ $message }}</p>
                    @enderror
                </div>

                <div style="display:flex; gap:var(--space-sm); margin-top:var(--space-lg);">
                    <button type="submit" class="btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:14px;height:14px;"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Simpan Tugas
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-ghost">Batal</a>
                </div>
            </form>

        </div>
    </main>
</body>
</html>
