document.addEventListener('DOMContentLoaded', function () {
    const taskList = document.getElementById('taskList');
    const taskCount = document.getElementById('taskCount');
    const toastContainer = document.getElementById('toastContainer');
    const addForm = document.getElementById('addForm');
    const addBtn = document.getElementById('addButton');
    const taskInput = document.getElementById('taskInput');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const isLoggedIn = document.querySelector('meta[name="is-logged-in"]').getAttribute('content') === 'true';

    // -----------------------------------------------------------------
    // Icons (inline SVG)
    // -----------------------------------------------------------------
    const ICONS = {
        edit: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4z"></path></svg>',
        trash: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path></svg>',
        check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>',
        x: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="18" x2="18" y2="6"></line></svg>',
        inbox: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path></svg>',
    };

    // -----------------------------------------------------------------
    // Toast
    // -----------------------------------------------------------------
    function toast(message, variant) {
        if (!toastContainer) return;
        const el = document.createElement('div');
        el.className = 'toast' + (variant ? ' toast--' + variant : '');
        el.textContent = message;
        toastContainer.appendChild(el);
        setTimeout(function () {
            if (el.parentNode) el.parentNode.removeChild(el);
        }, 2800);
    }

    // -----------------------------------------------------------------
    // States
    // -----------------------------------------------------------------
    function showLoading() {
        taskList.innerHTML = '<li class="task-state" style="display:block; grid-template-columns:none; border-style:dashed;">Memuat tugas...</li>';
    }

    function showEmpty() {
        taskList.innerHTML =
            '<li class="task-state" style="display:block; grid-template-columns:none;">' +
                '<span class="task-state__icon">' + ICONS.inbox + '</span>' +
                'Belum ada tugas.' +
                (isLoggedIn ? ' Tambahkan tugas pertamamu di atas.' : ' Login untuk mulai menambah tugas.') +
            '</li>';
    }

    function updateCount(n) {
        if (taskCount) taskCount.textContent = n;
    }

    // -----------------------------------------------------------------
    // API
    // -----------------------------------------------------------------
    async function apiGet() {
        const res = await fetch('/api/tasks');
        if (!res.ok) throw new Error('Gagal memuat tugas');
        return res.json();
    }

    async function apiAdd(text) {
        const res = await fetch('/api/tasks/add', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ task: text }),
        });
        if (!res.ok) throw new Error('Gagal menambah tugas');
    }

    async function apiUpdate(id, text) {
        const res = await fetch('/api/tasks/update', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ id: id, task: text }),
        });
        if (!res.ok) throw new Error('Gagal memperbarui tugas');
    }

    async function apiDelete(id) {
        const res = await fetch('/api/tasks/delete', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ id: id }),
        });
        if (!res.ok) throw new Error('Gagal menghapus tugas');
    }

    // -----------------------------------------------------------------
    // Rendering
    // -----------------------------------------------------------------
    function renderViewRow(li, task) {
        li.innerHTML = '';
        li.dataset.id = task.id;

        const text = document.createElement('span');
        text.className = 'task-text';
        text.textContent = task.task;
        li.appendChild(text);

        if (isLoggedIn) {
            const actions = document.createElement('div');
            actions.className = 'task-actions';

            const editBtn = document.createElement('button');
            editBtn.type = 'button';
            editBtn.className = 'btn-blue';
            editBtn.setAttribute('aria-label', 'Edit tugas: ' + task.task);
            editBtn.innerHTML = ICONS.edit + '<span>Edit</span>';
            editBtn.addEventListener('click', function () { renderEditRow(li, task); });

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'btn-red';
            delBtn.setAttribute('aria-label', 'Hapus tugas: ' + task.task);
            delBtn.innerHTML = ICONS.trash + '<span>Hapus</span>';
            delBtn.addEventListener('click', function () { renderConfirmRow(li, task); });

            actions.appendChild(editBtn);
            actions.appendChild(delBtn);
            li.appendChild(actions);
        }
    }

    function renderEditRow(li, task) {
        li.innerHTML = '';

        const wrap = document.createElement('div');
        wrap.className = 'task-edit-row';

        const input = document.createElement('input');
        input.type = 'text';
        input.value = task.task;
        input.setAttribute('aria-label', 'Ubah tugas');

        const saveBtn = document.createElement('button');
        saveBtn.type = 'button';
        saveBtn.className = 'btn-icon';
        saveBtn.setAttribute('aria-label', 'Simpan perubahan');
        saveBtn.innerHTML = ICONS.check;

        const cancelBtn = document.createElement('button');
        cancelBtn.type = 'button';
        cancelBtn.className = 'btn-icon btn-ghost';
        cancelBtn.setAttribute('aria-label', 'Batal');
        cancelBtn.innerHTML = ICONS.x;

        wrap.appendChild(input);
        wrap.appendChild(saveBtn);
        wrap.appendChild(cancelBtn);
        li.appendChild(wrap);

        input.focus();
        input.setSelectionRange(input.value.length, input.value.length);

        function commit() {
            const v = input.value.trim();
            if (!v) { toast('Tugas tidak boleh kosong', 'error'); return; }
            if (v === task.task) { renderViewRow(li, task); return; }
            saveBtn.disabled = true;
            cancelBtn.disabled = true;
            apiUpdate(task.id, v).then(function () {
                toast('Tugas diperbarui');
                loadTasks();
            }).catch(function (e) {
                toast(e.message || 'Gagal menyimpan', 'error');
                renderViewRow(li, task);
            });
        }

        saveBtn.addEventListener('click', commit);
        cancelBtn.addEventListener('click', function () { renderViewRow(li, task); });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); commit(); }
            if (e.key === 'Escape') { e.preventDefault(); renderViewRow(li, task); }
        });
    }

    function renderConfirmRow(li, task) {
        li.innerHTML = '';

        const text = document.createElement('span');
        text.className = 'task-text';
        text.textContent = task.task;
        li.appendChild(text);

        const confirm = document.createElement('div');
        confirm.className = 'task-actions';

        const label = document.createElement('span');
        label.className = 'task-confirm';
        label.textContent = 'Yakin hapus?';

        const yesBtn = document.createElement('button');
        yesBtn.type = 'button';
        yesBtn.className = 'btn-red';
        yesBtn.innerHTML = ICONS.trash + '<span>Hapus</span>';

        const noBtn = document.createElement('button');
        noBtn.type = 'button';
        noBtn.className = 'btn-ghost';
        noBtn.innerHTML = ICONS.x + '<span>Batal</span>';

        confirm.appendChild(label);
        confirm.appendChild(yesBtn);
        confirm.appendChild(noBtn);
        li.appendChild(confirm);

        noBtn.addEventListener('click', function () { renderViewRow(li, task); });
        yesBtn.addEventListener('click', function () {
            yesBtn.disabled = true;
            noBtn.disabled = true;
            apiDelete(task.id).then(function () {
                toast('Tugas dihapus');
                loadTasks();
            }).catch(function (e) {
                toast(e.message || 'Gagal menghapus', 'error');
                renderViewRow(li, task);
            });
        });
    }

    // -----------------------------------------------------------------
    // Load
    // -----------------------------------------------------------------
    async function loadTasks() {
        showLoading();
        try {
            const tasks = await apiGet();
            updateCount(tasks.length);
            if (tasks.length === 0) { showEmpty(); return; }
            taskList.innerHTML = '';
            tasks.forEach(function (t) {
                const li = document.createElement('li');
                renderViewRow(li, t);
                taskList.appendChild(li);
            });
        } catch (e) {
            taskList.innerHTML = '<li class="task-state" style="display:block; grid-template-columns:none;">' + (e.message || 'Gagal memuat') + '</li>';
            updateCount(0);
        }
    }

    // -----------------------------------------------------------------
    // Add form
    // -----------------------------------------------------------------
    async function handleAdd(e) {
        if (e) e.preventDefault();
        if (!taskInput) return;
        const value = taskInput.value.trim();
        if (!value) { toast('Tulis tugas terlebih dahulu', 'error'); return; }

        addBtn.disabled = true;
        taskInput.disabled = true;
        try {
            await apiAdd(value);
            taskInput.value = '';
            toast('Tugas ditambahkan');
            await loadTasks();
        } catch (err) {
            toast(err.message || 'Gagal menambah', 'error');
        } finally {
            addBtn.disabled = false;
            taskInput.disabled = false;
            taskInput.focus();
        }
    }

    if (addForm) addForm.addEventListener('submit', handleAdd);
    if (addBtn && !addForm) addBtn.addEventListener('click', handleAdd);

    loadTasks();
});
