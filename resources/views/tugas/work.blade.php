<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskPulse AI - Kerjakan Tugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/settings.js') }}"></script>
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#f8fafc] min-h-screen flex text-gray-800">

    <!-- SIDEBAR KIRI -->
    @include('partials.student-sidebar', ['active' => 'tugas'])

    <!-- KONTEN UTAMA -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <header class="bg-white border-b border-gray-100 h-16 px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="text-xs text-gray-400 flex items-center gap-2">
                <a href="{{ route('tugas.index') }}" class="hover:text-[#4e46e5]">Daftar Tugas</a>
                <span>/</span>
                <span class="font-semibold text-gray-800">Kerjakan</span>
            </div>
            <div class="flex items-center gap-3">
                <span id="clock" class="text-xs text-gray-600 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">—</span>
                <span id="topStatus" class="text-[10px] font-bold px-2.5 py-1 rounded-full hidden">—</span>
            </div>
        </header>

        <div id="notFound" class="hidden p-8">
            <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center max-w-lg mx-auto">
                <p class="text-sm font-bold text-gray-800 mb-1">Tugas tidak ditemukan</p>
                <p class="text-xs text-gray-400 mb-4">Tautan mungkin salah atau tugas sudah dihapus.</p>
                <a href="{{ route('tugas.index') }}" class="inline-block bg-[#4e46e5] text-white text-xs font-semibold px-4 py-2.5 rounded-xl">Kembali ke Daftar Tugas</a>
            </div>
        </div>

        <div id="content" class="p-8 space-y-6 hidden">
            <a href="{{ route('tugas.index') }}" class="inline-flex items-center gap-1.5 text-xs text-gray-500 hover:text-[#4e46e5]">← Kembali ke Daftar Tugas</a>

            <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                <div>
                    <h1 id="taskTitle" class="text-2xl font-bold text-gray-900 mb-1">—</h1>
                    <p id="taskMeta" class="text-xs text-gray-500">—</p>
                </div>
                <div id="taskBadges" class="flex items-center gap-2"></div>
            </div>

            <!-- Banner Deadline (realtime) -->
            <div id="deadlineBanner" class="rounded-2xl p-4 flex items-center gap-3 text-xs">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span id="deadlineText">—</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kiri: Deskripsi & Langkah -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm space-y-4">
                        <h2 class="text-sm font-bold text-gray-900">Tentang tugas</h2>
                        <p id="taskDesc" class="text-xs text-gray-600 leading-relaxed">—</p>
                        <div class="grid grid-cols-3 gap-4 pt-3 border-t border-gray-50 text-xs">
                            <div>
                                <p class="text-[10px] text-gray-400">Tingkat kesulitan</p>
                                <p id="metaDifficulty" class="font-bold text-gray-900 mt-1">—</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400">Estimasi waktu</p>
                                <p id="metaHours" class="font-bold text-gray-900 mt-1">—</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400">Deadline</p>
                                <p id="metaDeadline" class="font-bold text-gray-900 mt-1">—</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm space-y-4">
                        <div>
                            <h2 class="text-sm font-bold text-gray-900">Langkah pengerjaan</h2>
                            <p class="text-[11px] text-gray-400">Centang setiap langkah yang sudah kamu selesaikan.</p>
                        </div>
                        <div id="stepsList" class="space-y-3"></div>
                    </div>
                </div>

                <!-- Kanan: Progres, Status, Pengumpulan -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm space-y-4">
                        <h2 class="text-sm font-bold text-gray-900">Progres pengerjaan</h2>
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span id="progressText" class="text-gray-500">0 dari 0 langkah</span>
                                <span id="progressPercent" class="text-[#4e46e5]">0%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div id="progressBar" class="bg-[#4e46e5] h-2 rounded-full transition-all duration-300" style="width:0%"></div>
                            </div>
                        </div>
                        <div class="pt-2">
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Status tugas</label>
                            <select id="statusSelect" class="w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5]">
                                <option>Belum Dikerjakan</option>
                                <option>Sedang Dikerjakan</option>
                                <option>Selesai</option>
                            </select>
                            <button id="btnUpdateStatus" onclick="updateStatus()" class="w-full mt-3 py-2.5 bg-[#4e46e5] hover:bg-[#4338ca] text-white text-xs font-semibold rounded-xl transition">Perbarui Status</button>
                        </div>
                    </div>

                    <!-- Pengumpulan -->
                    <div id="submissionArea" class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm space-y-4"></div>
                </div>
            </div>
        </div>
    </main>

    <div id="toastWrap" class="fixed bottom-6 right-6 z-[60] space-y-2"></div>

    <script src="{{ asset('js/task-store.js') }}"></script>
    <script>
        const params = new URLSearchParams(window.location.search);
        const taskId = params.get('id');
        let method = 'image';

        const DIFF_BADGE = { 'Sulit': 'bg-red-50 text-red-500', 'Sedang': 'bg-amber-50 text-amber-600', 'Mudah': 'bg-emerald-50 text-emerald-600' };
        const STATUS_BADGE = {
            'Belum Dikerjakan': 'bg-gray-100 text-gray-600',
            'Sedang Dikerjakan': 'bg-indigo-50 text-[#4e46e5]',
            'Selesai': 'bg-emerald-50 text-emerald-600'
        };

        function task() {
            return TaskStore.get(taskId);
        }

        function render() {
            const t = task();
            if (!t) {
                document.getElementById('notFound').classList.remove('hidden');
                document.getElementById('content').classList.add('hidden');
                return;
            }
            document.getElementById('notFound').classList.add('hidden');
            document.getElementById('content').classList.remove('hidden');

            document.getElementById('sidebarCount').textContent = TaskStore.all().filter(x => x.status !== 'Selesai').length;
            document.getElementById('taskTitle').textContent = t.title;
            document.getElementById('taskMeta').textContent = `${t.course} (${t.courseCode}) • ${t.lecturer} • ${t.type}`;
            document.getElementById('taskDesc').textContent = t.description;
            document.getElementById('metaDifficulty').innerHTML = `<span class="${DIFF_BADGE[t.difficulty] || 'bg-gray-100 text-gray-600'} text-[10px] font-semibold px-2 py-0.5 rounded-full">${t.difficulty}</span>`;
            document.getElementById('metaHours').textContent = t.hours + ' jam';
            document.getElementById('metaDeadline').textContent = TaskStore.formatDateTime(t.deadline);

            const topStatus = document.getElementById('topStatus');
            topStatus.textContent = t.status;
            topStatus.className = 'text-[10px] font-bold px-2.5 py-1 rounded-full ' + (STATUS_BADGE[t.status] || 'bg-gray-100 text-gray-600');

            document.getElementById('taskBadges').innerHTML =
                `<span class="${DIFF_BADGE[t.difficulty] || 'bg-gray-100 text-gray-600'} text-[10px] font-semibold px-2.5 py-1 rounded-full">${t.difficulty}</span>` +
                `<span class="${STATUS_BADGE[t.status] || 'bg-gray-100 text-gray-600'} text-[10px] font-semibold px-2.5 py-1 rounded-full">${t.status}</span>`;

            renderSteps(t);
            renderProgress(t);
            renderSubmission(t);
            renderDeadlineBanner(t);

            document.getElementById('statusSelect').value = t.status;
        }

        function renderSteps(t) {
            const list = document.getElementById('stepsList');
            list.innerHTML = t.steps.map((s, i) => `
                <label class="p-3.5 ${s.done ? 'bg-emerald-50/50 border-emerald-100' : 'bg-gray-50 border-gray-100'} border rounded-xl flex items-start justify-between text-xs cursor-pointer hover:border-indigo-200 transition">
                    <div class="flex items-start gap-3">
                        <input type="checkbox" ${s.done ? 'checked' : ''} onchange="toggleStep(${i})" class="mt-0.5 rounded ${s.done ? 'text-emerald-600' : 'text-[#4e46e5]'}">
                        <div>
                            <p class="font-semibold ${s.done ? 'text-gray-500 line-through' : 'text-gray-900'}">${s.title}</p>
                            <p class="text-[10px] text-gray-400">${s.note}</p>
                        </div>
                    </div>
                    <span class="text-[10px] text-gray-400 shrink-0 ml-2">${s.minutes} menit</span>
                </label>
            `).join('');
        }

        function renderProgress(t) {
            const p = TaskStore.stepsProgress(t);
            document.getElementById('progressText').textContent = `${p.done} dari ${p.total} langkah selesai`;
            document.getElementById('progressPercent').textContent = p.percent + '%';
            document.getElementById('progressBar').style.width = p.percent + '%';
        }

        function renderDeadlineBanner(t) {
            const banner = document.getElementById('deadlineBanner');
            const text = document.getElementById('deadlineText');

            if (t.status === 'Selesai' && t.submission) {
                banner.className = 'rounded-2xl p-4 flex items-center gap-3 text-xs bg-emerald-50 border border-emerald-100 text-emerald-700';
                text.textContent = `Tugas sudah dikumpulkan pada ${TaskStore.formatDateTime(t.submission.at)}.`;
                return;
            }
            if (TaskStore.isPastDeadline(t)) {
                banner.className = 'rounded-2xl p-4 flex items-center gap-3 text-xs bg-red-50 border border-red-100 text-red-600';
                text.textContent = `Deadline sudah lewat (${TaskStore.formatDateTime(t.deadline)}). Pengumpulan ditutup.`;
                return;
            }
            const c = TaskStore.countdown(t);
            banner.className = 'rounded-2xl p-4 flex items-center gap-3 text-xs bg-amber-50 border border-amber-100 text-amber-700';
            text.textContent = `Sisa waktu: ${c.days} hari ${c.hours} jam ${c.minutes} menit ${c.seconds} detik lagi (deadline ${TaskStore.formatDateTime(t.deadline)}).`;
        }

        function renderSubmission(t) {
            const area = document.getElementById('submissionArea');

            if (t.submission) {
                area.innerHTML = `
                    <h2 class="text-sm font-bold text-gray-900">Pengumpulan</h2>
                    <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-4 space-y-2 text-xs">
                        <p class="flex items-center gap-2 font-semibold text-emerald-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Sudah dikumpulkan
                        </p>
                        <p class="text-gray-600">Metode: <span class="font-semibold">${submissionMethodLabel(t.submission)}</span></p>
                        ${t.submission.image ? `<div class="mt-1"><img src="${t.submission.image}" alt="Bukti pengumpulan" class="rounded-lg border border-emerald-100 max-h-48 w-auto"></div>` : ''}
                        ${t.submission.link ? `<p class="text-gray-600 truncate">Tautan: <a class="text-[#4e46e5] hover:underline" href="${t.submission.link}" target="_blank" rel="noopener">${t.submission.link}</a></p>` : ''}
                        ${t.submission.fileName ? `<p class="text-gray-600">File: <span class="font-semibold">${t.submission.fileName}</span></p>` : ''}
                        ${t.submission.note ? `<p class="text-gray-600">Catatan: ${t.submission.note}</p>` : ''}
                        <p class="text-[10px] text-gray-400">Dikumpulkan ${TaskStore.formatDateTime(t.submission.at)}</p>
                    </div>
                    ${TaskStore.isPastDeadline(t)
                        ? '<p class="text-[11px] text-gray-400">Deadline sudah lewat, pengumpulan ulang tidak tersedia.</p>'
                        : '<button onclick="cancelSubmission()" class="w-full py-2.5 border border-gray-200 hover:bg-gray-50 rounded-xl text-xs font-semibold text-gray-600 transition">Batalkan &amp; kumpulkan ulang</button>'}
                `;
                return;
            }

            const past = TaskStore.isPastDeadline(t);
            area.innerHTML = `
                <h2 class="text-sm font-bold text-gray-900">Kumpulkan tugas</h2>
                <div class="flex items-center gap-1 bg-gray-100 rounded-xl p-1 text-[11px] font-semibold">
                    <button onclick="setMethod('image')" data-m="image" class="method-btn flex-1 py-1.5 rounded-lg">Upload Gambar</button>
                    <button onclick="setMethod('link')" data-m="link" class="method-btn flex-1 py-1.5 rounded-lg">Tautan</button>
                    <button onclick="setMethod('catatan')" data-m="catatan" class="method-btn flex-1 py-1.5 rounded-lg">Catatan</button>
                </div>
                <div id="methodFields"></div>
                <label class="flex items-center gap-2 text-[11px] text-gray-600">
                    <input id="noteInput" type="text" placeholder="Catatan tambahan (opsional)" class="w-full px-3 py-2 border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5]">
                </label>
                <p id="submitHint" class="text-[11px] ${past ? 'text-red-500' : 'text-gray-400'}">${past ? 'Deadline sudah lewat, tugas tidak dapat dikumpulkan.' : 'Pastikan berkas/tautan sudah benar sebelum mengumpulkan.'}</p>
                <button onclick="submitTask()" ${past ? 'disabled' : ''} class="w-full py-2.5 ${past ? 'bg-gray-200 text-gray-400 cursor-not-allowed' : 'bg-[#4e46e5] hover:bg-[#4338ca] text-white'} text-xs font-semibold rounded-xl transition">Kumpulkan Tugas</button>
            `;
            renderMethodFields();
            setMethodUi();
        }

        function submissionMethodLabel(s) {
            return { image: 'Upload Gambar', link: 'Tautan', catatan: 'Catatan' }[s.method] || 'Catatan';
        }

        function setMethod(m) {
            method = m;
            renderMethodFields();
            setMethodUi();
        }

        function setMethodUi() {
            document.querySelectorAll('.method-btn').forEach(btn => {
                if (btn.dataset.m === method) {
                    btn.className = 'method-btn flex-1 py-1.5 rounded-lg bg-white shadow-sm text-[#4e46e5]';
                } else {
                    btn.className = 'method-btn flex-1 py-1.5 rounded-lg text-gray-500';
                }
            });
        }

        function renderMethodFields() {
            const wrap = document.getElementById('methodFields');
            if (!wrap) { return; }
            if (method === 'image') {
                wrap.innerHTML = '<input id="imageInput" type="file" accept="image/*" onchange="previewImage(this)" class="w-full text-[11px] border border-dashed border-gray-300 rounded-xl px-3 py-2.5 bg-gray-50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#eef2ff] file:text-[#4e46e5] file:text-[11px] file:font-semibold">' +
                    '<div id="imagePreview" class="hidden mt-2"><img class="rounded-lg border border-gray-200 max-h-40 w-auto" alt="Pratinjau gambar"></div>';
            } else if (method === 'link') {
                wrap.innerHTML = '<input id="linkInput" type="url" placeholder="https://..." class="w-full px-3 py-2 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-[#4e46e5]">';
            } else {
                wrap.innerHTML = '<textarea id="catatanInput" rows="3" placeholder="Tulis ringkasan pengerjaanmu..." class="w-full px-3 py-2 border border-gray-200 rounded-xl text-xs focus:outline-none focus:border-[#4e46e5]"></textarea>';
            }
        }

        function previewImage(input) {
            const wrap = document.getElementById('imagePreview');
            if (!input.files || !input.files.length) {
                wrap.classList.add('hidden');
                return;
            }
            const file = input.files[0];
            const reader = new FileReader();
            reader.onload = function (e) {
                wrap.querySelector('img').src = e.target.result;
                wrap.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }

        function toggleStep(index) {
            TaskStore.toggleStep(taskId, index);
            render();
        }

        function updateStatus() {
            const value = document.getElementById('statusSelect').value;
            TaskStore.update(taskId, { status: value });
            render();
            toast('Status diperbarui: ' + value);
        }

        function submitTask() {
            const t = task();
            if (!t || TaskStore.isPastDeadline(t)) {
                toast('Deadline sudah lewat, tidak dapat mengumpulkan.', true);
                render();
                return;
            }
            const payload = { method: method };
            payload.note = (document.getElementById('noteInput').value || '').trim();

            if (method === 'image') {
                const input = document.getElementById('imageInput');
                if (!input.files.length) { toast('Pilih gambar terlebih dahulu.', true); return; }
                const file = input.files[0];
                toast('Memproses gambar...');
                compressImage(file, 1000, 0.7).then(function (dataUrl) {
                    payload.image = dataUrl;
                    payload.fileName = file.name;
                    finalizeSubmit(t.id, payload);
                }).catch(function () {
                    toast('Gagal memproses gambar. Coba gambar lain.', true);
                });
                return;
            }

            if (method === 'link') {
                const link = (document.getElementById('linkInput').value || '').trim();
                if (!link) { toast('Masukkan tautan pengumpulan.', true); return; }
                payload.link = link;
            } else {
                const catatan = (document.getElementById('catatanInput').value || '').trim();
                if (!catatan) { toast('Tulis catatan pengerjaanmu.', true); return; }
                payload.note = catatan + (payload.note ? ' — ' + payload.note : '');
            }

            finalizeSubmit(t.id, payload);
        }

        function compressImage(file, maxDimension, quality) {
            return new Promise(function (resolve, reject) {
                const reader = new FileReader();
                reader.onerror = function () { reject(new Error('read-failed')); };
                reader.onload = function (e) {
                    const img = new Image();
                    img.onerror = function () { reject(new Error('decode-failed')); };
                    img.onload = function () {
                        let width = img.naturalWidth;
                        let height = img.naturalHeight;
                        if (width > height && width > maxDimension) {
                            height = Math.round((height * maxDimension) / width);
                            width = maxDimension;
                        } else if (height >= width && height > maxDimension) {
                            width = Math.round((width * maxDimension) / height);
                            height = maxDimension;
                        }
                        const canvas = document.createElement('canvas');
                        canvas.width = width;
                        canvas.height = height;
                        canvas.getContext('2d').drawImage(img, 0, 0, width, height);
                        resolve(canvas.toDataURL('image/jpeg', quality));
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });
        }

        function finalizeSubmit(id, payload) {
            TaskStore.submit(id, payload);
            const saved = TaskStore.get(id);
            render();
            if (!saved || !saved.submission) {
                toast('Gagal menyimpan pengumpulan. Gambar mungkin terlalu besar.', true);
                return;
            }
            toast('Tugas berhasil dikumpulkan!');
        }

        function cancelSubmission() {
            if (!confirm('Batalkan pengumpulan tugas ini?')) { return; }
            TaskStore.cancelSubmission(taskId);
            render();
            toast('Pengumpulan dibatalkan.');
        }

        function toast(message, isError) {
            const wrap = document.getElementById('toastWrap');
            const el = document.createElement('div');
            el.className = 'text-xs font-medium px-4 py-3 rounded-xl shadow-lg flex items-center gap-2 ' + (isError ? 'bg-red-600 text-white' : 'bg-gray-900 text-white');
            el.textContent = message;
            wrap.appendChild(el);
            setTimeout(() => el.remove(), 3000);
        }

        function tickClock() {
            const el = document.getElementById('clock');
            if (el) { el.textContent = TaskStore.formatLongDate(new Date()) + ' · ' + new Date().toLocaleTimeString('id-ID'); }
            const t = task();
            if (t) { renderDeadlineBanner(t); }
        }

        render();
        tickClock();
        setInterval(tickClock, 1000);
        window.addEventListener('focus', render);
        window.addEventListener('storage', render);
    </script>
</body>
</html>
