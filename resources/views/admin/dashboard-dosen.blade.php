<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskPulse AI - Dashboard Dosen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/settings.js') }}"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-transition { transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1); }

        .tab-btn { transition: all 0.2s ease; }
        .tab-btn-active {
            background-color: #4e46e5;
            color: #ffffff;
            box-shadow: 0 6px 16px -6px rgba(78, 70, 229, 0.6);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 10px;
            font-weight: 600;
            line-height: 1;
            padding: 4px 9px;
            border-radius: 9999px;
            white-space: nowrap;
        }
        .badge-success { background: #ecfdf5; color: #059669; }
        .badge-warning { background: #fffbeb; color: #d97706; }
        .badge-danger { background: #fef2f2; color: #e11d48; }
        .badge-info { background: #eef2ff; color: #4e46e5; }
        .badge-muted { background: #f3f4f6; color: #6b7280; }

        .field-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .field-input {
            width: 100%;
            padding: 8px 12px;
            font-size: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #ffffff;
            color: #111827;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .field-input:focus {
            border-color: #4e46e5;
            box-shadow: 0 0 0 3px rgba(78, 70, 229, 0.12);
        }

        .empty-state {
            border: 1px dashed #e5e7eb;
            border-radius: 16px;
            padding: 40px 24px;
            text-align: center;
            color: #9ca3af;
            font-size: 12px;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-panel { animation: slideDown 0.22s ease-out; }
    </style>
</head>
<body class="bg-[#f8fafc] min-h-screen flex text-gray-800">

    <!-- SIDEBAR KIRI -->
    @include('partials.dosen-sidebar', ['active' => 'dashboard'])

    <!-- KONTEN UTAMA -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <header class="bg-white border-b border-gray-100 h-16 px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="text-xs text-gray-400 flex items-center gap-2">
                <span>Dosen</span>
                <span>/</span>
                <span class="font-semibold text-gray-800">Dashboard Dosen</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="bg-amber-50 text-amber-600 text-[10px] font-bold px-2.5 py-1 rounded-full">DOSEN</span>
                <div class="w-8 h-8 rounded-full bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center font-bold text-xs">{{ strtoupper(substr($currentUser->name, 0, 2)) }}</div>
            </div>
        </header>

        <div class="p-8 space-y-6">
            <!-- Greeting -->
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">Dashboard Dosen</h1>
                    <p class="text-xs text-gray-500">Selamat datang, {{ $currentUser->name }}. Pantau kehadiran dan pengumpulan mahasiswa; input tugas baru dan absensi lewat halaman Kelola Tugas.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[10px] font-semibold text-gray-400">Tahun Akademik 2026/2027</span>
                    <span class="badge badge-success">Ganjil</span>
                </div>
            </div>

            <!-- 4 Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs text-gray-500 font-medium">Total Mahasiswa</span>
                        <div class="w-7 h-7 bg-indigo-50 text-[#4e46e5] rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0v7m0 0l-3-2m3 2l3-2"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900">{{ $totalMahasiswa }}</div>
                    <p class="text-[11px] text-gray-400">Akun mahasiswa terdaftar</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs text-gray-500 font-medium">Tugas Saya</span>
                        <div class="w-7 h-7 bg-amber-50 text-amber-500 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                    </div>
                    <div id="statTotalTugas" class="text-3xl font-bold text-gray-900">0</div>
                    <p class="text-[11px] text-gray-400">Tugas yang Anda unggah</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs text-gray-500 font-medium">Pengumpulan Masuk</span>
                        <div class="w-7 h-7 bg-emerald-50 text-emerald-500 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </div>
                    <div id="statTerkumpul" class="text-3xl font-bold text-gray-900">0</div>
                    <p class="text-[11px] text-emerald-600 font-medium">Mahasiswa sudah mengumpulkan</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs text-gray-500 font-medium">Belum Mengumpulkan</span>
                        <div class="w-7 h-7 bg-rose-50 text-rose-500 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div id="statBelum" class="text-3xl font-bold text-gray-900">0</div>
                    <p class="text-[11px] text-gray-400">Perlu ditindaklanjuti</p>
                </div>
            </div>

            <!-- MONITORING MAHASISWA -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Mahasiswa</h2>
                    <p class="text-xs text-gray-500">Pantau kehadiran dan status pengumpulan. Input tugas baru &amp; absensi dilakukan di halaman Kelola Tugas.</p>
                </div>
                <a href="{{ route('tugas.kelola') }}" class="inline-flex items-center justify-center gap-2 bg-[#4e46e5] hover:bg-[#4338ca] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition shadow-md shadow-indigo-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Kelola Tugas &amp; Absensi
                </a>
            </div>

            <section class="space-y-4">
                <div class="flex items-center justify-end gap-2 text-[10px] text-gray-500">
                    <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> Sudah</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-amber-500"></span> Terlambat</span>
                    <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Belum</span>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                        <div class="md:col-span-4">
                            <label class="field-label" for="studentSearch">Cari mahasiswa</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"></path></svg>
                                </span>
                                <input id="studentSearch" type="text" oninput="setStudentSearch(this.value)" class="field-input pl-9" placeholder="Nama, email, atau tugas...">
                            </div>
                        </div>
                        <div class="md:col-span-4">
                            <label class="field-label" for="studentTaskFilter">Filter tugas</label>
                            <select id="studentTaskFilter" onchange="setStudentTaskFilter(this.value)" class="field-input">
                                <option value="all">Semua tugas</option>
                            </select>
                        </div>
                        <div class="md:col-span-4">
                            <label class="field-label" for="studentStatusFilter">Status pengumpulan</label>
                            <select id="studentStatusFilter" onchange="setStudentStatusFilter(this.value)" class="field-input">
                                <option value="all">Semua status</option>
                                <option value="submitted">Sudah mengumpulkan</option>
                                <option value="pending">Belum mengumpulkan</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                        <div>
                            <h3 class="text-sm font-bold text-gray-900">Kehadiran &amp; pengumpulan</h3>
                            <p id="studentTableSubtitle" class="text-[11px] text-gray-400">—</p>
                        </div>
                        <span id="studentRowCount" class="badge badge-info">0 data</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead>
                                <tr class="text-left text-[10px] uppercase tracking-wider text-gray-400 bg-gray-50/60 border-b border-gray-100">
                                    <th class="px-6 py-3 font-semibold">Mahasiswa</th>
                                    <th class="px-4 py-3 font-semibold">Tugas</th>
                                    <th class="px-4 py-3 font-semibold">Kehadiran</th>
                                    <th class="px-4 py-3 font-semibold">Status</th>
                                    <th class="px-4 py-3 font-semibold">Waktu Kumpul</th>
                                    <th class="px-6 py-3 font-semibold">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody id="studentTableBody" class="divide-y divide-gray-50"></tbody>
                        </table>
                    </div>

                    <div class="px-6 py-3 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-[11px] text-gray-500">
                        <span id="studentSummary">Belum ada data.</span>
                        <span id="studentSummaryRight">—</span>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script src="{{ asset('js/task-store.js') }}"></script>
    <script>
        const CURRENT_USER = @json(['id' => $currentUser->id, 'name' => $currentUser->name]);
        const STUDENTS = @json($mahasiswaList);

        let studentTaskFilter = 'all';
        let studentStatusFilter = 'all';
        let studentSearch = '';

        function escapeHtml(value) {
            return String(value === undefined || value === null ? '' : value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function hashString(value) {
            let hash = 0;
            for (let i = 0; i < value.length; i++) {
                hash = ((hash << 5) - hash) + value.charCodeAt(i);
                hash |= 0;
            }
            return Math.abs(hash);
        }

        function initials(name) {
            return String(name || '?').split(' ').filter(Boolean).slice(0, 2).map((part) => part[0]).join('').toUpperCase();
        }

        function formatDateTime(iso) {
            const date = new Date(iso);
            return date.toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
        }

        function isPastDeadline(task) {
            return Date.now() > new Date(task.deadline).getTime();
        }

        function myTasks() {
            return TaskStore.all().filter((task) => {
                return task.ownerId === CURRENT_USER.id || task.lecturer === CURRENT_USER.name;
            });
        }

        function studentTaskState(student, task) {
            const seed = hashString(String(student.id) + '|' + String(task.id));
            const submitted = seed % 5 !== 0;
            const recordedAttendance = window.TaskStore && TaskStore.attendanceFor
                ? TaskStore.attendanceFor(task.id)[student.id]
                : '';
            let present = seed % 8 !== 0;
            let izin = present && seed % 11 === 0;
            const late = submitted && isPastDeadline(task) && seed % 7 === 0;

            const deadlineMs = new Date(task.deadline).getTime();
            const base = Math.min(Date.now(), deadlineMs);
            const submittedAt = submitted ? new Date(base - ((seed % 48) + 1) * 3600000) : null;

            let attendance = present ? 'Hadir' : 'Tidak Hadir';
            if (izin) {
                attendance = 'Izin';
            }

            if (recordedAttendance) {
                attendance = recordedAttendance;
                present = recordedAttendance === 'Hadir';
                izin = recordedAttendance === 'Izin' || recordedAttendance === 'Sakit';
            }

            let status = submitted ? 'Sudah Mengumpulkan' : 'Belum Mengumpulkan';
            if (late) {
                status = 'Terlambat';
            }

            const note = recordedAttendance
                ? (recordedAttendance === 'Hadir'
                    ? (submitted
                        ? (late ? 'Mengumpulkan melewati deadline' : 'Mengumpulkan tepat waktu')
                        : 'Hadir, tetapi belum mengumpulkan')
                    : 'Absensi: ' + recordedAttendance)
                : (!present
                    ? 'Belum join / absensi tidak tercatat'
                    : (submitted
                        ? (late ? 'Mengumpulkan melewati deadline' : 'Mengumpulkan tepat waktu')
                        : 'Hadir, tetapi belum mengumpulkan'));

            return { submitted, attendance, status, late, submittedAt, note };
        }

        function taskSubmissionStats(task) {
            const total = STUDENTS.length;
            const submitted = STUDENTS.filter((student) => studentTaskState(student, task).submitted).length;
            const percent = total ? Math.round((submitted / total) * 100) : 0;
            return { submitted, total, percent };
        }

        function setStudentSearch(value) {
            studentSearch = value.toLowerCase().trim();
            renderStudents();
        }

        function setStudentTaskFilter(value) {
            studentTaskFilter = value;
            renderStudents();
        }

        function setStudentStatusFilter(value) {
            studentStatusFilter = value;
            renderStudents();
        }

        function renderStats() {
            const tasks = myTasks();
            let totalSubmitted = 0;

            tasks.forEach((task) => {
                totalSubmitted += taskSubmissionStats(task).submitted;
            });

            const expected = tasks.length * STUDENTS.length;
            const pending = Math.max(expected - totalSubmitted, 0);

            document.getElementById('statTotalTugas').textContent = tasks.length;
            document.getElementById('statTerkumpul').textContent = totalSubmitted;
            document.getElementById('statBelum').textContent = pending;
        }

        function populateTaskFilter(tasks) {
            const select = document.getElementById('studentTaskFilter');
            const options = ['<option value="all">Semua tugas (' + tasks.length + ')</option>'].concat(
                tasks.map((task) => '<option value="' + escapeHtml(task.id) + '">' + escapeHtml(task.title) + '</option>')
            );
            select.innerHTML = options.join('');

            if (tasks.some((task) => task.id === studentTaskFilter)) {
                select.value = studentTaskFilter;
            } else {
                studentTaskFilter = 'all';
                select.value = 'all';
            }
        }

        function renderStudents() {
            const tasks = myTasks();
            const body = document.getElementById('studentTableBody');
            const rows = [];
            populateTaskFilter(tasks);

            if (!tasks.length) {
                body.innerHTML = '<tr><td colspan="6" class="px-6 py-10 text-center text-xs text-gray-400">Belum ada tugas milik Anda. Tambahkan tugas lewat menu Kelola Tugas untuk melihat data mahasiswa.</td></tr>';
                document.getElementById('studentRowCount').textContent = '0 data';
                document.getElementById('studentTableSubtitle').textContent = 'Belum ada tugas yang diunggah.';
                document.getElementById('studentSummary').textContent = 'Belum ada data.';
                document.getElementById('studentSummaryRight').textContent = '—';
                return;
            }

            let taskFilterLabel = 'semua tugas';
            if (studentTaskFilter !== 'all') {
                const selected = tasks.filter((task) => task.id === studentTaskFilter)[0];
                if (selected) {
                    taskFilterLabel = selected.title;
                }
            }

            tasks.forEach((task) => {
                if (studentTaskFilter !== 'all' && task.id !== studentTaskFilter) {
                    return;
                }

                STUDENTS.forEach((student) => {
                    const state = studentTaskState(student, task);
                    if (studentStatusFilter === 'submitted' && !state.submitted) {
                        return;
                    }
                    if (studentStatusFilter === 'pending' && state.submitted) {
                        return;
                    }

                    const haystack = (student.name + ' ' + student.email + ' ' + task.title + ' ' + task.course).toLowerCase();
                    if (studentSearch && haystack.indexOf(studentSearch) === -1) {
                        return;
                    }

                    rows.push({ student, task, state });
                });
            });

            rows.sort((a, b) => a.student.name.localeCompare(b.student.name) || a.task.title.localeCompare(b.task.title));

            const submittedCount = rows.filter((row) => row.state.submitted).length;
            const pendingCount = rows.length - submittedCount;

            document.getElementById('studentRowCount').textContent = rows.length + ' data';
            document.getElementById('studentTableSubtitle').textContent = 'Menampilkan data untuk ' + taskFilterLabel + '.';
            document.getElementById('studentSummary').textContent = rows.length + ' data ditampilkan dari ' + (tasks.length * STUDENTS.length) + ' kemungkinan.';
            document.getElementById('studentSummaryRight').textContent = submittedCount + ' sudah mengumpulkan \u00b7 ' + pendingCount + ' belum';

            if (!rows.length) {
                body.innerHTML = '<tr><td colspan="6" class="px-6 py-10 text-center text-xs text-gray-400">Tidak ada data yang cocok dengan filter.</td></tr>';
                return;
            }

            body.innerHTML = rows.map((row) => {
                const state = row.state;

                let attendanceBadge = 'badge-success';
                if (state.attendance === 'Izin' || state.attendance === 'Sakit') {
                    attendanceBadge = 'badge-warning';
                } else if (state.attendance === 'Tidak Hadir') {
                    attendanceBadge = 'badge-danger';
                }

                let statusBadge = 'badge-success';
                if (state.late) {
                    statusBadge = 'badge-warning';
                } else if (!state.submitted) {
                    statusBadge = 'badge-danger';
                }

                return ''
                    + '<tr class="hover:bg-gray-50/70 transition">'
                    + '  <td class="px-6 py-3">'
                    + '    <div class="flex items-center gap-2.5">'
                    + '      <div class="w-8 h-8 rounded-lg bg-indigo-50 text-[#4e46e5] flex items-center justify-center font-bold text-[10px] shrink-0">' + escapeHtml(initials(row.student.name)) + '</div>'
                    + '      <div class="min-w-0">'
                    + '        <p class="font-semibold text-gray-900 truncate">' + escapeHtml(row.student.name) + '</p>'
                    + '        <p class="text-[10px] text-gray-400 truncate">' + escapeHtml(row.student.email) + '</p>'
                    + '      </div>'
                    + '    </div>'
                    + '  </td>'
                    + '  <td class="px-4 py-3">'
                    + '    <p class="font-medium text-gray-800">' + escapeHtml(row.task.title) + '</p>'
                    + '    <p class="text-[10px] text-gray-400">' + escapeHtml(row.task.course) + ' &middot; ' + escapeHtml(row.task.courseCode || '-') + '</p>'
                    + '  </td>'
                    + '  <td class="px-4 py-3"><span class="badge ' + attendanceBadge + '">' + state.attendance + '</span></td>'
                    + '  <td class="px-4 py-3"><span class="badge ' + statusBadge + '">' + state.status + '</span></td>'
                    + '  <td class="px-4 py-3 text-gray-500">' + (state.submittedAt ? formatDateTime(state.submittedAt) : '&mdash;') + '</td>'
                    + '  <td class="px-6 py-3 text-gray-500">' + state.note + '</td>'
                    + '</tr>';
            }).join('');
        }

        function renderAll() {
            renderStats();
            renderStudents();
        }

        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-6 right-6 z-[60] bg-gray-900 text-white text-xs font-medium px-4 py-3 rounded-xl shadow-lg flex items-center gap-2';
            toast.innerHTML = '<svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' + message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3200);
        }

        renderAll();

        window.addEventListener('storage', renderAll);
    </script>
</body>
</html>
