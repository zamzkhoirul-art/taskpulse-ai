<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskPulse AI - Kalender Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/settings.js') }}"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .cal-day { transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease; }
        .cal-day:hover { transform: translateY(-1px); }
        .live-dot { animation: pulse 1.6s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }
    </style>
</head>
<body class="bg-[#f8fafc] min-h-screen flex text-gray-800">

    <!-- SIDEBAR KIRI -->
    @if (auth()->user()->isDosen())
        @include('partials.dosen-sidebar', ['active' => 'kalender'])
    @else
        @include('partials.student-sidebar', ['active' => 'kalender'])
    @endif

    <!-- KONTEN UTAMA -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <header class="bg-white border-b border-gray-100 h-16 px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="text-xs text-gray-400 flex items-center gap-2">
                <span>{{ auth()->user()->isDosen() ? 'Dosen' : 'Ruang belajar' }}</span>
                <span>/</span>
                <span class="font-semibold text-gray-800">Kalender</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="flex items-center gap-1.5 bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2.5 py-1 rounded-full">
                    <span class="live-dot w-1.5 h-1.5 rounded-full bg-emerald-500"></span> LIVE
                </span>
                <span class="text-xs text-gray-600 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100" id="clock">—</span>
                <div class="w-8 h-8 rounded-full bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center font-bold text-xs">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            </div>
        </header>

        <div class="p-8 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">Kalender Akademik</h1>
                    <p class="text-xs text-gray-500">Realtime — Jadwal tugas, tenggat pengumpulan, ujian, dan agenda perkuliahan muncul otomatis di tanggalnya.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div class="flex items-center gap-1 bg-white border border-gray-200 rounded-xl p-1">
                        <button type="button" data-view-btn="day" onclick="setView('day')" class="view-btn px-3 py-1.5 rounded-lg text-[11px] font-semibold text-gray-500 hover:bg-gray-50 transition">Harian</button>
                        <button type="button" data-view-btn="week" onclick="setView('week')" class="view-btn px-3 py-1.5 rounded-lg text-[11px] font-semibold text-gray-500 hover:bg-gray-50 transition">Mingguan</button>
                        <button type="button" data-view-btn="month" onclick="setView('month')" class="view-btn px-3 py-1.5 rounded-lg text-[11px] font-semibold text-gray-500 hover:bg-gray-50 transition">Bulanan</button>
                    </div>
                    <button onclick="goToToday()" class="inline-flex items-center gap-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-xs font-medium px-4 py-2.5 rounded-xl transition">Hari ini</button>
                    <button onclick="openNoteModal()" class="inline-flex items-center gap-2 bg-[#4e46e5] hover:bg-[#4338ca] text-white text-xs font-medium px-4 py-2.5 rounded-xl shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Agenda
                    </button>
                </div>
            </div>

            <div id="deadlineReminder" class="hidden rounded-2xl border px-5 py-4 flex flex-col sm:flex-row sm:items-start gap-3"></div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kalender -->
                <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-5">
                        <button onclick="changePeriod(-1)" class="w-8 h-8 rounded-lg border border-gray-200 hover:bg-gray-50 flex items-center justify-center text-gray-500 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <h2 id="monthTitle" class="text-sm font-bold text-gray-900">—</h2>
                        <button onclick="changePeriod(1)" class="w-8 h-8 rounded-lg border border-gray-200 hover:bg-gray-50 flex items-center justify-center text-gray-500 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                    </div>

                    <div id="monthWeekdays" class="grid grid-cols-7 gap-1.5 mb-2">
                        <div class="text-center text-[10px] font-semibold text-gray-400 py-1">Sen</div>
                        <div class="text-center text-[10px] font-semibold text-gray-400 py-1">Sel</div>
                        <div class="text-center text-[10px] font-semibold text-gray-400 py-1">Rab</div>
                        <div class="text-center text-[10px] font-semibold text-gray-400 py-1">Kam</div>
                        <div class="text-center text-[10px] font-semibold text-gray-400 py-1">Jum</div>
                        <div class="text-center text-[10px] font-semibold text-gray-400 py-1">Sab</div>
                        <div class="text-center text-[10px] font-semibold text-gray-400 py-1">Min</div>
                    </div>

                    <div id="calendarGrid" class="grid grid-cols-7 gap-1.5"></div>

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 pt-5 mt-5 border-t border-gray-50 text-[10px] text-gray-500">
                        <span class="font-semibold text-gray-400">Status tenggat:</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Terkumpul</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> Lewat / mendesak</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span> Dekat (≤3 hari)</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#4e46e5]"></span> Terjadwal</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 pt-2 text-[10px] text-gray-500">
                        <span class="font-semibold text-gray-400">Jenis kegiatan:</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-teal-500"></span> Perkuliahan</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-sky-500"></span> Materi</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-rose-500"></span> Ujian/Kuis</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-[#4e46e5]"></span> Tenggat tugas</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-gray-400"></span> Lainnya</span>
                    </div>
                </div>

                <!-- Agenda -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-1">
                            <h2 class="text-sm font-bold text-gray-900">Pengingat tenggat</h2>
                            <span id="upcomingCount" class="bg-gray-100 text-gray-600 text-[10px] font-semibold px-2 py-0.5 rounded-full">0</span>
                        </div>
                        <p class="text-[11px] text-gray-400 mb-3">Tugas yang harus dikejar, diurut dari deadline terdekat.</p>
                        <div id="deadlineWarning" class="hidden mb-3 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-[10px] text-amber-700"></div>
                        <div id="upcomingList" class="space-y-2"></div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-1">
                            <h2 id="agendaTitle" class="text-sm font-bold text-gray-900">Agenda</h2>
                            <span id="agendaCount" class="bg-gray-100 text-gray-600 text-[10px] font-semibold px-2 py-0.5 rounded-full">0</span>
                        </div>
                        <p id="agendaDate" class="text-[11px] text-gray-400 mb-4">Pilih tanggal pada kalender.</p>

                        <div id="agendaList" class="space-y-3"></div>

                        <div id="notesSection" class="mt-4 pt-4 border-t border-gray-100">
                            <div class="flex items-center justify-between mb-2">
                                <p class="text-[11px] font-bold text-gray-700">Agenda &amp; Catatan</p>
                                <button onclick="openNoteModal()" class="text-[10px] font-semibold text-[#4e46e5] hover:underline">+ Tambah</button>
                            </div>
                            <div id="notesList" class="space-y-2"></div>
                        </div>

                        <div id="agendaEmpty" class="hidden text-center py-8">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center mx-auto mb-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <p class="text-xs font-semibold text-gray-700">Tidak ada agenda</p>
                            <p class="text-[11px] text-gray-400">Nikmati waktu luang atau tambahkan agenda.</p>
                        </div>
                    </div>

                    <div class="bg-[#4e46e5] text-white rounded-2xl p-6 shadow-md">
                        <div class="flex items-center gap-2 mb-3 text-indigo-100 text-xs font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span id="summaryTitle">Ringkasan bulan ini</span>
                        </div>
                        <p id="monthSummary" class="text-xs text-indigo-100/90 leading-relaxed">—</p>
                        <a href="{{ auth()->user()->isDosen() ? route('tugas.kelola') : route('tugas.index') }}" class="inline-block text-xs font-semibold hover:underline mt-4">Kelola tugas →</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Catatan -->
    <div id="noteModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-gray-900/40" onclick="closeNoteModal()"></div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 id="noteModalTitle" class="text-sm font-bold text-gray-900">Tambah Agenda</h3>
                <button onclick="closeNoteModal()" class="p-1.5 rounded-lg text-gray-400 hover:bg-gray-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div>
                <label class="text-[11px] font-semibold text-gray-700">Judul</label>
                <input id="noteTitle" type="text" placeholder="cth. Kuliah Basis Data / Kumpul laporan" class="mt-1 w-full text-xs border border-gray-200 rounded-xl px-3 py-2 focus:border-[#4e46e5] outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[11px] font-semibold text-gray-700">Kategori</label>
                    <select id="noteCategory" class="mt-1 w-full text-xs border border-gray-200 rounded-xl px-3 py-2 focus:border-[#4e46e5] outline-none">
                        <option value="kuliah">Agenda Perkuliahan</option>
                        <option value="tugas">Tenggat Tugas</option>
                        <option value="materi">Materi Kuliah</option>
                        <option value="ujian">Ujian / Kuis</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-700">Tanggal</label>
                    <input id="noteDate" type="date" class="mt-1 w-full text-xs border border-gray-200 rounded-xl px-3 py-2 focus:border-[#4e46e5] outline-none">
                </div>
            </div>

            <div>
                <label class="text-[11px] font-semibold text-gray-700">Jam (opsional)</label>
                <input id="noteTime" type="time" class="mt-1 w-full text-xs border border-gray-200 rounded-xl px-3 py-2 focus:border-[#4e46e5] outline-none">
            </div>

            <div>
                    <label class="text-[11px] font-semibold text-gray-700">Keterangan (opsional)</label>
                    <textarea id="noteDescription" rows="2" placeholder="Ruang, dosen, atau detail singkat..." class="mt-1 w-full text-xs border border-gray-200 rounded-xl px-3 py-2 focus:border-[#4e46e5] outline-none"></textarea>
            </div>

            <div class="flex items-center justify-between pt-2">
                <button id="noteDelete" onclick="deleteNote()" class="hidden text-xs font-semibold text-red-500 hover:underline">Hapus</button>
                <div class="flex gap-2 ml-auto">
                    <button onclick="closeNoteModal()" class="text-xs font-semibold px-4 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 transition">Batal</button>
                    <button onclick="saveNote()" class="text-xs font-semibold px-4 py-2.5 rounded-xl bg-[#4e46e5] text-white hover:bg-[#4338ca] transition">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/task-store.js') }}"></script>
    <script src="{{ asset('js/calendar-store.js') }}"></script>
    <script>
        const WORK_URL = "{{ auth()->user()->isDosen() ? route('tugas.kelola') : route('tugas.kerja') }}";
        const IS_DOSEN = @json(auth()->user()->isDosen());
        const CURRENT_USER = @json(['id' => auth()->user()->id, 'name' => auth()->user()->name]);

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        let viewYear = today.getFullYear();
        let viewMonth = today.getMonth();
        let selectedKey = TaskStore.toKey(today);
        let calendarView = 'month';
        let editingNoteId = null;

        function pad2(n) { return String(n).padStart(2, '0'); }

        function escapeHtml(value) {
            return String(value == null ? '' : value)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        function tasks() {
            const allTasks = TaskStore.all();
            if (!IS_DOSEN) {
                return allTasks;
            }
            return allTasks.filter((task) => task.ownerId === CURRENT_USER.id || task.lecturer === CURRENT_USER.name);
        }

        function deadlineDate(task) { return new Date(task.deadline); }

        function tasksFor(key) {
            return tasks().filter(t => TaskStore.toKey(deadlineDate(t)) === key);
        }

        function notesFor(key) { return CalendarStore.forDate(key); }

        function cat(category) { return CalendarStore.CATEGORIES[category] || CalendarStore.CATEGORIES.lainnya; }

        function daysUntil(key) {
            const parts = key.split('-').map(Number);
            const target = new Date(parts[0], parts[1] - 1, parts[2]);
            return Math.round((target - today) / 86400000);
        }

        function urgency(task) {
            if (task.status === 'Selesai') {
                return { color: 'bg-emerald-500', label: 'Terkumpul', badge: 'bg-emerald-50 text-emerald-600', chip: 'bg-emerald-50 text-emerald-700', border: 'border-emerald-200' };
            }
            const key = TaskStore.toKey(deadlineDate(task));
            const diff = daysUntil(key);
            if (diff < 0) {
                return { color: 'bg-red-500', label: 'Lewat deadline', badge: 'bg-red-50 text-red-500', chip: 'bg-red-50 text-red-600', border: 'border-red-200' };
            }
            if (diff <= 1) {
                return { color: 'bg-red-500', label: 'Mendesak', badge: 'bg-red-50 text-red-500', chip: 'bg-red-50 text-red-600', border: 'border-red-200' };
            }
            if (diff <= 3) {
                return { color: 'bg-amber-400', label: 'Dekat', badge: 'bg-amber-50 text-amber-600', chip: 'bg-amber-50 text-amber-700', border: 'border-amber-200' };
            }
            return { color: 'bg-[#4e46e5]', label: 'Terjadwal', badge: 'bg-indigo-50 text-[#4e46e5]', chip: 'bg-indigo-50 text-[#4e46e5]', border: 'border-indigo-200' };
        }

        function daysText(task) {
            if (task.status === 'Selesai') { return 'Terkumpul'; }
            const diff = daysUntil(TaskStore.toKey(deadlineDate(task)));
            if (diff < 0) { return 'Lewat ' + Math.abs(diff) + ' hari'; }
            if (diff === 0) { return 'Hari ini'; }
            if (diff === 1) { return 'Besok'; }
            return diff + ' hari lagi';
        }

        function deadlineTime(task) {
            const d = deadlineDate(task);
            return pad2(d.getHours()) + '.' + pad2(d.getMinutes());
        }

        function taskChip(task) {
            const u = urgency(task);
            return `<span class="w-full truncate text-[8px] leading-tight rounded px-1 py-0.5 font-medium ${u.chip}" title="${escapeHtml(task.title)} • deadline ${escapeHtml(TaskStore.formatDateTime(task.deadline))}">${escapeHtml(task.title)} · ${deadlineTime(task)}</span>`;
        }

        function parseKey(key) {
            const parts = key.split('-').map(Number);
            return new Date(parts[0], parts[1] - 1, parts[2]);
        }

        function addDays(date, amount) {
            const result = new Date(date);
            result.setDate(result.getDate() + amount);
            result.setHours(0, 0, 0, 0);
            return result;
        }

        function startOfWeek(date) {
            const result = new Date(date);
            const offset = (result.getDay() + 6) % 7;
            result.setDate(result.getDate() - offset);
            result.setHours(0, 0, 0, 0);
            return result;
        }

        function notesBetween(startKey, endKey) {
            return CalendarStore.all().filter(note => note.date >= startKey && note.date <= endKey);
        }

        function tasksBetween(startKey, endKey) {
            return tasks().filter(task => {
                const key = TaskStore.toKey(deadlineDate(task));
                return key >= startKey && key <= endKey;
            });
        }

        function updatePeriodTitle() {
            const title = document.getElementById('monthTitle');
            if (calendarView === 'month') {
                title.textContent = TaskStore.monthName(viewMonth) + ' ' + viewYear;
                return;
            }

            if (calendarView === 'week') {
                const start = startOfWeek(parseKey(selectedKey));
                const end = addDays(start, 6);
                title.textContent = start.getDate() + ' ' + TaskStore.monthName(start.getMonth()) + ' - ' + end.getDate() + ' ' + TaskStore.monthName(end.getMonth()) + ' ' + end.getFullYear();
                return;
            }

            const date = parseKey(selectedKey);
            title.textContent = TaskStore.dayName(date.getDay()) + ', ' + date.getDate() + ' ' + TaskStore.monthName(date.getMonth()) + ' ' + date.getFullYear();
        }

        function updateViewButtons() {
            document.querySelectorAll('[data-view-btn]').forEach(button => {
                const active = button.dataset.viewBtn === calendarView;
                button.classList.toggle('bg-[#4e46e5]', active);
                button.classList.toggle('text-white', active);
                button.classList.toggle('shadow-sm', active);
                button.classList.toggle('text-gray-500', !active);
            });
        }

        function renderMonthView() {
            const grid = document.getElementById('calendarGrid');
            grid.innerHTML = '';

            const firstDay = new Date(viewYear, viewMonth, 1);
            const startOffset = (firstDay.getDay() + 6) % 7;
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

            for (let i = 0; i < startOffset; i++) {
                grid.appendChild(document.createElement('div'));
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const date = new Date(viewYear, viewMonth, day);
                const key = TaskStore.toKey(date);
                const dayTasks = tasksFor(key);
                const dayNotes = notesFor(key);
                const activeDeadlines = dayTasks.filter(task => task.status !== 'Selesai').length;
                const isToday = key === TaskStore.toKey(today);
                const isSelected = key === selectedKey;

                const cell = document.createElement('button');
                cell.type = 'button';
                cell.className = 'cal-day relative text-left rounded-xl border p-1.5 h-24 flex flex-col gap-1 overflow-hidden';
                cell.classList.add(
                    isSelected ? 'border-[#4e46e5] bg-[#eef2ff]' :
                    isToday ? 'border-indigo-200 bg-white' :
                    'border-gray-100 bg-white'
                );
                if (activeDeadlines >= 2 && !isSelected) {
                    cell.classList.add('ring-1', 'ring-amber-200');
                }
                if (activeDeadlines >= 2) {
                    cell.title = activeDeadlines + ' tenggat berdekatan pada tanggal ini';
                }

                const taskChips = dayTasks.slice(0, 2).map(taskChip).join('');
                const moreTasks = dayTasks.length > 2
                    ? `<span class="text-[8px] text-gray-400 leading-none">+${dayTasks.length - 2} tugas lagi</span>`
                    : '';

                const noteChips = dayNotes.slice(0, 1).map(n => {
                    return `<span class="w-full truncate text-[8px] leading-tight rounded px-1 py-0.5 ${cat(n.category).badge}" title="${escapeHtml(n.title)}">${escapeHtml(n.title)}</span>`;
                }).join('');
                const moreNotes = dayNotes.length > 1
                    ? `<span class="text-[8px] text-gray-400 leading-none">+${dayNotes.length - 1} agenda</span>`
                    : '';

                cell.innerHTML =
                    `<span class="inline-flex items-center justify-center text-[11px] font-semibold ${isToday ? 'w-5 h-5 rounded-full bg-[#4e46e5] text-white' : (isSelected ? 'text-[#4e46e5]' : 'text-gray-700')}">${day}</span>` +
                    (taskChips ? `<span class="flex flex-col gap-0.5 w-full">${taskChips}${moreTasks}</span>` : '') +
                    (noteChips ? `<span class="flex flex-col gap-0.5 w-full">${noteChips}${moreNotes}</span>` : '');

                cell.addEventListener('click', () => {
                    selectedKey = key;
                    renderCalendar();
                    renderAgenda();
                });

                grid.appendChild(cell);
            }
        }

        function renderWeekView() {
            const grid = document.getElementById('calendarGrid');
            const start = startOfWeek(parseKey(selectedKey));
            grid.innerHTML = '';

            for (let i = 0; i < 7; i++) {
                const date = addDays(start, i);
                const key = TaskStore.toKey(date);
                const dayTasks = tasksFor(key);
                const dayNotes = notesFor(key);
                const isToday = key === TaskStore.toKey(today);
                const isSelected = key === selectedKey;

                const cell = document.createElement('button');
                cell.type = 'button';
                cell.className = 'text-left rounded-xl border p-2 min-h-[10rem] flex flex-col gap-1.5 transition';
                cell.classList.add(
                    isSelected ? 'border-[#4e46e5] bg-[#eef2ff]' :
                    isToday ? 'border-indigo-200 bg-white' :
                    'border-gray-100 bg-white hover:bg-gray-50'
                );

                const taskChips = dayTasks.slice(0, 3).map(taskChip).join('');
                const noteChips = dayNotes.slice(0, 2).map(n => {
                    return `<span class="w-full truncate text-[8px] leading-tight rounded px-1 py-0.5 ${cat(n.category).badge}" title="${escapeHtml(n.title)}">${escapeHtml(n.title)}</span>`;
                }).join('');
                const hiddenTasks = Math.max(0, dayTasks.length - 3);
                const hiddenNotes = Math.max(0, dayNotes.length - 2);
                const more = (hiddenTasks + hiddenNotes) > 0
                    ? `<span class="text-[8px] text-gray-400 leading-none">+${hiddenTasks + hiddenNotes} agenda lagi</span>`
                    : '';

                cell.innerHTML =
                    `<span class="flex items-center justify-between gap-1">
                        <span class="text-[9px] font-semibold uppercase tracking-wide ${isToday ? 'text-[#4e46e5]' : 'text-gray-400'}">${TaskStore.dayName(date.getDay()).slice(0, 3)}</span>
                        <span class="text-sm font-bold ${isToday ? 'text-[#4e46e5]' : 'text-gray-700'}">${date.getDate()}</span>
                    </span>` +
                    (taskChips ? `<span class="flex flex-col gap-0.5 w-full">${taskChips}</span>` : '') +
                    (noteChips ? `<span class="flex flex-col gap-0.5 w-full">${noteChips}</span>` : '') +
                    more;

                cell.addEventListener('click', () => {
                    selectedKey = key;
                    renderCalendar();
                    renderAgenda();
                });

                grid.appendChild(cell);
            }
        }

        function renderDayView() {
            const grid = document.getElementById('calendarGrid');
            const dayTasks = tasksFor(selectedKey).slice().sort((a, b) => deadlineDate(a) - deadlineDate(b));
            const dayNotes = notesFor(selectedKey).slice().sort((a, b) => (a.time || '99.99').localeCompare(b.time || '99.99'));
            grid.innerHTML = '';

            if (!dayTasks.length && !dayNotes.length) {
                grid.innerHTML = `<div class="rounded-xl border border-dashed border-gray-200 bg-gray-50/60 px-4 py-10 text-center">
                    <p class="text-xs font-semibold text-gray-700">Tidak ada agenda pada tanggal ini</p>
                    <p class="text-[11px] text-gray-400 mt-1">Tambahkan agenda perkuliahan atau catatan lewat tombol Tambah Agenda.</p>
                </div>`;
                return;
            }

            dayTasks.forEach(task => {
                const u = urgency(task);
                const item = document.createElement('a');
                item.href = WORK_URL + '?id=' + encodeURIComponent(task.id);
                item.className = 'flex items-stretch gap-3 rounded-xl border ' + u.border + ' bg-white hover:bg-indigo-50/50 p-3 transition';
                item.innerHTML =
                    `<span class="w-1 rounded-full ${u.color}"></span>
                    <span class="w-10 pt-0.5 text-[10px] font-semibold text-gray-400 shrink-0">${deadlineTime(task)}</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-semibold text-gray-900">${escapeHtml(task.title)}</span>
                            <span class="${u.badge} text-[9px] font-semibold px-1.5 py-0.5 rounded-full">${u.label}</span>
                        </span>
                        <span class="block text-[10px] text-gray-400 mt-0.5">${escapeHtml(task.course)}${task.lecturer ? ' • ' + escapeHtml(task.lecturer) : ''} • ${escapeHtml(task.hours)} jam</span>
                    </span>
                    <span class="text-[10px] font-semibold text-gray-400 shrink-0">${daysText(task)}</span>`;
                grid.appendChild(item);
            });

            dayNotes.forEach(note => {
                const c = cat(note.category);
                const item = document.createElement('div');
                item.className = 'flex items-stretch gap-3 rounded-xl border ' + c.border + ' bg-white p-3';
                item.innerHTML =
                    `<span class="w-1 rounded-full ${c.dot}"></span>
                    <span class="w-10 pt-0.5 text-[10px] font-semibold text-gray-400 shrink-0">${escapeHtml(note.time || '--.--')}</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-semibold text-gray-900">${escapeHtml(note.title)}</span>
                            <span class="${c.badge} text-[9px] font-semibold px-1.5 py-0.5 rounded-full">${c.label}</span>
                        </span>
                        ${note.description ? `<span class="block text-[10px] text-gray-500 mt-0.5">${escapeHtml(note.description)}</span>` : ''}
                    </span>`;
                grid.appendChild(item);
            });
        }

        function renderCalendar() {
            updatePeriodTitle();
            updateViewButtons();
            document.getElementById('monthWeekdays').classList.toggle('hidden', calendarView !== 'month');

            const grid = document.getElementById('calendarGrid');
            if (calendarView === 'month') {
                grid.className = 'grid grid-cols-7 gap-1.5';
                renderMonthView();
            } else if (calendarView === 'week') {
                grid.className = 'grid grid-cols-1 md:grid-cols-7 gap-2';
                renderWeekView();
            } else {
                grid.className = 'space-y-2';
                renderDayView();
            }

            renderSummary();
        }

        function setView(view) {
            calendarView = view;
            const date = parseKey(selectedKey);
            viewYear = date.getFullYear();
            viewMonth = date.getMonth();
            renderCalendar();
            renderAgenda();
        }

        function renderAgenda() {
            const list = document.getElementById('agendaList');
            const notesList = document.getElementById('notesList');
            const empty = document.getElementById('agendaEmpty');
            const dayTasks = tasksFor(selectedKey);
            const dayNotes = notesFor(selectedKey);
            const parts = selectedKey.split('-').map(Number);
            const dateObj = new Date(parts[0], parts[1] - 1, parts[2]);

            document.getElementById('agendaDate').textContent = TaskStore.dayName(dateObj.getDay()) + ', ' + dateObj.getDate() + ' ' + TaskStore.monthName(dateObj.getMonth()) + ' ' + dateObj.getFullYear();
            document.getElementById('agendaCount').textContent = dayTasks.length + ' tugas · ' + dayNotes.length + ' agenda';

            list.innerHTML = '';
            notesList.innerHTML = '';

            if (dayTasks.length === 0 && dayNotes.length === 0) {
                empty.classList.remove('hidden');
                document.getElementById('notesSection').classList.add('hidden');
                return;
            }
            empty.classList.add('hidden');
            document.getElementById('notesSection').classList.remove('hidden');

            dayTasks.forEach(task => {
                const u = urgency(task);
                const item = document.createElement('a');
                item.href = WORK_URL + '?id=' + encodeURIComponent(task.id);
                item.className = `block rounded-xl border ${u.border} bg-gray-50/60 hover:bg-indigo-50/50 p-3 transition`;
                item.innerHTML =
                    `<div class="flex items-center justify-between mb-1">
                        <span class="${u.badge} text-[10px] font-semibold px-2 py-0.5 rounded-full">${u.label}</span>
                        <span class="text-[10px] text-gray-400">${daysText(task)} · ${deadlineTime(task)}</span>
                    </div>
                    <p class="text-xs font-semibold text-gray-900">${escapeHtml(task.title)}</p>
                    <p class="text-[11px] text-gray-400">${escapeHtml(task.course)}${task.lecturer ? ' • ' + escapeHtml(task.lecturer) : ''} • ${escapeHtml(task.hours)} jam</p>`;
                list.appendChild(item);
            });

            dayNotes.forEach(note => {
                const c = cat(note.category);
                const item = document.createElement('div');
                item.className = `rounded-xl border ${c.border} bg-gray-50/60 p-2.5`;
                item.innerHTML =
                    `<div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <span class="${c.badge} text-[9px] font-semibold px-1.5 py-0.5 rounded-full">${c.label}</span>
                            <p class="text-xs font-semibold text-gray-900 mt-1">${escapeHtml(note.title)}</p>
                            ${note.time ? `<p class="text-[10px] text-gray-400">${escapeHtml(note.time)}</p>` : ''}
                            ${note.description ? `<p class="text-[10px] text-gray-500 mt-0.5">${escapeHtml(note.description)}</p>` : ''}
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            <button onclick="openNoteModal('${note.id}')" class="p-1 rounded-lg text-gray-400 hover:bg-gray-100 transition" title="Ubah">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            <button onclick="quickDeleteNote('${note.id}')" class="p-1 rounded-lg text-red-400 hover:bg-red-50 transition" title="Hapus">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>`;
                notesList.appendChild(item);
            });
        }

        function renderUpcoming() {
            const list = document.getElementById('upcomingList');
            const upcoming = tasks()
                .filter(t => t.status !== 'Selesai')
                .slice()
                .sort((a, b) => deadlineDate(a) - deadlineDate(b))
                .slice(0, 6);

            document.getElementById('upcomingCount').textContent = upcoming.length;
            list.innerHTML = '';

            if (!upcoming.length) {
                list.innerHTML = '<p class="text-[11px] text-gray-400">Belum ada tenggat aktif. Tambahkan tugas lewat menu Kelola Tugas.</p>';
                return;
            }

            upcoming.forEach(task => {
                const u = urgency(task);
                const item = document.createElement('a');
                item.href = WORK_URL + '?id=' + encodeURIComponent(task.id);
                item.className = `flex items-start gap-2.5 rounded-xl border ${u.border} bg-gray-50/60 hover:bg-indigo-50/50 p-2.5 transition`;
                item.innerHTML =
                    `<span class="mt-1 w-2 h-2 rounded-full shrink-0 ${u.color}"></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-gray-900 truncate">${escapeHtml(task.title)}</p>
                        <p class="text-[10px] text-gray-400 truncate">${escapeHtml(task.course)} • ${TaskStore.formatDateTime(task.deadline)}</p>
                    </div>
                    <span class="${u.badge} text-[9px] font-semibold px-1.5 py-0.5 rounded-full shrink-0">${daysText(task)}</span>`;
                list.appendChild(item);
            });
        }

        function renderSummary() {
            const summary = document.getElementById('monthSummary');
            const title = document.getElementById('summaryTitle');
            const todayKey = TaskStore.toKey(today);
            let rangeTasks;
            let rangeNotes;
            let periodLabel;

            if (calendarView === 'month') {
                rangeTasks = tasks().filter(t => {
                    const d = deadlineDate(t);
                    return d.getFullYear() === viewYear && d.getMonth() === viewMonth;
                });
                rangeNotes = CalendarStore.countForMonth(viewYear, viewMonth);
                periodLabel = 'pada ' + TaskStore.monthName(viewMonth) + ' ' + viewYear;
                title.textContent = 'Ringkasan bulan ini';
            } else if (calendarView === 'week') {
                const start = startOfWeek(parseKey(selectedKey));
                const end = addDays(start, 6);
                rangeTasks = tasksBetween(TaskStore.toKey(start), TaskStore.toKey(end));
                rangeNotes = notesBetween(TaskStore.toKey(start), TaskStore.toKey(end)).length;
                periodLabel = 'pada minggu ini';
                title.textContent = 'Ringkasan minggu ini';
            } else {
                rangeTasks = tasksFor(selectedKey);
                rangeNotes = notesFor(selectedKey).length;
                periodLabel = 'pada ' + selectedKey.split('-').reverse().join('/');
                title.textContent = selectedKey === todayKey ? 'Ringkasan hari ini' : 'Ringkasan hari terpilih';
            }

            const totalHours = rangeTasks.reduce((sum, t) => sum + (Number(t.hours) || 0), 0);
            const done = rangeTasks.filter(t => t.status === 'Selesai').length;
            const active = rangeTasks.filter(t => t.status !== 'Selesai').length;
            summary.textContent = IS_DOSEN
                ? `${rangeTasks.length} deadline & ${rangeNotes} agenda ${periodLabel}, ${done} tugas selesai, ${active} masih aktif. Total estimasi ${totalHours} jam pengerjaan.`
                : `${rangeTasks.length} deadline & ${rangeNotes} agenda ${periodLabel}, ${done} tugas sudah terkumpul, ${active} masih aktif. Total estimasi ${totalHours} jam belajar.`;

            if (calendarView === 'day' && selectedKey === todayKey) {
                summary.textContent += ' Fokus pada tenggat terdekat hari ini.';
            }
        }

        function renderReminders() {
            const banner = document.getElementById('deadlineReminder');
            const warning = document.getElementById('deadlineWarning');
            const active = tasks().filter(t => t.status !== 'Selesai');
            const todayKey = TaskStore.toKey(today);
            const overdue = active.filter(t => TaskStore.toKey(deadlineDate(t)) < todayKey);
            const dueToday = active.filter(t => TaskStore.toKey(deadlineDate(t)) === todayKey);
            const dueSoon = active.filter(t => {
                const diff = daysUntil(TaskStore.toKey(deadlineDate(t)));
                return diff >= 1 && diff <= 3;
            });
            const near = active.filter(t => {
                const diff = daysUntil(TaskStore.toKey(deadlineDate(t)));
                return diff >= 0 && diff <= 3;
            });

            if (!overdue.length && !dueToday.length && !dueSoon.length) {
                banner.classList.add('hidden');
                warning.classList.add('hidden');
                return;
            }

            let tone = 'border-amber-200 bg-amber-50 text-amber-700';
            let title = dueSoon.length + ' tenggat dalam 3 hari ke depan';
            if (overdue.length) {
                tone = 'border-red-200 bg-red-50 text-red-700';
                title = overdue.length + ' tugas sudah lewat deadline';
            } else if (dueToday.length) {
                tone = 'border-red-200 bg-red-50 text-red-700';
                title = dueToday.length + ' tugas jatuh tempo hari ini';
            }

            const focus = overdue.concat(dueToday).concat(dueSoon).slice(0, 3);
            const detail = focus.map(t => `${t.title} (${daysText(t)})`).join(' · ');
            banner.className = 'rounded-2xl border px-5 py-4 flex flex-col sm:flex-row sm:items-start gap-3 ' + tone;
            banner.innerHTML =
                `<span class="w-8 h-8 rounded-xl bg-white/70 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </span>
                <span class="min-w-0">
                    <span class="block text-xs font-bold">${escapeHtml(title)}</span>
                    <span class="block text-[11px] opacity-80 mt-0.5">${escapeHtml(detail)}${focus.length < overdue.concat(dueToday, dueSoon).length ? ' dan lainnya' : ''}</span>
                </span>
                <span class="sm:ml-auto shrink-0 text-[10px] font-semibold bg-white/70 rounded-full px-2.5 py-1">${near.length} dalam 3 hari</span>`;
            banner.classList.remove('hidden');

            if (near.length >= 2) {
                warning.innerHTML = `<span class="font-bold">Peringatan:</span> ${near.length} tenggat berdekatan (≤3 hari). Prioritaskan: ${near.slice(0, 3).map(t => escapeHtml(t.title)).join(', ')}${near.length > 3 ? ', dll.' : ''}.`;
                warning.classList.remove('hidden');
            } else {
                warning.classList.add('hidden');
            }
        }

        function changePeriod(step) {
            if (calendarView === 'month') {
                viewMonth += step;
                if (viewMonth < 0) { viewMonth = 11; viewYear--; }
                if (viewMonth > 11) { viewMonth = 0; viewYear++; }
                const day = Math.min(parseKey(selectedKey).getDate(), new Date(viewYear, viewMonth + 1, 0).getDate());
                selectedKey = TaskStore.toKey(new Date(viewYear, viewMonth, day));
                renderAgenda();
            } else {
                const days = calendarView === 'week' ? step * 7 : step;
                selectedKey = TaskStore.toKey(addDays(parseKey(selectedKey), days));
                const date = parseKey(selectedKey);
                viewYear = date.getFullYear();
                viewMonth = date.getMonth();
                renderAgenda();
            }
            renderCalendar();
        }

        function goToToday() {
            viewYear = today.getFullYear();
            viewMonth = today.getMonth();
            selectedKey = TaskStore.toKey(today);
            renderCalendar();
            renderAgenda();
        }

        function openNoteModal(noteId) {
            editingNoteId = noteId || null;
            const note = noteId ? CalendarStore.get(noteId) : null;
            document.getElementById('noteModalTitle').textContent = note ? 'Ubah Agenda' : 'Tambah Agenda';
            document.getElementById('noteTitle').value = note ? note.title : '';
            document.getElementById('noteCategory').value = note ? note.category : 'kuliah';
            document.getElementById('noteDate').value = note ? note.date : selectedKey;
            document.getElementById('noteTime').value = note && note.time ? note.time : '';
            document.getElementById('noteDescription').value = note ? (note.description || '') : '';
            document.getElementById('noteDelete').classList.toggle('hidden', !note);
            document.getElementById('noteModal').classList.remove('hidden');
        }

        function closeNoteModal() {
            document.getElementById('noteModal').classList.add('hidden');
            editingNoteId = null;
        }

        function saveNote() {
            const title = document.getElementById('noteTitle').value.trim();
            if (!title) {
                alert('Judul agenda wajib diisi.');
                return;
            }
            const payload = {
                date: document.getElementById('noteDate').value || selectedKey,
                title: title,
                category: document.getElementById('noteCategory').value,
                time: document.getElementById('noteTime').value,
                description: document.getElementById('noteDescription').value.trim()
            };
            if (editingNoteId) {
                CalendarStore.update(editingNoteId, payload);
            } else {
                CalendarStore.add(payload);
            }
            selectedKey = payload.date;
            closeNoteModal();
            refreshAll();
        }

        function deleteNote() {
            if (!editingNoteId) { return; }
            if (!confirm('Hapus agenda ini?')) { return; }
            CalendarStore.remove(editingNoteId);
            closeNoteModal();
            refreshAll();
        }

        function quickDeleteNote(noteId) {
            if (!confirm('Hapus agenda ini?')) { return; }
            CalendarStore.remove(noteId);
            refreshAll();
        }

        function tickClock() {
            const now = new Date();
            document.getElementById('clock').textContent = TaskStore.formatLongDate(now) + ' · ' + now.toLocaleTimeString('id-ID');
        }

        function refreshAll() {
            const countEl = document.getElementById('sidebarCount');
            if (countEl) { countEl.textContent = tasks().filter(t => t.status !== 'Selesai').length; }
            renderCalendar();
            renderUpcoming();
            renderReminders();
            renderAgenda();
        }

        refreshAll();
        tickClock();
        setInterval(tickClock, 1000);
        setInterval(refreshAll, 30000);
        window.addEventListener('storage', refreshAll);
        window.addEventListener('focus', refreshAll);
    </script>
</body>
</html>
