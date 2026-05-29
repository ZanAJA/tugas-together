<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tugas Together</title>
    @vite(['resources/css/app.css'])
    @include('partials.clarity')
</head>
<body>
    @include('partials.header')

    <main class="site-main">
        <div class="container container--wide">

            {{-- Flash message --}}
            @if(session('success'))
                <div class="alert alert-info" style="margin-bottom: 1rem;">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Judul --}}
            <div class="task-header">
                <div>
                    <h1 class="page-title">Daftar Tugas</h1>
                    <p class="page-subtitle">Kelola semua tugas harianmu di satu tempat. Bikin kerja kelompok rapi tanpa ribet.</p>
                </div>
            </div>

            {{-- Tombol Tambah (hanya untuk user login) --}}
            @auth
                <div style="margin-bottom: var(--space-lg);">
                    <a href="{{ route('tasks.create') }}" class="btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:14px;height:14px;"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Tambah Tugas
                    </a>
                </div>
            @else
                <div class="alert alert-guest">
                    <a href="{{ route('login') }}">Login</a> untuk menambah atau mengubah tugas.
                </div>
            @endauth

            {{-- Daftar tugas --}}
            @if($tasks->isEmpty())
                <div class="task-state">
                    <span class="task-state__icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path></svg>
                    </span>
                    Belum ada tugas.
                    @auth Klik <b>Tambah Tugas</b> untuk memulai. @endauth
                </div>
            @else
                <ul class="task-list" role="list">
                    @foreach($tasks as $task)
                        <li>
                            <span class="task-text">{{ $task->task }}</span>
                            @auth
                                <div class="task-actions">
                                    <a href="{{ route('tasks.edit', $task->id) }}"
                                       class="btn btn-blue"
                                       aria-label="Edit tugas: {{ $task->task }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4z"></path></svg>
                                        <span>Edit</span>
                                    </a>
                                    <a href="{{ route('tasks.delete', $task->id) }}"
                                       class="btn btn-red"
                                       aria-label="Hapus tugas: {{ $task->task }}">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path></svg>
                                        <span>Hapus</span>
                                    </a>
                                </div>
                            @endauth
                        </li>
                    @endforeach
                </ul>
            @endif

        </div>
    </main>
</body>
</html>
