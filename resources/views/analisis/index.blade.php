<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskPulse AI - Analisis Tugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/settings.js') }}"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bar-fill { transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1); }
        .modal-enter { animation: pop 0.18s ease-out; }
        @keyframes pop { from { opacity: 0; transform: translateY(8px) scale(0.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
    </style>
</head>
<body class="bg-[#f8fafc] min-h-screen flex text-gray-800">

    <!-- SIDEBAR KIRI -->
    @include('partials.student-sidebar', ['active' => 'analisis'])

    <!-- KONTEN UTAMA -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <header class="bg-white border-b border-gray-100 h-16 px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="text-xs text-gray-400 flex items-center gap-2">
                <span>Ruang belajar</span>
                <span>/</span>
                <span class="font-semibold text-gray-800">Analisis Tugas</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2.5 py-1 rounded-full">DATA TERKINI</span>
                <div class="w-8 h-8 rounded-full bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center font-bold text-xs">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            </div>
        </header>

        <div class="p-8 space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">Analisis Tugas</h1>
                    <p class="text-xs text-gray-500">Pahami bobot tiap tugas dan lihat alasan di balik urutan prioritasnya.</p>
                </div>
                <button id="btnRun" onclick="runAnalysis()" class="inline-flex items-center gap-2 bg-[#4e46e5] hover:bg-[#4338ca] text-white text-xs font-medium px-4 py-2.5 rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <span id="txtRun">Jalankan Analisis Ulang</span>
                </button>
            </div>

            <!-- Kartu Ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-xs text-gray-500 font-medium">Tugas Dianalisis</span>
                    <div id="sumTasks" class="text-3xl font-bold text-gray-900 mt-2 mb-1">—</div>
                    <p class="text-[11px] text-gray-400">Tugas aktif (belum selesai)</p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-xs text-gray-500 font-medium">Total Estimasi</span>
                    <div id="sumHours" class="text-3xl font-bold text-gray-900 mt-2 mb-1">—</div>
                    <p class="text-[11px] text-gray-400">Jam belajar yang dibutuhkan</p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-xs text-gray-500 font-medium">Skor Prioritas</span>
                    <div id="sumScore" class="text-3xl font-bold text-gray-900 mt-2 mb-1">—</div>
                    <p class="text-[11px] text-gray-400">Rata-rata seluruh tugas</p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <span class="text-xs text-gray-500 font-medium">Paling Mendesak</span>
                    <div id="sumUrgent" class="text-sm font-bold text-[#4e46e5] mt-2 mb-1 leading-snug">—</div>
                    <p id="sumUrgentSub" class="text-[11px] text-gray-400">—</p>
                </div>
            </div>

            <!-- Kontrol Filter -->
            <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2 text-xs">
                    <span class="text-gray-500">Urutkan:</span>
                    <button data-sort="score" onclick="setSort('score', this)" class="sort-btn px-3 py-1.5 rounded-lg font-semibold bg-[#eef2ff] text-[#4e46e5]">Skor prioritas</button>
                    <button data-sort="deadline" onclick="setSort('deadline', this)" class="sort-btn px-3 py-1.5 rounded-lg font-medium text-gray-500 hover:bg-gray-50">Deadline terdekat</button>
                    <button data-sort="difficulty" onclick="setSort('difficulty', this)" class="sort-btn px-3 py-1.5 rounded-lg font-medium text-gray-500 hover:bg-gray-50">Kesulitan</button>
                </div>
                <label class="flex items-center gap-2 text-xs text-gray-600">
                    <input id="onlyActive" type="checkbox" class="rounded accent-[#4e46e5]" checked>
                    Hanya tampilkan yang belum selesai
                </label>
            </div>

            <!-- Daftar Hasil Analisis -->
            <div class="space-y-3">
                <div class="flex items-center justify-between text-xs text-gray-400">
                    <span>Klik salah satu tugas untuk melihat rincian perhitungan.</span>
                    <span id="resultCount">—</span>
                </div>
                <div id="analysisList" class="space-y-3"></div>
            </div>

            <!-- Penjelasan Rumus -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                <h2 class="text-sm font-bold text-gray-900 mb-4">Bagaimana skor dihitung?</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                        <p class="font-semibold text-gray-900 mb-1">Kedekatan deadline — 60%</p>
                        <p class="text-gray-500 leading-relaxed">Semakin dekat tenggat, skor semakin tinggi.</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                        <p class="font-semibold text-gray-900 mb-1">Tingkat kesulitan — 25%</p>
                        <p class="text-gray-500 leading-relaxed">Sulit &gt; Sedang &gt; Mudah.</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                        <p class="font-semibold text-gray-900 mb-1">Estimasi durasi — 15%</p>
                        <p class="text-gray-500 leading-relaxed">Tugas dengan jam belajar lebih banyak berbobot lebih besar.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL: Proses Analisis -->
    <div id="runModal" class="hidden fixed inset-0 z-50 bg-gray-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="modal-enter bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900">AI sedang menganalisis</h3>
                    <p class="text-[11px] text-gray-400">Menghitung bobot prioritas tiap tugas...</p>
                </div>
            </div>
            <div id="runSteps" class="space-y-3 text-xs"></div>
            <div class="mt-5 w-full bg-gray-100 rounded-full h-1.5">
                <div id="runProgress" class="bg-[#4e46e5] h-1.5 rounded-full w-0 transition-all duration-500"></div>
            </div>
        </div>
    </div>

    <!-- MODAL: Detail Tugas -->
    <div id="detailModal" class="hidden fixed inset-0 z-50 bg-gray-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="modal-enter bg-white rounded-2xl shadow-xl w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h3 id="dmTitle" class="text-base font-bold text-gray-900">—</h3>
                    <p id="dmCourse" class="text-[11px] text-gray-400">—</p>
                </div>
                <button onclick="closeDetail()" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-[10px] mb-5">
                <span id="dmUrgency" class="px-2.5 py-0.5 rounded-full font-semibold">—</span>
                <span id="dmDeadline" class="text-gray-500">—</span>
                <span id="dmDifficulty" class="text-gray-500">—</span>
                <span id="dmHours" class="text-gray-500">—</span>
            </div>

            <div class="flex items-center justify-between bg-[#eef2ff] rounded-xl px-4 py-3 mb-5">
                <span class="text-xs font-semibold text-gray-700">Skor prioritas</span>
                <span id="dmScore" class="text-2xl font-black text-[#4e46e5]">—</span>
            </div>

            <div id="dmFactors" class="space-y-4 mb-5"></div>

            <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 mb-5">
                <p class="text-[11px] font-semibold text-gray-700 mb-1 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-[#4e46e5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    Rekomendasi AI
                </p>
                <p id="dmNote" class="text-xs text-gray-600 leading-relaxed">—</p>
            </div>

            <div class="flex items-center gap-2">
                <a id="dmLink" href="{{ route('tugas.detail') }}" class="flex-1 text-center bg-[#4e46e5] hover:bg-[#4338ca] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition">Buka detail tugas</a>
                <button onclick="closeDetail()" class="px-4 py-2.5 border border-gray-200 hover:bg-gray-50 rounded-xl text-xs font-semibold text-gray-600 transition">Tutup</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/task-store.js') }}"></script>
    <script>
        const DETAIL_URL = "{{ route('tugas.detail') }}";
        const WORK_URL = "{{ route('tugas.kerja') }}";

        const MONTH_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const DIFFICULTY_SCORE = { 'Sulit': 100, 'Sedang': 70, 'Mudah': 40 };
        const DIFFICULTY_ICON = { 'Sulit': '🔥', 'Sedang': '⚡', 'Mudah': '🌱' };

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        let sortMode = 'score';
        let tasks = [];

        function loadTasks() {
            const pad = (n) => String(n).padStart(2, '0');
            tasks = TaskStore.all().map((t) => {
                const d = new Date(t.deadline);
                return {
                    id: t.id,
                    title: t.title,
                    course: t.course,
                    date: `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`,
                    time: `${pad(d.getHours())}.${pad(d.getMinutes())}`,
                    hours: t.hours,
                    difficulty: t.difficulty,
                    status: t.status
                };
            });
        }

        function parseDate(str) {
            const [y, m, d] = str.split('-').map(Number);
            return new Date(y, m - 1, d);
        }

        function deadlineScore(dateStr) {
            const days = Math.round((parseDate(dateStr) - today) / 86400000);
            return Math.max(0, Math.min(100, Math.round(100 - days * 8)));
        }

        function durationScore(hours) {
            return Math.max(0, Math.min(100, Math.round((hours / 6) * 100)));
        }

        function analyze(task) {
            const deadline = deadlineScore(task.date);
            const difficulty = DIFFICULTY_SCORE[task.difficulty] ?? 60;
            const duration = durationScore(task.hours);
            const score = Math.round(deadline * 0.6 + difficulty * 0.25 + duration * 0.15);
            return { deadline, difficulty, duration, score };
        }

        function urgency(task) {
            if (task.status === 'Selesai') {
                return { badge: 'bg-emerald-50 text-emerald-600', border: 'border-gray-100' };
            }
            const days = Math.round((parseDate(task.date) - today) / 86400000);
            if (days <= 1) {
                return { badge: 'bg-red-50 text-red-500', border: 'border-red-200' };
            }
            if (days <= 3) {
                return { badge: 'bg-amber-50 text-amber-600', border: 'border-gray-100' };
            }
            return { badge: 'bg-indigo-50 text-[#4e46e5]', border: 'border-gray-100' };
        }

        function noteFor(task, a) {
            const days = Math.round((parseDate(task.date) - today) / 86400000);
            if (task.status === 'Selesai') {
                return 'Tugas ini sudah selesai dan tidak lagi masuk perhitungan prioritas.';
            }
            if (days <= 1 && task.difficulty === 'Sulit') {
                return `Deadline tinggal ${Math.max(0, days)} hari dan tingkat kesulitan tinggi. Dahulukan tugas ini dan bagi menjadi beberapa sesi fokus.`;
            }
            if (days <= 3) {
                return `Deadline dalam ${days} hari. Sisihkan ${Math.round(task.hours * 60)} menit belajar sebelum tenggat.`;
            }
            if (task.hours >= 5) {
                return `Durasi ${task.hours} jam cukup panjang. Cicil pengerjaan harian agar tidak menumpuk mendekati deadline.`;
            }
            return 'Masih ada ruang waktu. Jadwalkan setelah tugas yang lebih mendesak selesai.';
        }

        function visibleTasks() {
            const onlyActive = document.getElementById('onlyActive').checked;
            let list = tasks.filter(t => onlyActive ? t.status !== 'Selesai' : true);
            list = list.map(t => ({ ...t, a: analyze(t) }));

            if (sortMode === 'score') {
                list.sort((x, y) => y.a.score - x.a.score);
            } else if (sortMode === 'deadline') {
                list.sort((x, y) => parseDate(x.date) - parseDate(y.date));
            } else {
                list.sort((x, y) => y.a.difficulty - x.a.difficulty);
            }
            return list;
        }

        function render() {
            const list = visibleTasks();
            const container = document.getElementById('analysisList');
            document.getElementById('resultCount').textContent = `${list.length} tugas ditampilkan`;
            container.innerHTML = '';

            list.forEach((task, index) => {
                const u = urgency(task);
                const card = document.createElement('button');
                card.type = 'button';
                card.className = `w-full text-left bg-white rounded-2xl border ${index === 0 && sortMode === 'score' ? 'border-2 border-indigo-200' : 'border-gray-100'} p-5 shadow-sm hover:shadow-md transition`;
                card.innerHTML = `
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 ${index === 0 && sortMode === 'score' ? 'bg-[#4e46e5] text-white' : 'bg-indigo-50 text-[#4e46e5]'} rounded-xl flex items-center justify-center font-bold text-sm shrink-0">${index + 1}</div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">${task.title}</h3>
                                <p class="text-[11px] text-gray-400">${task.course}</p>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-xl font-black text-[#4e46e5]">${task.a.score}</span>
                            <p class="text-[9px] text-gray-400 uppercase tracking-wider">skor prioritas</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-[10px] mt-3">
                        <span class="${u.badge} font-bold px-2.5 py-0.5 rounded-full">${task.status}</span>
                        <span class="text-gray-500">📅 ${formatDate(task.date)} · ${task.time}</span>
                        <span class="text-gray-500">${DIFFICULTY_ICON[task.difficulty]} ${task.difficulty}</span>
                        <span class="text-gray-500">⏱️ ${task.hours} jam</span>
                    </div>
                `;
                card.addEventListener('click', () => openDetail(task));
                container.appendChild(card);
            });

            if (list.length === 0) {
                container.innerHTML = '<div class="bg-white rounded-2xl border border-gray-100 p-8 text-center text-xs text-gray-400">Tidak ada tugas yang cocok dengan filter.</div>';
            }

            renderSummary();
        }

        function renderSummary() {
            const active = tasks.filter(t => t.status !== 'Selesai');
            const totalHours = active.reduce((sum, t) => sum + t.hours, 0);
            const scores = active.map(t => analyze(t).score);
            const avg = scores.length ? Math.round(scores.reduce((a, b) => a + b, 0) / scores.length) : 0;
            const urgent = active.map(t => ({ t, info: analyze(t) })).sort((a, b) => b.info.score - a.info.score)[0];

            document.getElementById('sumTasks').textContent = active.length;
            document.getElementById('sumHours').textContent = `${totalHours} jam`;
            document.getElementById('sumScore').textContent = avg;

            if (urgent) {
                const days = Math.round((parseDate(urgent.t.date) - today) / 86400000);
                document.getElementById('sumUrgent').textContent = urgent.t.title;
                document.getElementById('sumUrgentSub').textContent = `Skor ${urgent.info.score} • deadline ${Math.max(0, days)} hari lagi`;
            }
        }

        function formatDate(str) {
            const d = parseDate(str);
            return `${d.getDate()} ${MONTH_SHORT[d.getMonth()]}`;
        }

        function factorBar(label, value, weight) {
            return `
                <div>
                    <div class="flex justify-between text-[11px] font-medium text-gray-700 mb-1">
                        <span>${label} <span class="text-gray-400">(${weight}%)</span></span>
                        <span class="font-bold text-[#4e46e5]">${value}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                        <div class="bar-fill bg-[#4e46e5] h-1.5 rounded-full" style="width:${value}%"></div>
                    </div>
                </div>
            `;
        }

        function openDetail(task) {
            const a = analyze(task);
            const u = urgency(task);
            document.getElementById('dmTitle').textContent = task.title;
            document.getElementById('dmCourse').textContent = task.course;
            document.getElementById('dmUrgency').textContent = task.status;
            document.getElementById('dmUrgency').className = `${u.badge} px-2.5 py-0.5 rounded-full font-semibold`;
            document.getElementById('dmDeadline').textContent = `📅 ${formatDate(task.date)} · ${task.time}`;
            document.getElementById('dmDifficulty').textContent = `${DIFFICULTY_ICON[task.difficulty]} ${task.difficulty}`;
            document.getElementById('dmHours').textContent = `⏱️ ${task.hours} jam`;
            document.getElementById('dmScore').textContent = a.score;
            document.getElementById('dmNote').textContent = noteFor(task, a);
            document.getElementById('dmLink').href = task.id ? `${WORK_URL}?id=${encodeURIComponent(task.id)}` : DETAIL_URL;
            document.getElementById('dmFactors').innerHTML =
                factorBar('Kedekatan deadline', a.deadline, 60) +
                factorBar('Tingkat kesulitan', a.difficulty, 25) +
                factorBar('Estimasi durasi', a.duration, 15);
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetail() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        function setSort(mode, el) {
            sortMode = mode;
            document.querySelectorAll('.sort-btn').forEach(btn => {
                btn.className = 'sort-btn px-3 py-1.5 rounded-lg font-medium text-gray-500 hover:bg-gray-50';
            });
            el.className = 'sort-btn px-3 py-1.5 rounded-lg font-semibold bg-[#eef2ff] text-[#4e46e5]';
            render();
        }

        document.getElementById('onlyActive').addEventListener('change', render);

        function runAnalysis() {
            const modal = document.getElementById('runModal');
            const steps = document.getElementById('runSteps');
            const progress = document.getElementById('runProgress');
            const btn = document.getElementById('btnRun');
            const txt = document.getElementById('txtRun');

            const stepData = [
                'Mengumpulkan tugas aktif',
                'Menghitung kedekatan deadline',
                'Menilai tingkat kesulitan & durasi',
                'Menyusun ulang urutan prioritas'
            ];

            steps.innerHTML = stepData.map((s, i) => `
                <div class="flex items-center gap-2.5 text-gray-400" id="step-${i}">
                    <span class="w-4 h-4 rounded-full border-2 border-gray-200 flex items-center justify-center shrink-0"></span>
                    <span>${s}</span>
                </div>`).join('');
            progress.style.width = '0%';
            modal.classList.remove('hidden');
            btn.classList.add('opacity-70', 'pointer-events-none');
            txt.textContent = 'Menganalisis...';

            stepData.forEach((_, i) => {
                setTimeout(() => {
                    const row = document.getElementById(`step-${i}`);
                    row.className = 'flex items-center gap-2.5 text-gray-800';
                    row.querySelector('span').className = 'w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0';
                    row.querySelector('span').innerHTML = '<svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>';
                    progress.style.width = `${((i + 1) / stepData.length) * 100}%`;
                }, 450 * (i + 1));
            });

            setTimeout(() => {
                modal.classList.add('hidden');
                btn.classList.remove('opacity-70', 'pointer-events-none');
                txt.textContent = 'Jalankan Analisis Ulang';
                refresh();
                showToast('Analisis selesai. Skor prioritas telah diperbarui.');
            }, 450 * stepData.length + 500);
        }

        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-6 right-6 z-[60] bg-gray-900 text-white text-xs font-medium px-4 py-3 rounded-xl shadow-lg flex items-center gap-2';
            toast.innerHTML = '<svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>' + message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3200);
        }

        document.getElementById('runModal').addEventListener('click', (e) => {
            if (e.target.id === 'runModal') {
                document.getElementById('runModal').classList.add('hidden');
            }
        });
        document.getElementById('detailModal').addEventListener('click', (e) => {
            if (e.target.id === 'detailModal') {
                closeDetail();
            }
        });

        function refresh() {
            loadTasks();
            render();
        }

        refresh();
        setInterval(refresh, 30000);
        window.addEventListener('storage', refresh);
        window.addEventListener('focus', refresh);
    </script>
</body>
</html>
