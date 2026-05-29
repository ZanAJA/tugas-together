<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hapus Tugas — To-Do App</title>
    @vite(['resources/css/app.css'])
    @include('partials.clarity')
</head>
<body>
    @include('partials.header')

    <main class="site-main">
        <div class="container">

            <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Daftar Tugas</a>

            <h1 class="page-title">Hapus Tugas</h1>
            <p class="page-subtitle">Tindakan ini tidak dapat dibatalkan.</p>

            {{-- Kotak konfirmasi --}}
            <div style="
                background: var(--color-error-bg);
                border: 1px solid #f5c6cb;
                border-radius: var(--radius-md);
                padding: var(--space-lg);
                margin-bottom: var(--space-lg);
            ">
                <p style="margin:0 0 var(--space-sm) 0; font-size:var(--text-sm); color:var(--color-text-muted);">
                    Anda akan menghapus tugas:
                </p>
                <p style="margin:0; font-size:var(--text-lg); font-weight:700; color:var(--color-error-text); word-break:break-word;">
                    &ldquo;{{ $task->task }}&rdquo;
                </p>
            </div>

            <form method="POST" action="{{ route('tasks.destroy', $task->id) }}">
                @csrf
                <div style="display:flex; gap:var(--space-sm);">
                    <button type="submit" class="btn btn-red">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:14px;height:14px;"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path></svg>
                        Ya, Hapus Tugas
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-ghost">Batal</a>
                </div>
            </form>

        </div>
    </main>
</body>
</html>
