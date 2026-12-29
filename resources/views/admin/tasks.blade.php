<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskPulse AI - Kelola Tugas</title>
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
    @include('partials.dosen-sidebar', ['active' => 'kelola-tugas'])

    <!-- KONTEN UTAMA -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <header class="bg-white border-b border-gray-100 h-16 px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="text-xs text-gray-400 flex items-center gap-2">
                <span>Dosen</span>
                <span>/</span>
                <span class="font-semibold text-gray-800">Kelola Tugas</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2.5 py-1 rounded-full">DOSEN</span>
                <div class="w-8 h-8 rounded-full bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center font-bold text-xs">{{ strtoupper(substr($currentUser->name, 0, 2)) }}</div>
            </div>
        </header>

        <div class="p-8 space-y-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 mb-1">Kelola Tugas &amp; Absensi</h1>
                <p class="text-xs text-gray-500">Satu tempat untuk mengunggah tugas baru dan mencatat kehadiran mahasiswa.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Form Tambah -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm sticky top-24">
                        <h2 class="text-sm font-bold text-gray-900 mb-4">Tambah Tugas</h2>
                        <div class="space-y-3 text-xs">
                            <div>
                                <label class="block font-semibold text-gray-700 mb-1.5">Nama tugas</label>
                                <input id="title" type="text" class="w-full px-3 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5]" placeholder="Contoh: Laporan Praktikum 3">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-semibold text-gray-700 mb-1.5">Mata kuliah</label>
                                    <input id="course" type="text" class="w-full px-3 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5]" placeholder="Basis Data">
                                </div>
                                <div>
                                    <label class="block font-semibold text-gray-700 mb-1.5">Kode</label>
                                    <input id="courseCode" type="text" class="w-full px-3 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5]" placeholder="IF2223">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-semibold text-gray-700 mb-1.5">Jenis</label>
                                    <input id="type" type="text" class="w-full px-3 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5]" placeholder="Tugas Individu">
                                </div>
                                <div>
                                    <label class="block font-semibold text-gray-700 mb-1.5">Kesulitan</label>
                                    <select id="difficulty" class="w-full px-3 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5]">
                                        <option>Mudah</option>
                                        <option selected>Sedang</option>
                                        <option>Sulit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block font-semibold text-gray-700 mb-1.5">Deadline</label>
                                    <input id="deadline" type="datetime-local" class="w-full px-3 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5]">
                                </div>
                                <div>
                                    <label class="block font-semibold text-gray-700 mb-1.5">Estimasi (jam)</label>
                                    <input id="hours" type="number" min="0.5" step="0.5" value="2" class="w-full px-3 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5]">
                                </div>
                            </div>
                            <div>
                                <label class="block font-semibold text-gray-700 mb-1.5">Deskripsi</label>
                                <textarea id="description" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5]" placeholder="Jelaskan instruksi singkat tugas..."></textarea>
                            </div>
                            <p id="formError" class="hidden text-red-500 text-[11px]"></p>
                            <button onclick="saveTask()" class="w-full bg-[#4e46e5] hover:bg-[#4338ca] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition">Unggah Tugas</button>
                        </div>
                    </div>
                </div>

                <!-- Daftar Tugas -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h2 class="text-sm font-bold text-gray-900">Tugas terunggah</h2>
                                <p class="text-[11px] text-gray-400">Hanya tugas yang Anda unggah yang ditampilkan di sini.</p>
                            </div>
                            <span id="taskCount" class="text-[10px] font-semibold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-full">—</span>
                        </div>
                        <div id="taskList" class="space-y-3"></div>
                    </div>
                </div>
            </div>

            <!-- Absensi Mahasiswa -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 px-6 py-4 border-b border-gray-100">
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Absensi Mahasiswa</h2>
                        <p class="text-[11px] text-gray-400">Pilih tugas milik Anda, lalu catat kehadiran mahasiswa.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <select id="attendanceTask" onchange="renderAttendance()" class="px-3 py-2 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-[#4e46e5]"></select>
                        <button type="button" onclick="markAllPresent()" class="text-[11px] font-semibold text-[#4e46e5] bg-indigo-50 hover:bg-indigo-100 px-3 py-2 rounded-xl transition">Tandai semua hadir</button>
                    </div>
                </div>

                <div id="attendanceSummary" class="px-6 py-3 border-b border-gray-100 text-[11px] text-gray-500">Belum ada tugas yang dipilih.</div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="text-left text-[10px] uppercase tracking-wider text-gray-400 bg-gray-50/60 border-b border-gray-100">
                                <th class="px-6 py-3 font-semibold">Mahasiswa</th>
                                <th class="px-4 py-3 font-semibold">Kehadiran</th>
                                <th class="px-4 py-3 font-semibold">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="attendanceBody" class="divide-y divide-gray-50"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="{{ asset('js/task-store.js') }}"></script>
    <script>
        const CURRENT_USER = @json(['id' => $currentUser->id, 'name' => $currentUser->name]);
        const STUDENTS = @json($mahasiswaList);
        let attendanceTaskId = '';

        function defaultSteps() {
            return [
                { title: 'Baca ulang instruksi tugas', note: 'Pahami kriteria penilaian.', minutes: 20, done: false },
                { title: 'Kerjakan bagian inti', note: 'Fokus pada bagian yang paling menentukan nilai.', minutes: 60, done: false },
                { title: 'Periksa ulang sebelum dikumpulkan', note: 'Cek kesalahan sebelum mengumpulkan.', minutes: 20, done: false }
            ];
        }

        function escapeHtml(value) {
            return String(value === undefined || value === null ? '' : value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function myTasks() {
            return TaskStore.all().filter((task) => {
                return task.ownerId === CURRENT_USER.id || task.lecturer === CURRENT_USER.name;
            });
        }

        function saveTask() {
            const title = document.getElementById('title').value.trim();
            const course = document.getElementById('course').value.trim();
            const errorEl = document.getElementById('formError');

            if (!title || !course) {
                errorEl.textContent = 'Nama tugas dan mata kuliah wajib diisi.';
                errorEl.classList.remove('hidden');
                return;
            }
            errorEl.classList.add('hidden');

            const deadlineRaw = document.getElementById('deadline').value;
            const deadline = deadlineRaw ? new Date(deadlineRaw).toISOString() : new Date(Date.now() + 3 * 86400000).toISOString();

            TaskStore.addTask({
                id: 'task-' + Date.now(),
                title: title,
                course: course,
                courseCode: document.getElementById('courseCode').value.trim() || '-',
                lecturer: CURRENT_USER.name,
                ownerId: CURRENT_USER.id,
                type: document.getElementById('type').value.trim() || 'Tugas Baru',
                difficulty: document.getElementById('difficulty').value,
                hours: parseFloat(document.getElementById('hours').value) || 2,
                deadline: deadline,
                status: 'Belum Dikerjakan',
                description: document.getElementById('description').value.trim() || 'Silakan kerjakan tugas ini sesuai instruksi.',
                steps: defaultSteps(),
                submission: null
            });

            ['title', 'course', 'courseCode', 'type', 'description'].forEach((id) => { document.getElementById(id).value = ''; });
            render();
            showToast('Tugas berhasil diunggah.');
        }

        function deleteTask(id) {
            if (!confirm('Hapus tugas ini beserta data absensinya?')) { return; }
            TaskStore.removeTask(id);
            TaskStore.removeAttendance(id);
            render();
            showToast('Tugas dihapus.');
        }

        function formatDeadline(iso) {
            const d = new Date(iso);
            return d.toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
        }

        function renderTaskList(tasks) {
            const list = document.getElementById('taskList');

            if (!tasks.length) {
                list.innerHTML = '<div class="border border-dashed border-gray-200 rounded-xl p-8 text-center text-xs text-gray-400">Belum ada tugas milik Anda. Unggah tugas pertama lewat formulir di samping.</div>';
                return;
            }

            list.innerHTML = tasks.map((t) => {
                const attendance = TaskStore.attendanceFor(t.id);
                const present = STUDENTS.filter((student) => attendance[student.id] === 'Hadir').length;

                return `
                    <div class="flex items-start justify-between gap-4 border border-gray-100 rounded-xl p-4 hover:border-indigo-100 transition">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <h3 class="text-sm font-bold text-gray-900">${escapeHtml(t.title)}</h3>
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full ${t.status === 'Selesai' ? 'bg-emerald-50 text-emerald-600' : 'bg-indigo-50 text-[#4e46e5]'}">${escapeHtml(t.status)}</span>
                            </div>
                            <p class="text-[11px] text-gray-400 mt-0.5">${escapeHtml(t.course)} &middot; ${escapeHtml(t.courseCode || '-')} &middot; ${escapeHtml(t.type || '-')}</p>
                            <p class="text-[11px] text-gray-500 mt-1.5">Deadline: ${formatDeadline(t.deadline)} &middot; ${escapeHtml(t.hours)} jam &middot; ${escapeHtml(t.difficulty)}</p>
                            <p class="text-[10px] text-gray-400 mt-1">Hadir: ${present}/${STUDENTS.length} mahasiswa</p>
                        </div>
                        <button onclick="deleteTask('${escapeHtml(t.id)}')" class="shrink-0 text-[11px] font-semibold text-red-500 hover:text-red-600 px-3 py-1.5 rounded-lg hover:bg-red-50 transition">Hapus</button>
                    </div>
                `;
            }).join('');
        }

        function populateAttendanceTasks(tasks) {
            const select = document.getElementById('attendanceTask');
            if (!tasks.some((task) => task.id === attendanceTaskId)) {
                attendanceTaskId = tasks.length ? tasks[0].id : '';
            }
            select.innerHTML = tasks.length
                ? tasks.map((task) => `<option value="${escapeHtml(task.id)}">${escapeHtml(task.title)} &mdash; ${escapeHtml(task.course)}</option>`).join('')
                : '<option value="">Belum ada tugas</option>';
            select.value = attendanceTaskId;
        }

        function attendanceOptions(selected) {
            return ['', 'Hadir', 'Izin', 'Sakit', 'Tidak Hadir'].map((status) => {
                const label = status || 'Belum diabsen';
                return `<option value="${status}" ${status === selected ? 'selected' : ''}>${label}</option>`;
            }).join('');
        }

        function updateAttendanceSummary(task) {
            const record = TaskStore.attendanceFor(task.id);
            const counts = { Hadir: 0, Izin: 0, Sakit: 0, 'Tidak Hadir': 0, Belum: 0 };

            STUDENTS.forEach((student) => {
                const status = record[student.id];
                if (status && counts[status] !== undefined) {
                    counts[status]++;
                } else {
                    counts.Belum++;
                }
            });

            document.getElementById('attendanceSummary').textContent = task.title
                + ' · Hadir ' + counts.Hadir
                + ' · Izin ' + counts.Izin
                + ' · Sakit ' + counts.Sakit
                + ' · Tidak Hadir ' + counts['Tidak Hadir']
                + ' · Belum diabsen ' + counts.Belum;
        }

        function renderAttendance() {
            const select = document.getElementById('attendanceTask');
            const body = document.getElementById('attendanceBody');
            attendanceTaskId = select.value;

            const task = myTasks().filter((item) => item.id === attendanceTaskId)[0];

            if (!task) {
                body.innerHTML = '<tr><td colspan="3" class="px-6 py-10 text-center text-xs text-gray-400">Belum ada tugas milik Anda untuk diabsen.</td></tr>';
                document.getElementById('attendanceSummary').textContent = 'Belum ada tugas yang dipilih.';
                return;
            }

            const record = TaskStore.attendanceFor(task.id);

            body.innerHTML = STUDENTS.length ? STUDENTS.map((student) => {
                const status = record[student.id] || '';
                return `
                    <tr class="hover:bg-gray-50/70 transition">
                        <td class="px-6 py-3">
                            <p class="font-semibold text-gray-900">${escapeHtml(student.name)}</p>
                            <p class="text-[10px] text-gray-400">${escapeHtml(student.email)}</p>
                        </td>
                        <td class="px-4 py-3">
                            <select onchange="setAttendanceStatus('${escapeHtml(task.id)}', '${escapeHtml(student.id)}', this.value)" class="px-3 py-1.5 border border-gray-200 rounded-lg text-[11px] focus:outline-none focus:border-[#4e46e5]">
                                ${attendanceOptions(status)}
                            </select>
                        </td>
                        <td class="px-4 py-3 text-gray-500">${status ? escapeHtml(status) : 'Belum diabsen'}</td>
                    </tr>
                `;
            }).join('') : '<tr><td colspan="3" class="px-6 py-10 text-center text-xs text-gray-400">Belum ada data mahasiswa.</td></tr>';

            updateAttendanceSummary(task);
        }

        function setAttendanceStatus(taskId, studentId, status) {
            TaskStore.setAttendance(taskId, studentId, status);
            renderAttendance();
            showToast(status ? 'Absensi disimpan.' : 'Absensi dikosongkan.');
        }

        function markAllPresent() {
            const task = myTasks().filter((item) => item.id === document.getElementById('attendanceTask').value)[0];
            if (!task) {
                showToast('Pilih tugas terlebih dahulu.');
                return;
            }

            STUDENTS.forEach((student) => {
                TaskStore.setAttendance(task.id, student.id, 'Hadir');
            });
            renderAttendance();
            showToast('Semua mahasiswa ditandai hadir.');
        }

        function render() {
            const tasks = myTasks().slice().sort((a, b) => new Date(a.deadline) - new Date(b.deadline));
            document.getElementById('taskCount').textContent = tasks.length + ' tugas';
            renderTaskList(tasks);
            populateAttendanceTasks(tasks);
            renderAttendance();
        }

        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-6 right-6 z-[60] bg-gray-900 text-white text-xs font-medium px-4 py-3 rounded-xl shadow-lg flex items-center gap-2';
            toast.innerHTML = '<svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' + message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3200);
        }

        render();
        window.addEventListener('storage', render);
    </script>
</body>
</html>
