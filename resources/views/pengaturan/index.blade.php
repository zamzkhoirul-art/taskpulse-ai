<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TaskPulse AI - Pengaturan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/settings.js') }}"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] min-h-screen flex text-gray-800">

    <!-- SIDEBAR KIRI -->
    @if (auth()->user()->isDosen())
        @include('partials.dosen-sidebar', ['active' => 'pengaturan'])
    @else
        @include('partials.student-sidebar', ['active' => 'pengaturan'])
    @endif

    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <div class="px-6 md:px-10 py-8 w-full max-w-4xl">

            <header class="mb-8">
                <h1 class="text-xl font-bold text-gray-900">Pengaturan</h1>
                <p class="text-xs text-gray-500 mt-1">Sesuaikan tampilan dan kelola data aplikasi sesuai kebutuhanmu.</p>
            </header>

            <!-- ===== TAMPILAN ===== -->
            <section class="bg-white border border-gray-100 rounded-2xl p-6 mb-6">
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-7 h-7 rounded-lg bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h10a2 2 0 002-2v-5a2 2 0 00-2-2h-6"></path></svg>
                    </span>
                    <h2 class="text-sm font-bold text-gray-900">Tampilan</h2>
                </div>
                <p class="text-[11px] text-gray-400 mb-5">Pilih tema dan ukuran teks yang paling nyaman untukmu.</p>

                <p class="text-[11px] font-semibold text-gray-700 mb-2">Tema</p>
                <div class="grid grid-cols-3 gap-3 mb-6">
                    <button type="button" data-theme="light" class="theme-option rounded-xl border p-4 flex flex-col items-center gap-2 transition">
                        <span class="w-10 h-10 rounded-lg bg-[#f8fafc] border border-gray-200 flex items-center justify-center text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </span>
                        <span class="text-xs font-medium text-gray-700">Terang</span>
                    </button>
                    <button type="button" data-theme="dark" class="theme-option rounded-xl border p-4 flex flex-col items-center gap-2 transition">
                        <span class="w-10 h-10 rounded-lg bg-[#0f172a] border border-gray-700 flex items-center justify-center text-indigo-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                        </span>
                        <span class="text-xs font-medium text-gray-700">Gelap</span>
                    </button>
                    <button type="button" data-theme="system" class="theme-option rounded-xl border p-4 flex flex-col items-center gap-2 transition">
                        <span class="w-10 h-10 rounded-lg bg-gradient-to-br from-[#f8fafc] to-[#0f172a] border border-gray-300 flex items-center justify-center text-gray-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </span>
                        <span class="text-xs font-medium text-gray-700">Ikuti Sistem</span>
                    </button>
                </div>

                <p class="text-[11px] font-semibold text-gray-700 mb-2">Ukuran Teks</p>
                <div class="inline-flex rounded-xl border border-gray-200 p-1 gap-1 mb-6">
                    <button type="button" data-font="small" class="font-option px-4 py-1.5 rounded-lg text-xs font-medium transition">Kecil</button>
                    <button type="button" data-font="normal" class="font-option px-4 py-1.5 rounded-lg text-xs font-medium transition">Normal</button>
                    <button type="button" data-font="large" class="font-option px-4 py-1.5 rounded-lg text-xs font-medium transition">Besar</button>
                </div>

                <div class="flex items-center justify-between pt-5 border-t border-gray-100">
                    <div>
                        <p class="text-xs font-semibold text-gray-800">Tampilkan jumlah tugas di sidebar</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">Menampilkan badge jumlah tugas aktif pada menu Daftar Tugas.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                        <input type="checkbox" id="toggleTaskCount" class="sr-only peer">
                        <span class="w-11 h-6 bg-gray-200 rounded-full peer-checked:bg-[#4e46e5] transition"></span>
                        <span class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full transition peer-checked:translate-x-5 shadow"></span>
                    </label>
                </div>
            </section>

            <!-- ===== NOTIFIKASI ===== -->
            <section class="bg-white border border-gray-100 rounded-2xl p-6 mb-6">
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-7 h-7 rounded-lg bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </span>
                    <h2 class="text-sm font-bold text-gray-900">Notifikasi</h2>
                </div>
                <p class="text-[11px] text-gray-400 mb-5">Atur jenis pemberitahuan yang muncul di lonceng dashboard.</p>

                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="pr-4">
                            <p class="text-xs font-semibold text-gray-800">Tugas baru</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">Saat ada tugas yang baru ditambahkan.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" id="toggleNotifNew" class="sr-only peer">
                            <span class="w-11 h-6 bg-gray-200 rounded-full peer-checked:bg-[#4e46e5] transition"></span>
                            <span class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full transition peer-checked:translate-x-5 shadow"></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="pr-4">
                            <p class="text-xs font-semibold text-gray-800">Deadline dekat</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">Pengingat untuk tugas yang tenggat waktunya mendekat.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" id="toggleNotifDeadline" class="sr-only peer">
                            <span class="w-11 h-6 bg-gray-200 rounded-full peer-checked:bg-[#4e46e5] transition"></span>
                            <span class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full transition peer-checked:translate-x-5 shadow"></span>
                        </label>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="pr-4">
                            <p class="text-xs font-semibold text-gray-800">Tugas terlewat</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">Peringatan untuk tugas yang sudah melewati deadline.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" id="toggleNotifOverdue" class="sr-only peer">
                            <span class="w-11 h-6 bg-gray-200 rounded-full peer-checked:bg-[#4e46e5] transition"></span>
                            <span class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full transition peer-checked:translate-x-5 shadow"></span>
                        </label>
                    </div>
                </div>
            </section>

            <!-- ===== DATA & PENYIMPANAN ===== -->
            <section class="bg-white border border-gray-100 rounded-2xl p-6 mb-6">
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-7 h-7 rounded-lg bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10a2 2 0 002 2h12a2 2 0 002-2V7M4 7a2 2 0 012-2h12a2 2 0 012 2M4 7h16M9 12h6"></path></svg>
                    </span>
                    <h2 class="text-sm font-bold text-gray-900">Data &amp; Penyimpanan</h2>
                </div>
                <p class="text-[11px] text-gray-400 mb-5">Semua tugas dan pengaturan tersimpan di peramban ini. Kamu bisa mencadangkan atau mengatur ulang.</p>

                <div class="flex items-center justify-between bg-[#f8fafc] border border-indigo-50 rounded-xl px-4 py-3 mb-5">
                    <div>
                        <p class="text-[11px] font-semibold text-gray-700">Data tersimpan</p>
                        <p class="text-[10px] text-gray-400 mt-0.5" id="storageUsage">Menghitung…</p>
                    </div>
                    <span id="storageBar" class="text-[10px] font-semibold text-[#4e46e5] bg-[#eef2ff] px-2.5 py-1 rounded-full">—</span>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="button" id="btnExport" class="inline-flex items-center gap-2 text-xs font-semibold px-4 py-2.5 rounded-xl bg-[#4e46e5] text-white hover:bg-[#4338ca] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Ekspor Data
                    </button>
                    <button type="button" id="btnImport" class="inline-flex items-center gap-2 text-xs font-semibold px-4 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M12 4v12m0 0l4-4m-4 4l-4-4"></path></svg>
                        Impor Data
                    </button>
                    <button type="button" id="btnResetTasks" class="inline-flex items-center gap-2 text-xs font-semibold px-4 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        Reset Data Tugas
                    </button>
                    <button type="button" id="btnResetSettings" class="inline-flex items-center gap-2 text-xs font-semibold px-4 py-2.5 rounded-xl border border-red-100 text-red-500 hover:bg-red-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Reset Pengaturan
                    </button>
                    <input type="file" id="importFile" accept="application/json,.json" class="hidden">
                </div>
            </section>

            <!-- ===== AKUN ===== -->
            <section class="bg-white border border-gray-100 rounded-2xl p-6">
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-7 h-7 rounded-lg bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </span>
                    <h2 class="text-sm font-bold text-gray-900">Akun</h2>
                </div>
                <p class="text-[11px] text-gray-400 mb-5">Informasi akun yang sedang masuk.</p>

                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-[#4e46e5] flex items-center justify-center font-bold text-sm">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-gray-400">{{ auth()->user()->email }}</p>
                            <span class="inline-block mt-1 text-[10px] font-semibold text-[#4e46e5] bg-[#eef2ff] px-2 py-0.5 rounded-full">{{ auth()->user()->roleLabel() }}</span>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 text-xs font-semibold px-4 py-2.5 rounded-xl border border-red-100 text-red-500 hover:bg-red-50 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </section>

            <p class="text-center text-[10px] text-gray-400 mt-8">TaskPulse AI · {{ auth()->user()->isDosen() ? 'Panel pengelolaan tugas dosen' : 'Prototipe pengelola tugas mahasiswa' }}</p>
        </div>
    </main>

    <!-- Toast -->
    <div id="toast" class="fixed bottom-6 right-6 z-50 hidden">
        <div class="flex items-center gap-2 bg-gray-900 text-white text-xs font-medium px-4 py-3 rounded-xl shadow-lg">
            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span id="toastText">Tersimpan</span>
        </div>
    </div>

    <script src="{{ asset('js/task-store.js') }}"></script>
    <script>
        var THEME_ACTIVE = 'border-[#4e46e5] bg-[#eef2ff] text-[#4e46e5] ring-1 ring-[#4e46e5]';
        var THEME_IDLE = 'border-gray-200 hover:border-indigo-300';
        var FONT_ACTIVE = 'bg-[#4e46e5] text-white';
        var FONT_IDLE = 'text-gray-600 hover:bg-gray-50';

        var toastTimer = null;

        function showToast(message) {
            var toast = document.getElementById('toast');
            document.getElementById('toastText').textContent = message;
            toast.classList.remove('hidden');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(function () { toast.classList.add('hidden'); }, 2200);
        }

        function applyToOption(el, active, activeCls, idleCls) {
            activeCls.split(' ').forEach(function (c) { el.classList.toggle(c, active); });
            idleCls.split(' ').forEach(function (c) { el.classList.toggle(c, !active); });
        }

        function renderTheme() {
            var current = AppSettings.get('theme');
            document.querySelectorAll('.theme-option').forEach(function (btn) {
                applyToOption(btn, btn.dataset.theme === current, THEME_ACTIVE, THEME_IDLE);
            });
        }

        function renderFont() {
            var current = AppSettings.get('fontSize');
            document.querySelectorAll('.font-option').forEach(function (btn) {
                applyToOption(btn, btn.dataset.font === current, FONT_ACTIVE, FONT_IDLE);
            });
        }

        function renderToggles() {
            document.getElementById('toggleTaskCount').checked = AppSettings.get('showTaskCount');
            document.getElementById('toggleNotifNew').checked = AppSettings.get('notifications.new');
            document.getElementById('toggleNotifDeadline').checked = AppSettings.get('notifications.deadline');
            document.getElementById('toggleNotifOverdue').checked = AppSettings.get('notifications.overdue');
        }

        document.querySelectorAll('.theme-option').forEach(function (btn) {
            btn.addEventListener('click', function () {
                AppSettings.set('theme', btn.dataset.theme);
                renderTheme();
                showToast('Tema diperbarui');
            });
        });

        document.querySelectorAll('.font-option').forEach(function (btn) {
            btn.addEventListener('click', function () {
                AppSettings.set('fontSize', btn.dataset.font);
                renderFont();
                showToast('Ukuran teks diperbarui');
            });
        });

        document.getElementById('toggleTaskCount').addEventListener('change', function (e) {
            AppSettings.set('showTaskCount', e.target.checked);
        });
        document.getElementById('toggleNotifNew').addEventListener('change', function (e) {
            AppSettings.set('notifications.new', e.target.checked);
        });
        document.getElementById('toggleNotifDeadline').addEventListener('change', function (e) {
            AppSettings.set('notifications.deadline', e.target.checked);
        });
        document.getElementById('toggleNotifOverdue').addEventListener('change', function (e) {
            AppSettings.set('notifications.overdue', e.target.checked);
        });

        function storageStats() {
            var bytes = 0;
            try {
                Object.keys(localStorage).forEach(function (key) {
                    bytes += (localStorage.getItem(key) || '').length + key.length;
                });
            } catch (e) { /* abaikan */ }
            var kb = bytes / 1024;
            var limitKb = 5120;
            return { kb: kb, percent: Math.min(100, Math.round((kb / limitKb) * 100)) };
        }

        function renderStorage() {
            var stats = storageStats();
            document.getElementById('storageUsage').textContent = stats.kb.toFixed(1) + ' KB terpakai dari sekitar 5 MB';
            document.getElementById('storageBar').textContent = stats.percent + '%';
        }

        document.getElementById('btnExport').addEventListener('click', function () {
            var payload = {
                app: 'taskpulse',
                version: 1,
                exportedAt: new Date().toISOString(),
                settings: AppSettings.all(),
                tasks: TaskStore.all()
            };
            var blob = new Blob([JSON.stringify(payload, null, 2)], { type: 'application/json' });
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = 'taskpulse-backup-' + new Date().toISOString().slice(0, 10) + '.json';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
            showToast('Data diekspor');
        });

        document.getElementById('btnImport').addEventListener('click', function () {
            document.getElementById('importFile').click();
        });

        document.getElementById('importFile').addEventListener('change', function (e) {
            var file = e.target.files && e.target.files[0];
            if (!file) { return; }
            var reader = new FileReader();
            reader.onload = function () {
                try {
                    var data = JSON.parse(reader.result);
                    var tasks = Array.isArray(data) ? data : data.tasks;
                    if (!Array.isArray(tasks)) {
                        showToast('Format berkas tidak dikenali');
                        return;
                    }
                    TaskStore.all().forEach(function (t) { TaskStore.removeTask(t.id); });
                    tasks.forEach(function (t) { TaskStore.addTask(t); });
                    if (data && data.settings) {
                        Object.keys(data.settings).forEach(function (key) { AppSettings.set(key, data.settings[key]); });
                    }
                    renderTheme();
                    renderFont();
                    renderToggles();
                    renderStorage();
                    showToast(tasks.length + ' tugas diimpor');
                } catch (err) {
                    showToast('Gagal membaca berkas JSON');
                }
            };
            reader.readAsText(file);
            e.target.value = '';
        });

        document.getElementById('btnResetTasks').addEventListener('click', function () {
            if (!confirm('Reset data tugas ke kondisi contoh? Perubahanmu akan hilang.')) { return; }
            TaskStore.reset();
            renderStorage();
            showToast('Data tugas direset');
        });

        document.getElementById('btnResetSettings').addEventListener('click', function () {
            if (!confirm('Kembalikan semua pengaturan ke bawaan?')) { return; }
            AppSettings.reset();
            renderTheme();
            renderFont();
            renderToggles();
            showToast('Pengaturan direset');
        });

        renderTheme();
        renderFont();
        renderToggles();
        renderStorage();
    </script>
</body>
</html>
