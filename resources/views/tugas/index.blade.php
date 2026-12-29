<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskPulse AI - Daftar Tugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/settings.js') }}"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .group-body { transition: max-height 0.25s ease; }
    </style>
</head>
<body class="bg-[#f8fafc] min-h-screen flex text-gray-800">

    <!-- SIDEBAR KIRI -->
    @include('partials.student-sidebar', ['active' => 'tugas'])

    <!-- KONTEN UTAMA -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <div class="p-8 space-y-6">
            <!-- Header -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900 mb-1">Daftar Tugas</h1>
                <p class="text-xs text-gray-500">Tugas dikelompokkan per mata kuliah. Buka matkul untuk mulai mengerjakan.</p>
            </div>

            <!-- Statistik -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-xs text-gray-500 font-medium">Total Tugas</span>
                    <div id="statTotal" class="text-3xl font-bold text-gray-900 mt-2">0</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-xs text-gray-500 font-medium">Belum Mulai</span>
                    <div id="statTodo" class="text-3xl font-bold text-gray-900 mt-2">0</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-xs text-gray-500 font-medium">Dikerjakan</span>
                    <div id="statDoing" class="text-3xl font-bold text-indigo-600 mt-2">0</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-xs text-gray-500 font-medium">Dikumpulkan</span>
                    <div id="statDone" class="text-3xl font-bold text-emerald-600 mt-2">0</div>
                </div>
            </div>

            <!-- Filter -->
            <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm space-y-4">
                <div class="flex items-center gap-6 border-b border-gray-100 pb-3 text-xs overflow-x-auto">
                    <button data-status="all" onclick="setStatusFilter('all', this)" class="filter-btn whitespace-nowrap font-semibold text-[#4e46e5] border-b-2 border-[#4e46e5] pb-3 -mb-3">Semua tugas</button>
                    <button data-status="Belum Dikerjakan" onclick="setStatusFilter('Belum Dikerjakan', this)" class="filter-btn whitespace-nowrap text-gray-500 hover:text-gray-800 pb-3 -mb-3">Belum Dikerjakan</button>
                    <button data-status="Sedang Dikerjakan" onclick="setStatusFilter('Sedang Dikerjakan', this)" class="filter-btn whitespace-nowrap text-gray-500 hover:text-gray-800 pb-3 -mb-3">Sedang Dikerjakan</button>
                    <button data-status="Selesai" onclick="setStatusFilter('Selesai', this)" class="filter-btn whitespace-nowrap text-gray-500 hover:text-gray-800 pb-3 -mb-3">Selesai</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="md:col-span-2 relative">
                        <input id="searchInput" oninput="render()" type="text" placeholder="Cari nama tugas atau mata kuliah..." class="w-full pl-9 pr-3.5 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5]">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <select id="courseFilter" onchange="render()" class="px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5] text-gray-600">
                        <option value="all">Semua mata kuliah</option>
                    </select>
                </div>
            </div>

            <!-- Daftar Mata Kuliah -->
            <div id="courseGroups" class="space-y-4"></div>

            <div id="emptyState" class="hidden bg-white rounded-2xl border border-gray-100 p-10 text-center">
                <p class="text-sm font-semibold text-gray-700">Tidak ada tugas yang cocok</p>
                <p class="text-xs text-gray-400 mt-1">Coba ubah kata kunci pencarian atau filter status.</p>
            </div>
        </div>
    </main>

    <script src="{{ asset('js/task-store.js') }}"></script>
    <script>
        const WORK_URL = "{{ route('tugas.kerja') }}";
        const STATUS_BADGE = {
            'Belum Dikerjakan': 'bg-gray-100 text-gray-600',
            'Sedang Dikerjakan': 'bg-indigo-50 text-[#4e46e5]',
            'Selesai': 'bg-emerald-50 text-emerald-600'
        };
        const DIFF_BADGE = { 'Sulit': 'bg-red-50 text-red-500', 'Sedang': 'bg-amber-50 text-amber-600', 'Mudah': 'bg-emerald-50 text-emerald-600' };

        let statusFilter = 'all';
        const expandedCourses = {};

        function deadlineBadge(task) {
            if (task.status === 'Selesai') {
                return '<span class="bg-emerald-50 text-emerald-600 text-[10px] font-semibold px-2 py-0.5 rounded-full">Terkumpul</span>';
            }
            const c = TaskStore.countdown(task);
            if (c.past) {
                return '<span class="bg-red-500 text-white text-[10px] font-semibold px-2 py-0.5 rounded-full">Lewat deadline</span>';
            }
            let text;
            if (c.days > 0) {
                text = c.days + ' hari ' + c.hours + ' jam lagi';
            } else if (c.hours > 0) {
                text = c.hours + ' jam ' + c.minutes + ' mnt lagi';
            } else {
                text = c.minutes + ' mnt ' + c.seconds + ' dtk lagi';
            }
            const urgent = c.days === 0 && c.hours < 12;
            const color = urgent ? 'bg-red-50 text-red-500' : 'bg-amber-50 text-amber-600';
            return '<span class="' + color + ' text-[10px] font-semibold px-2 py-0.5 rounded-full">' + text + '</span>';
        }

        function statusBadge(task) {
            const overdue = task.status !== 'Selesai' && TaskStore.isPastDeadline(task);
            const cls = overdue ? 'bg-red-50 text-red-500' : (STATUS_BADGE[task.status] || 'bg-gray-100 text-gray-600');
            const label = overdue ? 'Terlambat' : task.status;
            return '<span class="' + cls + ' text-[10px] font-semibold px-2.5 py-1 rounded-full">' + label + '</span>';
        }

        function taskRow(task) {
            const p = TaskStore.stepsProgress(task);
            const overdue = task.status !== 'Selesai' && TaskStore.isPastDeadline(task);
            const link = WORK_URL + '?id=' + encodeURIComponent(task.id);
            return `
                <a href="${link}" class="flex flex-col md:flex-row md:items-center justify-between gap-3 p-3.5 rounded-xl border ${overdue ? 'border-red-100 bg-red-50/40' : 'border-gray-100 bg-gray-50/50'} hover:border-indigo-200 hover:bg-indigo-50/40 transition">
                    <div class="min-w-0 md:flex-1">
                        <div class="flex items-center gap-2 flex-wrap mb-1">
                            <p class="text-xs font-bold text-gray-900">${task.title}</p>
                            <span class="${DIFF_BADGE[task.difficulty] || 'bg-gray-100 text-gray-600'} text-[10px] font-semibold px-2 py-0.5 rounded-full">${task.difficulty}</span>
                        </div>
                        <p class="text-[11px] text-gray-400">${task.type} • deadline ${TaskStore.formatDateTime(task.deadline)} • ${task.hours} jam</p>
                        <div class="flex items-center gap-2 mt-2 max-w-xs">
                            <div class="flex-1 bg-gray-200/70 rounded-full h-1.5">
                                <div class="bg-[#4e46e5] h-1.5 rounded-full" style="width:${p.percent}%"></div>
                            </div>
                            <span class="text-[10px] text-gray-400">${p.done}/${p.total} langkah</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 md:flex-col md:items-end md:gap-1.5 shrink-0">
                        ${statusBadge(task)}
                        ${deadlineBadge(task)}
                        <span class="ml-auto md:ml-0 text-[11px] font-semibold text-[#4e46e5]">Kerjakan →</span>
                    </div>
                </a>
            `;
        }

        function groupByCourse(tasks) {
            const groups = [];
            const index = {};
            tasks.forEach(task => {
                const key = task.course;
                if (!index[key]) {
                    index[key] = { course: key, code: task.courseCode || '-', lecturer: task.lecturer || '-', tasks: [] };
                    groups.push(index[key]);
                }
                index[key].tasks.push(task);
            });
            return groups;
        }

        function searchTerm() {
            return (document.getElementById('searchInput').value || '').toLowerCase().trim();
        }

        function matches(task) {
            if (statusFilter !== 'all' && task.status !== statusFilter) { return false; }
            const term = searchTerm();
            if (!term) { return true; }
            return (task.title + ' ' + task.course + ' ' + (task.type || '')).toLowerCase().indexOf(term) !== -1;
        }

        function render() {
            const all = TaskStore.all();
            const filtered = all.filter(matches);
            const container = document.getElementById('courseGroups');
            const empty = document.getElementById('emptyState');
            container.innerHTML = '';

            document.getElementById('sidebarCount').textContent = all.filter(t => t.status !== 'Selesai').length;
            document.getElementById('statTotal').textContent = all.length;
            document.getElementById('statTodo').textContent = all.filter(t => t.status === 'Belum Dikerjakan').length;
            document.getElementById('statDoing').textContent = all.filter(t => t.status === 'Sedang Dikerjakan').length;
            document.getElementById('statDone').textContent = all.filter(t => t.status === 'Selesai').length;

            if (filtered.length === 0) {
                empty.classList.remove('hidden');
                return;
            }
            empty.classList.add('hidden');

            groupByCourse(filtered).forEach(group => {
                const isOpen = expandedCourses[group.course] !== false;
                const done = group.tasks.filter(t => t.status === 'Selesai').length;
                const card = document.createElement('div');
                card.className = 'bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden';
                card.innerHTML = `
                    <button onclick="toggleCourse('${group.course.replace(/'/g, "\\'")}')" class="w-full text-left p-5 flex items-center justify-between gap-4 hover:bg-gray-50/70 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-gray-900 truncate">${group.course}</p>
                                <p class="text-[11px] text-gray-400 truncate">${group.code} • ${group.lecturer}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 shrink-0">
                            <span class="text-[11px] text-gray-400">${done}/${group.tasks.length} selesai</span>
                            <span class="bg-gray-100 text-gray-600 text-[10px] font-semibold px-2 py-0.5 rounded-full">${group.tasks.length} tugas</span>
                            <svg class="w-4 h-4 text-gray-400 transition ${isOpen ? 'rotate-180' : ''}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </button>
                    <div class="px-4 pb-4 space-y-2 ${isOpen ? '' : 'hidden'}">
                        ${group.tasks.map(taskRow).join('')}
                    </div>
                `;
                container.appendChild(card);
            });
        }

        function toggleCourse(course) {
            expandedCourses[course] = expandedCourses[course] === false;
            render();
        }

        function setStatusFilter(status, el) {
            statusFilter = status;
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.className = btn.dataset.status === status
                    ? 'filter-btn whitespace-nowrap font-semibold text-[#4e46e5] border-b-2 border-[#4e46e5] pb-3 -mb-3'
                    : 'filter-btn whitespace-nowrap text-gray-500 hover:text-gray-800 pb-3 -mb-3';
            });
            render();
        }

        function refreshCourseFilter() {
            const select = document.getElementById('courseFilter');
            const current = select.value;
            select.innerHTML = '<option value="all">Semua mata kuliah</option>';
            const courses = [];
            TaskStore.all().forEach(t => { if (courses.indexOf(t.course) === -1) { courses.push(t.course); } });
            courses.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c;
                opt.textContent = c;
                select.appendChild(opt);
            });
            select.value = courses.indexOf(current) !== -1 ? current : 'all';
        }

        refreshCourseFilter();
        render();
        setInterval(render, 1000);
        window.addEventListener('storage', function () { refreshCourseFilter(); render(); });
        window.addEventListener('focus', render);
    </script>
</body>
</html>
