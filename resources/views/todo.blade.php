<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>To-Do List</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="is-logged-in" content="{{ Auth::check() ? 'true' : 'false' }}">
    @vite(['resources/css/app.css', 'resources/js/todo.js'])
</head>
<body>
    @include('partials.header')

    <main class="site-main">
        <div class="container container--wide">
            <a href="{{ route('home') }}" class="back-link">&larr; Kembali ke Beranda</a>

            <div class="task-header">
                <div>
                    <h1 class="page-title">Daftar Tugas</h1>
                    <p class="page-subtitle">Kelola tugas harianmu di satu tempat.</p>
                </div>
                <span id="taskCount" class="task-count" aria-label="Jumlah tugas">0</span>
            </div>

            @auth
                <form id="addForm" class="task-input-row" autocomplete="off">
                    <label for="taskInput" class="sr-only" style="position:absolute;left:-9999px;">Tugas baru</label>
                    <input type="text" id="taskInput" placeholder="Tambah tugas baru..." aria-label="Tugas baru" required>
                    <button type="submit" id="addButton">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Tambah
                    </button>
                </form>
            @else
                <div class="alert alert-guest">
                    Mode Tamu &middot; <a href="{{ route('login') }}">Login</a> untuk menambah atau mengubah tugas.
                </div>
            @endauth

            <ul id="taskList" class="task-list" role="list" aria-live="polite"></ul>
        </div>
    </main>

    <div id="toastContainer" class="toast-container" role="status" aria-live="polite"></div>
</body>
</html>
