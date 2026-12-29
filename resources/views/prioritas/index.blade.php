<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TaskPulse AI - Prioritas AI</title>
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
    @include('partials.student-sidebar', ['active' => 'prioritas'])

    <!-- KONTEN UTAMA -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <!-- Header Nav -->
        <header class="bg-white border-b border-gray-100 h-16 px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="text-xs text-gray-400 flex items-center gap-2">
                <span>Ruang belajar</span>
                <span>/</span>
                <span class="font-semibold text-gray-800">Prioritas AI</span>
            </div>
            <div class="flex items-center gap-4">
                <span id="headerDate" class="text-xs text-gray-600 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">—</span>
                <div class="w-8 h-8 rounded-full bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center font-bold text-xs">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            </div>
        </header>

        <div class="p-8 space-y-6">
            <!-- Header Judul & Tombol Analisis -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">Prioritas Tugas dengan AI</h1>
                    <p class="text-xs text-gray-500">Ubah daftar tugas menjadi rencana belajar yang lebih terarah.</p>
                </div>
                <button id="btnAnalisisUlang" onclick="analisisUlang()" class="inline-flex items-center gap-2 bg-[#4e46e5] hover:bg-[#4338ca] text-white text-xs font-medium px-4 py-2.5 rounded-xl shadow-sm transition disabled:opacity-60">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <span>Analisis Semua Tugas Aktif</span>
                </button>
            </div>

            <!-- Notifikasi status -->
            <div id="planNotice" class="hidden rounded-xl border px-4 py-3 text-xs"></div>

            <!-- Banner Ringkasan AI -->
            <div class="bg-[#eef2ff] border border-indigo-100 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-white text-[#4e46e5] rounded-xl flex items-center justify-center shadow-sm shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    </div>
                    <div>
                        <p id="summaryHeader" class="text-xs font-bold text-gray-900">Memuat rencana…</p>
                        <p id="summaryDetail" class="text-[11px] text-gray-500">—</p>
                    </div>
                </div>
                <div class="text-right shrink-0">
                    <span id="planSource" class="inline-block text-[10px] font-semibold text-[#4e46e5] bg-white px-2.5 py-1 rounded-full border border-indigo-100">Estimasi lokal</span>
                    <p id="summaryMeta" class="text-[10px] text-gray-400 mt-1.5">—</p>
                </div>
            </div>

            <!-- Layout 2 Kolom Utama -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kolom Kiri: Urutan Tugas Yang Disarankan (2 Span) -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center justify-between text-xs font-bold text-gray-900">
                        <h2>Urutan tugas yang disarankan</h2>
                        <span id="priorityCount" class="text-gray-400 font-normal">—</span>
                    </div>

                    <div id="priorityList" class="space-y-4">
                        <div class="bg-white rounded-2xl border border-gray-100 p-8 text-center text-xs text-gray-400">Memuat…</div>
                    </div>
                </div>

                <!-- Kolom Kanan: Rencana Belajar Hari Ini & Bobot Rumus AI -->
                <div class="space-y-6">
                    <!-- Rencana Belajar Hari Ini -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm space-y-4">
                        <div>
                            <h2 class="text-sm font-bold text-gray-900">Rencana belajar hari ini</h2>
                            <p class="text-[11px] text-gray-400"><span id="rencanaDate">—</span> · <span id="rencanaTotal">—</span></p>
                        </div>

                        <div id="rencanaList" class="space-y-3">
                            <p class="text-[11px] text-gray-400">Memuat…</p>
                        </div>

                        <div class="pt-3 border-t border-gray-100 text-[11px] text-gray-400 flex items-center gap-2">
                            <span>☕ Ambil jeda 10 menit antar sesi. Sesuaikan jadwal dengan kegiatan kuliahmu.</span>
                        </div>

                        <button onclick="kirimSaran()" class="w-full py-2.5 border border-gray-200 hover:bg-gray-50 rounded-xl text-xs font-semibold text-gray-700 transition">
                            📅 Gunakan Rekomendasi
                        </button>
                    </div>

                    <!-- Card Saran Manajemen Beban -->
                    <div class="bg-[#4e46e5] text-white rounded-2xl p-6 shadow-md space-y-3">
                        <div class="flex items-center gap-2 text-indigo-200 text-xs font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            <span>Saran manajemen beban</span>
                        </div>
                        <p id="saranText" class="text-xs text-indigo-100 leading-relaxed">—</p>
                        <a href="{{ route('tugas.index') }}" class="inline-block text-xs font-semibold hover:underline">Lihat daftar tugas →</a>
                    </div>

                    <!-- Card Penjelasan Rumus Urutan AI -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm space-y-4">
                        <h2 class="text-sm font-bold text-gray-900">Bagaimana urutan disusun?</h2>

                        <div class="space-y-3 text-xs">
                            <div>
                                <div class="flex justify-between font-medium text-gray-700 mb-1">
                                    <span>Kedekatan deadline</span>
                                    <span class="font-bold text-[#4e46e5]">60%</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="bg-[#4e46e5] h-1.5 rounded-full w-[60%]"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between font-medium text-gray-700 mb-1">
                                    <span>Tingkat kesulitan</span>
                                    <span class="font-bold text-[#4e46e5]">25%</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="bg-[#4e46e5] h-1.5 rounded-full w-[25%]"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between font-medium text-gray-700 mb-1">
                                    <span>Estimasi durasi</span>
                                    <span class="font-bold text-[#4e46e5]">15%</span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="bg-[#4e46e5] h-1.5 rounded-full w-[15%]"></div>
                                </div>
                            </div>
                        </div>

                        <p class="text-[10px] text-gray-400 pt-2 border-t border-gray-50 leading-normal">
                            Skor 0–100 menunjukkan prioritas relatif, bukan nilai akademik. Tugas selesai tidak disertakan.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer Bawah -->
            <div class="pt-6 border-t border-gray-100 flex items-center justify-between text-[11px] text-gray-400">
                <span>Rekomendasi dapat dibuat oleh AI (LLM) atau estimasi lokal bila API belum dikonfigurasi. Tinjau kembali sesuai kebutuhanmu.</span>
            </div>
        </div>
    </main>

    <script src="{{ asset('js/task-store.js') }}"></script>
    <script>
        const ANALISIS_URL = "{{ route('prioritas.analisis') }}";
        const WORK_URL = "{{ route('tugas.kerja') }}";
        const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const DIFF_SCORE = { 'Sulit': 100, 'Sedang': 60, 'Mudah': 30 };
        let currentSource = 'local';

        function pad2(n) { return String(n).padStart(2, '0'); }

        function escapeHtml(value) {
            return String(value == null ? '' : value)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        function fmtDeadline(value) {
            const d = new Date(value);
            return d.getDate() + ' ' + TaskStore.MONTHS_SHORT[d.getMonth()] + ' · ' + pad2(d.getHours()) + '.' + pad2(d.getMinutes());
        }

        function fmtClock(minutes) {
            return pad2(Math.floor(minutes / 60)) + '.' + pad2(minutes % 60);
        }

        function humanDuration(minutes) {
            const h = Math.floor(minutes / 60);
            const m = minutes % 60;
            if (h && m) { return h + ' jam ' + m + ' menit'; }
            if (h) { return h + ' jam'; }
            return m + ' menit';
        }

        function daysLeft(value) {
            const today = new Date(); today.setHours(0, 0, 0, 0);
            const d = new Date(value); d.setHours(0, 0, 0, 0);
            return Math.round((d - today) / 86400000);
        }

        function scoreOf(task) {
            const days = daysLeft(task.deadline);
            const deadline = Math.max(0, Math.min(100, 100 - days * 8));
            const difficulty = DIFF_SCORE[task.difficulty] || 60;
            const duration = Math.max(0, Math.min(100, (Number(task.hours) || 0) / 6 * 100));
            return Math.round(deadline * 0.6 + difficulty * 0.25 + duration * 0.15);
        }

        function urgencyOf(score) {
            if (score >= 80) { return 'Tinggi'; }
            if (score >= 60) { return 'Sedang'; }
            return 'Rendah';
        }

        function firstStep(task) {
            if (Array.isArray(task.steps) && task.steps.length) {
                return task.steps[0].title;
            }
            return 'Baca ulang instruksi tugas dan siapkan referensi.';
        }

        function insightOf(task, score) {
            const days = daysLeft(task.deadline);
            let waktu;
            if (days < 0) { waktu = 'sudah melewati deadline'; }
            else if (days === 0) { waktu = 'deadline hari ini'; }
            else if (days === 1) { waktu = 'deadline besok'; }
            else { waktu = 'deadline ' + days + ' hari lagi'; }
            let kesulitan;
            if (task.difficulty === 'Sulit') { kesulitan = 'butuh ketelitian tinggi'; }
            else if (task.difficulty === 'Sedang') { kesulitan = 'kesulitan sedang'; }
            else { kesulitan = 'kesulitan relatif ringan'; }
            let durasi = '';
            if ((Number(task.hours) || 0) >= 4) { durasi = ' dan durasinya panjang, sebaiknya dicicil'; }
            return 'Skor ' + score + ' — ' + waktu + ', ' + kesulitan + durasi + '.';
        }

        function sarans(active) {
            const proyek = active.find(function (t) { return /proyek|kelompok|grup/i.test(t.title); });
            if (proyek) {
                return 'Ada tugas proyek/kelompok. Bagi pekerjaan menjadi bagian kecil, tetapkan penanggung jawab, dan koordinasikan integrasi lebih awal agar tidak menumpuk di akhir.';
            }
            if (active.length >= 5) {
                return 'Beban tugasmu cukup padat. Prioritaskan yang terdekat, kerjakan dalam blok fokus 50 menit diselingi jeda 10 menit, dan jangan menunda yang paling sulit.';
            }
            return 'Bebanmu masih terkendali. Cicil tugas harian agar tetap ringan dan sisihkan waktu istirahat untuk mencegah burnout.';
        }

        function buildLocalPlan(tasks) {
            const active = (tasks || []).filter(function (t) { return t.status !== 'Selesai'; });
            const ranked = active
                .map(function (t) { return { task: t, score: scoreOf(t) }; })
                .sort(function (a, b) { return b.score - a.score; });

            const totalJam = active.reduce(function (sum, t) { return sum + (Number(t.hours) || 0); }, 0);

            const prioritas = ranked.map(function (item) {
                const task = item.task;
                return {
                    id: task.id,
                    nama_tugas: task.title,
                    mata_kuliah: task.course,
                    skor_prioritas: item.score,
                    tingkat_urgensi: urgencyOf(item.score),
                    deadline_formatted: fmtDeadline(task.deadline),
                    tingkat_kesulitan: task.difficulty,
                    estimasi_durasi: (Number(task.hours) || 0) + ' jam',
                    status: task.status,
                    ai_insight: insightOf(task, item.score),
                    langkah_pertama: firstStep(task)
                };
            });

            const sesi = [];
            let cursor = 16 * 60;
            let focusMinutes = 0;
            ranked.slice(0, 4).forEach(function (item) {
                const menit = Math.max(30, Math.min(90, Math.round((Number(item.task.hours) || 2) * 20)));
                const end = cursor + menit;
                sesi.push({
                    jam: fmtClock(cursor) + '–' + fmtClock(end),
                    aktivitas: firstStep(item.task),
                    mata_kuliah: item.task.course,
                    durasi: menit + ' menit'
                });
                focusMinutes += menit;
                cursor = end + 10;
            });

            const highCount = prioritas.filter(function (p) { return p.tingkat_urgensi === 'Tinggi'; }).length;
            const focusCount = highCount || Math.min(3, prioritas.length);

            return {
                summary: {
                    header: prioritas.length
                        ? 'Fokus pada ' + focusCount + ' tugas dengan deadline terdekat.'
                        : 'Belum ada tugas aktif. Waktu yang tepat untuk istirahat atau belajar ringan.',
                    detail: prioritas.length
                        ? 'Mulai dari ' + prioritas[0].mata_kuliah + (prioritas[1] ? ', lanjutkan ' + prioritas[1].mata_kuliah : '') + '.'
                        : 'Tidak ada tugas yang harus dikerjakan saat ini.',
                    total_tugas_aktif: active.length,
                    total_estimasi_jam: totalJam
                },
                prioritas_tugas: prioritas,
                rencana_belajar_hari_ini: {
                    tanggal: TaskStore.formatLongDate(new Date()),
                    total_fokus: humanDuration(focusMinutes) + ' fokus',
                    sesi_belajar: sesi
                },
                saran_manajemen_beban: sarans(active)
            };
        }

        function urgencyBadge(urgency) {
            if (urgency === 'Tinggi') { return 'bg-red-50 text-red-500'; }
            if (urgency === 'Sedang') { return 'bg-amber-50 text-amber-600'; }
            return 'bg-emerald-50 text-emerald-600';
        }

        function statusBadge(status) {
            return status === 'Sedang Dikerjakan' ? 'bg-indigo-50 text-[#4e46e5]' : 'bg-gray-100 text-gray-600';
        }

        function diffIcon(difficulty) {
            if (difficulty === 'Sulit') { return '🔥'; }
            if (difficulty === 'Sedang') { return '⚡'; }
            return '🌱';
        }

        function priorityCard(task, index) {
            const top = index === 0;
            const border = top ? 'border-2 border-indigo-200' : 'border border-gray-100';
            const rankBg = top ? 'bg-[#4e46e5] text-white' : 'bg-indigo-50 text-[#4e46e5]';
            const scoreColor = top ? 'text-[#4e46e5]' : 'text-indigo-900';
            const link = WORK_URL + '?id=' + encodeURIComponent(task.id);
            return `
                <div class="bg-white rounded-2xl ${border} p-5 shadow-sm space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 ${rankBg} rounded-xl flex items-center justify-center font-bold text-sm shrink-0">${index + 1}</div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">${escapeHtml(task.nama_tugas)}</h3>
                                <p class="text-[11px] text-gray-400">${escapeHtml(task.mata_kuliah || '')}</p>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-xl font-black ${scoreColor}">${escapeHtml(task.skor_prioritas)}</span>
                            <p class="text-[9px] text-gray-400 uppercase tracking-wider">skor prioritas</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-[10px]">
                        <span class="${urgencyBadge(task.tingkat_urgensi)} font-bold px-2.5 py-0.5 rounded-full">${escapeHtml(task.tingkat_urgensi)}</span>
                        <span class="text-gray-500">📅 ${escapeHtml(task.deadline_formatted)}</span>
                        <span class="text-gray-500">${diffIcon(task.tingkat_kesulitan)} ${escapeHtml(task.tingkat_kesulitan)}</span>
                        <span class="text-gray-500">⏱️ ${escapeHtml(task.estimasi_durasi)}</span>
                        <span class="${statusBadge(task.status)} font-semibold px-2 py-0.5 rounded-full">${escapeHtml(task.status)}</span>
                    </div>
                    <p class="text-xs text-gray-600 bg-gray-50 p-2.5 rounded-xl border border-gray-100">✨ ${escapeHtml(task.ai_insight)}</p>
                    <div class="flex items-center justify-between gap-3 pt-1">
                        <span class="text-xs font-semibold text-[#4e46e5]">Langkah pertama: ${escapeHtml(task.langkah_pertama)}</span>
                        <a href="${link}" class="px-4 py-2 bg-[#4e46e5] hover:bg-[#4338ca] text-white text-xs font-semibold rounded-xl flex items-center gap-1.5 shadow-sm shrink-0">▶ Mulai sesi fokus</a>
                    </div>
                </div>`;
        }

        function renderPlan(plan, source) {
            plan = plan || {};
            currentSource = source;

            const summary = plan.summary || {};
            document.getElementById('summaryHeader').textContent = summary.header || 'Rencana belajar siap.';
            document.getElementById('summaryDetail').textContent = summary.detail || '';
            document.getElementById('summaryMeta').textContent =
                (summary.total_tugas_aktif != null ? summary.total_tugas_aktif : 0) + ' tugas aktif · ' +
                (summary.total_estimasi_jam != null ? summary.total_estimasi_jam : 0) + ' jam estimasi';

            const sourceEl = document.getElementById('planSource');
            sourceEl.textContent = source === 'ai' ? 'Dibuat oleh AI (LLM)' : 'Estimasi lokal';

            const prioritas = Array.isArray(plan.prioritas_tugas) ? plan.prioritas_tugas : [];
            document.getElementById('priorityCount').textContent = prioritas.length + ' tugas aktif';
            const list = document.getElementById('priorityList');
            if (!prioritas.length) {
                list.innerHTML = '<div class="bg-white rounded-2xl border border-gray-100 p-8 text-center text-xs text-gray-400">Tidak ada tugas aktif. Tambahkan tugas di menu Daftar Tugas.</div>';
            } else {
                list.innerHTML = prioritas.map(priorityCard).join('');
             }

            const rencana = plan.rencana_belajar_hari_ini || plan.rencana_belajar_hari_inis || {};
            document.getElementById('rencanaDate').textContent = rencana.tanggal || '';
            document.getElementById('rencanaTotal').textContent = rencana.total_fokus || '';
            const sesi = Array.isArray(rencana.sesi_belajar) ? rencana.sesi_belajar : [];
            const rencanaList = document.getElementById('rencanaList');
            if (!sesi.length) {
                rencanaList.innerHTML = '<p class="text-[11px] text-gray-400">Belum ada sesi belajar yang dijadwalkan.</p>';
            } else {
                rencanaList.innerHTML = sesi.map(function (s, i) {
                    return `
                        <div class="flex items-start gap-3 text-xs">
                            <span class="w-5 h-5 bg-indigo-50 text-[#4e46e5] font-bold rounded-full flex items-center justify-center text-[10px] shrink-0">${i + 1}</span>
                            <div>
                                <p class="font-bold text-[#4e46e5]">${escapeHtml(s.jam)}</p>
                                <p class="font-semibold text-gray-900">${escapeHtml(s.aktivitas)}</p>
                                <p class="text-[10px] text-gray-400">${escapeHtml(s.mata_kuliah || '')} · ${escapeHtml(s.durasi || '')}</p>
                            </div>
                        </div>`;
                }).join('');
            }

            document.getElementById('saranText').textContent = plan.saran_manajemen_beban || 'Belum ada saran.';
        }

        function showNotice(message, type) {
            const box = document.getElementById('planNotice');
            const styles = type === 'error'
                ? 'border-red-100 bg-red-50 text-red-600'
                : 'border-emerald-100 bg-emerald-50 text-emerald-600';
            box.className = 'rounded-xl border px-4 py-3 text-xs ' + styles;
            box.textContent = message;
            box.classList.remove('hidden');
        }

        function slimTask(task) {
            return {
                id: task.id,
                title: task.title,
                course: task.course,
                difficulty: task.difficulty,
                hours: task.hours,
                deadline: task.deadline,
                status: task.status,
                steps: (task.steps || []).map(function (s) { return { title: s.title, minutes: s.minutes, done: s.done }; })
            };
        }

        async function analisisUlang() {
            const btn = document.getElementById('btnAnalisisUlang');
            const original = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span>Menganalisis…</span>';

            try {
                const tasks = TaskStore.all()
                    .filter(function (t) { return t.status !== 'Selesai'; })
                    .map(slimTask);

                if (!tasks.length) {
                    renderPlan(buildLocalPlan(TaskStore.all()), 'local');
                    showNotice('Belum ada tugas aktif untuk dianalisis.', 'error');
                    return;
                }

                const response = await fetch(ANALISIS_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    },
                    body: JSON.stringify({ tasks: tasks })
                });

                const data = await response.json().catch(function () { return {}; });

                if (!response.ok) {
                    throw new Error(data.message || ('Gagal (' + response.status + ')'));
                }

                renderPlan(data, 'ai');
                showNotice('Rekomendasi AI berhasil dibuat untuk ' + tasks.length + ' tugas aktif.', 'success');
            } catch (error) {
                renderPlan(buildLocalPlan(TaskStore.all()), 'local');
                showNotice('AI tidak tersedia: ' + error.message + ' Menampilkan estimasi lokal.', 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = original;
            }
        }

        function kirimSaran() {
            showNotice('Rekomendasi diterapkan sebagai rencana belajar hari ini.', 'success');
        }

        function refreshLocal() {
            renderPlan(buildLocalPlan(TaskStore.all()), 'local');
        }

        document.getElementById('headerDate').textContent = TaskStore.formatLongDate(new Date());
        refreshLocal();

        document.addEventListener('storage', refreshLocal);
        window.addEventListener('focus', function () {
            if (currentSource === 'local') { refreshLocal(); }
        });
    </script>
</body>
</html>
