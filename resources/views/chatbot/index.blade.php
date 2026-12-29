<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TaskPulse AI - {{ auth()->user()->isDosen() ? 'Asisten Dosen' : 'Asisten Belajar' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/settings.js') }}"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .live-dot { animation: pulse 1.6s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }
        .type-dot { animation: bounce 1s infinite; }
        .type-dot:nth-child(2) { animation-delay: 0.15s; }
        .type-dot:nth-child(3) { animation-delay: 0.3s; }
        @keyframes bounce { 0%, 100% { transform: translateY(0); opacity: .4; } 50% { transform: translateY(-3px); opacity: 1; } }
        #chatScroll { scrollbar-width: thin; }
        #chatScroll::-webkit-scrollbar { width: 6px; }
        #chatScroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 9999px; }
    </style>
</head>
<body class="bg-[#f8fafc] min-h-screen flex text-gray-800">

    <!-- SIDEBAR KIRI -->
    @if (auth()->user()->isDosen())
        @include('partials.dosen-sidebar', ['active' => 'chatbot'])
    @else
        @include('partials.student-sidebar', ['active' => 'chatbot'])
    @endif

    <!-- KONTEN UTAMA -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <header class="bg-white border-b border-gray-100 h-16 px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="text-xs text-gray-400 flex items-center gap-2">
                <span>{{ auth()->user()->isDosen() ? 'Dosen' : 'Ruang belajar' }}</span>
                <span>/</span>
                <span class="font-semibold text-gray-800">Chatbot AI</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="flex items-center gap-1.5 bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2.5 py-1 rounded-full">
                    <span class="live-dot w-1.5 h-1.5 rounded-full bg-emerald-500"></span> ONLINE
                </span>
                <span class="text-xs text-gray-600 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100" id="clock">—</span>
                <div class="w-8 h-8 rounded-full bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center font-bold text-xs">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            </div>
        </header>

        <div class="p-8 flex-1 min-h-0">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 h-full">

                <!-- Panel Chat -->
                <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col min-h-[560px] max-h-[calc(100vh-8rem)]">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#4e46e5] text-white flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">{{ auth()->user()->isDosen() ? 'Asisten Dosen' : 'Asisten Belajar' }}</p>
                                <p class="text-[10px] text-gray-400" id="assistantStatus">{{ auth()->user()->isDosen() ? 'Siap membantu pengelolaan kelas' : 'Siap membantu kamu belajar' }}</p>
                            </div>
                        </div>
                        <button onclick="clearChat()" class="text-[11px] font-semibold text-gray-400 hover:text-red-500 transition">Bersihkan</button>
                    </div>

                    <div id="chatScroll" class="flex-1 overflow-y-auto px-6 py-5 space-y-4">
                        <div id="messages" class="space-y-4"></div>
                        <div id="typing" class="hidden items-center gap-1.5 text-gray-400">
                            <span class="type-dot w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                            <span class="type-dot w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                            <span class="type-dot w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                            <span class="text-[10px] ml-1">Asisten sedang mengetik…</span>
                        </div>
                    </div>

                    <div class="px-6 pb-4">
                        <div class="flex flex-wrap gap-2 mb-3" id="quickPrompts"></div>
                        <div class="flex items-end gap-2 bg-gray-50 border border-gray-200 rounded-2xl p-2 focus-within:border-[#4e46e5]">
                            <textarea id="chatInput" rows="1" placeholder="Tulis pertanyaanmu…" class="flex-1 bg-transparent text-xs text-gray-800 resize-none outline-none px-2 py-1.5 max-h-28"></textarea>
                            <button id="sendBtn" onclick="sendFromInput()" class="w-9 h-9 shrink-0 rounded-xl bg-[#4e46e5] hover:bg-[#4338ca] text-white flex items-center justify-center transition disabled:opacity-50" title="Kirim">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            </button>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2">Enter untuk kirim · Shift+Enter baris baru. Jawaban AI bisa saja kurang tepat, verifikasi ya.</p>
                    </div>
                </div>

                <!-- Panel Kanan -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <h2 class="text-sm font-bold text-gray-900 mb-1">Konteks tugas</h2>
                        <p class="text-[11px] text-gray-400 mb-4">{{ auth()->user()->isDosen() ? 'Asisten memakai daftar tugas yang Anda unggah agar saran lebih relevan.' : 'Asisten memakai daftar tugas aktifmu agar saran lebih relevan.' }}</p>
                        <div class="flex items-center justify-between bg-[#f8fafc] border border-gray-100 rounded-xl px-3.5 py-3">
                            <div>
                                <p class="text-xs font-semibold text-gray-900"><span id="contextCount">0</span> {{ auth()->user()->isDosen() ? 'tugas saya' : 'tugas aktif' }}</p>
                                <p class="text-[10px] text-gray-400" id="contextNext">Belum ada deadline mendesak</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input id="contextToggle" type="checkbox" class="sr-only peer" checked onchange="refreshContext()">
                                <span class="w-9 h-5 bg-gray-200 peer-checked:bg-[#4e46e5] rounded-full transition after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:w-4 after:h-4 after:rounded-full after:transition peer-checked:after:translate-x-4"></span>
                            </label>
                        </div>
                        <button onclick="sendMessage('Analisis tugas aktifku dan susun langkah pertama untuk yang paling mendesak.')" class="w-full mt-3 bg-[#eef2ff] hover:bg-indigo-100 text-[#4e46e5] text-xs font-semibold py-2.5 rounded-xl transition">Analisis tugas saya</button>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <h2 class="text-sm font-bold text-gray-900 mb-3">Topik cepat</h2>
                        <div class="space-y-2" id="topicList"></div>
                    </div>

                    <div class="bg-[#4e46e5] text-white rounded-2xl p-6 shadow-md">
                        @if (auth()->user()->isDosen())
                            <p class="text-xs font-semibold mb-1">Butuh bantuan mengajar?</p>
                            <p class="text-[11px] text-indigo-100/90 leading-relaxed">Buka Kelola Tugas untuk menyusun tugas, deadline, dan instruksi untuk mahasiswa.</p>
                            <a href="{{ route('tugas.kelola') }}" class="inline-block text-xs font-semibold hover:underline mt-3">Ke Kelola Tugas →</a>
                        @else
                            <p class="text-xs font-semibold mb-1">Butuh rencana detail?</p>
                            <p class="text-[11px] text-indigo-100/90 leading-relaxed">Buka Prioritas AI untuk jadwal belajar per tugas dari deadline terdekat.</p>
                            <a href="{{ route('prioritas.index') }}" class="inline-block text-xs font-semibold hover:underline mt-3">Ke Prioritas AI →</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="{{ asset('js/task-store.js') }}"></script>
    <script>
        const CHATBOT_URL = "{{ route('chatbot.balas') }}";
        const CHAT_KEY = window.TaskPulseStorageKey ? window.TaskPulseStorageKey('taskpulse.chat.v1') : 'taskpulse.chat.v1.guest';
        const IS_DOSEN = @json(auth()->user()->isDosen());
        const CURRENT_USER = @json(['id' => auth()->user()->id, 'name' => auth()->user()->name]);

        const QUICK_PROMPTS = IS_DOSEN ? [
            'Bantu saya menyusun instruksi tugas yang jelas',
            'Buat rubrik penilaian singkat untuk tugas presentasi',
            'Bagaimana cara membagi tugas kelompok secara adil?',
            'Beri ide aktivitas kelas yang interaktif'
        ] : [
            'Tugas mana yang harus kukerjakan dulu?',
            'Jelaskan materi Normalisasi Basis Data secara singkat',
            'Bagaimana cara mengatur waktu belajar?',
            'Aku butuh motivasi, bantu aku fokus'
        ];

        const TOPICS = IS_DOSEN ? [
            { icon: '📝', title: 'Susun instruksi tugas', prompt: 'Bantu saya membuat instruksi tugas yang jelas, terukur, dan mudah dipahami mahasiswa.' },
            { icon: '📊', title: 'Rubrik penilaian', prompt: 'Buat rubrik penilaian singkat untuk tugas presentasi kelompok.' },
            { icon: '👥', title: 'Aktivitas kelas', prompt: 'Beri ide aktivitas kelas interaktif untuk mata kuliah ini: ' },
            { icon: '💬', title: 'Umpan balik mahasiswa', prompt: 'Bantu saya menyusun umpan balik konstruktif untuk mahasiswa.' },
            { icon: '⏰', title: 'Kelola deadline', prompt: 'Bantu saya menyusun jadwal tugas yang realistis untuk satu semester.' }
        ] : [
            { icon: '🎯', title: 'Prioritaskan tugas', prompt: 'Bantu aku menentukan prioritas tugas minggu ini.' },
            { icon: '📚', title: 'Pahami materi', prompt: 'Jelaskan materi kuliah berikut dengan sederhana: ' },
            { icon: '⏰', title: 'Atur jadwal', prompt: 'Buat jadwal belajar 2 jam untuk malam ini.' },
            { icon: '📝', title: 'Susun proposal/laporan', prompt: 'Beri kerangka penulisan laporan tugas.' },
            { icon: '💪', title: 'Anti-prokrastinasi', prompt: 'Aku sulit mulai belajar, beri strategi praktis.' }
        ];

        let messages = loadMessages();
        let sending = false;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function loadMessages() {
            try {
                const raw = localStorage.getItem(CHAT_KEY);
                if (raw) {
                    const parsed = JSON.parse(raw);
                    if (Array.isArray(parsed) && parsed.length) { return parsed; }
                }
            } catch (e) { /* abaikan */ }
            return [{
                role: 'assistant',
                content: IS_DOSEN
                    ? 'Hai {{ auth()->user()->name }}! 👋 Aku Asisten Dosen TaskPulse. Tanya apa saja soal penyusunan tugas, rubrik penilaian, aktivitas kelas, atau pengelolaan deadline. Aku bisa membaca daftar tugas yang kamu unggah kalau konteks dinyalakan.'
                    : 'Hai {{ auth()->user()->name }}! 👋 Aku Asisten Belajar TaskPulse. Tanya apa saja soal tugas, materi, atau strategi belajar. Aku bisa membaca daftar tugas aktifmu kalau konteks dinyalakan.',
                at: new Date().toISOString(),
                source: 'ai'
            }];
        }

        function saveMessages() {
            try { localStorage.setItem(CHAT_KEY, JSON.stringify(messages.slice(-50))); } catch (e) { /* abaikan */ }
        }

        function escapeHtml(value) {
            return String(value == null ? '' : value)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        function formatTime(value) {
            const d = new Date(value);
            return String(d.getHours()).padStart(2, '0') + '.' + String(d.getMinutes()).padStart(2, '0');
        }

        function render() {
            const box = document.getElementById('messages');
            box.innerHTML = '';

            messages.forEach(msg => {
                const isUser = msg.role === 'user';
                const wrap = document.createElement('div');
                wrap.className = 'flex ' + (isUser ? 'justify-end' : 'justify-start');

                const bubble = document.createElement('div');
                bubble.className = isUser
                    ? 'max-w-[80%] bg-[#4e46e5] text-white rounded-2xl rounded-br-sm px-4 py-2.5'
                    : 'max-w-[85%] bg-gray-50 border border-gray-100 text-gray-800 rounded-2xl rounded-bl-sm px-4 py-2.5';
                bubble.innerHTML =
                    `<p class="text-xs leading-relaxed whitespace-pre-wrap">${escapeHtml(msg.content)}</p>` +
                    `<p class="text-[9px] mt-1 ${isUser ? 'text-indigo-200' : 'text-gray-400'}">${formatTime(msg.at)}${(!isUser && msg.source === 'luring') ? ' · mode luring' : ''}</p>`;

                wrap.appendChild(bubble);
                box.appendChild(wrap);
            });

            const scroll = document.getElementById('chatScroll');
            scroll.scrollTop = scroll.scrollHeight;
        }

        function addMessage(role, content, source) {
            messages.push({ role: role, content: content, at: new Date().toISOString(), source: source || 'ai' });
            saveMessages();
            render();
        }

        function renderPrompts() {
            const box = document.getElementById('quickPrompts');
            QUICK_PROMPTS.forEach(text => {
                const btn = document.createElement('button');
                btn.className = 'text-[10px] font-medium text-gray-600 bg-gray-50 hover:bg-[#eef2ff] hover:text-[#4e46e5] border border-gray-100 px-3 py-1.5 rounded-full transition';
                btn.textContent = text;
                btn.addEventListener('click', () => sendMessage(text));
                box.appendChild(btn);
            });
        }

        function renderTopics() {
            const box = document.getElementById('topicList');
            TOPICS.forEach(topic => {
                const btn = document.createElement('button');
                btn.className = 'w-full flex items-center gap-3 text-left bg-gray-50 hover:bg-[#eef2ff] border border-gray-100 rounded-xl px-3.5 py-2.5 transition';
                btn.innerHTML = `<span class="text-base">${topic.icon}</span><span class="text-xs font-medium text-gray-700">${escapeHtml(topic.title)}</span>`;
                btn.addEventListener('click', () => sendMessage(topic.prompt));
                box.appendChild(btn);
            });
        }

        function contextTasks() {
            if (!window.TaskStore) { return []; }
            const allTasks = TaskStore.all();
            if (!IS_DOSEN) {
                return allTasks.filter(t => t.status !== 'Selesai');
            }
            return allTasks.filter(t => t.ownerId === CURRENT_USER.id || t.lecturer === CURRENT_USER.name);
        }

        function buildContext() {
            if (!document.getElementById('contextToggle').checked || !window.TaskStore) { return ''; }
            const active = contextTasks().slice(0, 10);
            return active.map(t => {
                return `- ${t.title} (${t.course}) · deadline ${TaskStore.formatDateTime(t.deadline)} · status ${t.status} · ${t.difficulty} · ${t.hours} jam`;
            }).join('\n');
        }

        function refreshContext() {
            const active = contextTasks();
            document.getElementById('contextCount').textContent = active.length;

            const sorted = active.slice().sort((a, b) => new Date(a.deadline) - new Date(b.deadline));
            const next = document.getElementById('contextNext');
            if (sorted.length) {
                next.textContent = 'Terdekat: ' + sorted[0].title;
            } else {
                next.textContent = 'Belum ada deadline mendesak';
            }
        }

        function localReply(text) {
            const q = text.toLowerCase();
            const active = contextTasks();

            if (/deadline|dulu|priorit|mendesak|urgent|mana yang/.test(q)) {
                if (!active.length) { return 'Saat ini tidak ada tugas aktif. Waktu yang tepat untuk istirahat atau belajar materi berikutnya. 😊'; }
                const sorted = active.slice().sort((a, b) => new Date(a.deadline) - new Date(b.deadline))[0];
                return `Kerjakan dulu "${sorted.title}" (${sorted.course}).\nDeadline: ${TaskStore.formatDateTime(sorted.deadline)}.\nLangkah pertama: buka detail tugas, selesaikan langkah pertamanya, lalu cicil ${sorted.hours} jam pengerjaan.`;
            }
            if (/jadwal|waktu|atur|rencana/.test(q) && IS_DOSEN) {
                return 'Susun deadline bertahap: tetapkan tanggal unggah, tanggal revisi, dan tanggal penilaian.\n1. Beri jarak minimal 3 hari antar tahap.\n2. Hindari menumpuk deadline di minggu ujian.\n3. Umumkan jadwal sejak awal semester.';
            }
            if (/jadwal|waktu|atur|rencana/.test(q)) {
                return 'Coba pola 50/10: 50 menit fokus, 10 menit istirahat, ulang 3–4 kali.\n1. Matikan notifikasi.\n2. Tulis target kecil yang selesai hari ini.\n3. Mulai dari tugas deadline terdekat.\nBuka Prioritas AI untuk jadwal otomatis.';
            }
            if (/materi|jelas|penjelasan/.test(q)) {
                return 'Untuk memahami materi: cari definisi inti → buat contoh → jelaskan ulang dengan kata sendiri → kerjakan 2–3 soal latihan.\nSebutkan topik spesifiknya, nanti aku bantu uraikan.';
            }
            if (/malas|semangat|fokus|prokrastin/.test(q)) {
                return 'Aturan 2 menit: mulai dari bagian paling kecil (buka file, tulis 1 kalimat).\nGerakan dulu, motivasi menyusul. Setelah 2 menit biasanya momentum muncul. 💪';
            }
            if (/halo|hai|hi|pagi|siang|malam/.test(q)) {
                return IS_DOSEN ? 'Halo! Siap bantu menyiapkan kelas. Mau mulai dari tugas atau rubrik penilaian?' : 'Halo! Siap bantu belajar. Mau mulai dari tugas mana?';
            }
            return IS_DOSEN
                ? 'Catatan: kunci API AI belum diatur, jadi aku menjawab mode luring.\nSementara itu: susun instruksi tugas yang spesifik, tentukan kriteria penilaian, dan beri tenggat yang realistis. Tanya lebih spesifik ya!'
                : 'Catatan: kunci API AI belum diatur, jadi aku menjawab mode luring.\nSementara itu: pilih tugas dengan deadline terdekat, pecah jadi langkah kecil, dan mulai dari langkah paling mudah. Tanya lebih spesifik ya!';
        }

        async function sendMessage(rawText) {
            const text = String(rawText || '').trim();
            if (!text || sending) { return; }

            addMessage('user', text, 'user');
            setBusy(true);

            try {
                const response = await fetch(CHATBOT_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        messages: messages.slice(-12).map(m => ({ role: m.role, content: m.content })),
                        context: buildContext()
                    })
                });

                if (response.ok) {
                    const data = await response.json();
                    addMessage('assistant', data.balasan, 'ai');
                } else {
                    addMessage('assistant', localReply(text), 'luring');
                }
            } catch (error) {
                addMessage('assistant', localReply(text), 'luring');
            } finally {
                setBusy(false);
            }
        }

        function setBusy(state) {
            sending = state;
            document.getElementById('sendBtn').disabled = state;
            document.getElementById('typing').classList.toggle('hidden', !state);
            document.getElementById('typing').classList.toggle('flex', state);
            document.getElementById('assistantStatus').textContent = state ? 'Sedang mengetik…' : 'Siap membantu kamu belajar';
        }

        function sendFromInput() {
            const input = document.getElementById('chatInput');
            const text = input.value;
            input.value = '';
            input.style.height = 'auto';
            sendMessage(text);
        }

        function clearChat() {
            if (!confirm('Bersihkan seluruh percakapan?')) { return; }
            try { localStorage.removeItem(CHAT_KEY); } catch (e) { /* abaikan */ }
            messages = loadMessages();
            render();
        }

        function tickClock() {
            const now = new Date();
            document.getElementById('clock').textContent = TaskStore.formatLongDate(now) + ' · ' + now.toLocaleTimeString('id-ID');
        }

        const input = document.getElementById('chatInput');
        input.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                sendFromInput();
            }
        });
        input.addEventListener('input', () => {
            input.style.height = 'auto';
            input.style.height = Math.min(input.scrollHeight, 112) + 'px';
        });

        renderPrompts();
        renderTopics();
        render();
        refreshContext();
        tickClock();
        setInterval(tickClock, 1000);
        setInterval(refreshContext, 30000);
        window.addEventListener('storage', refreshContext);
    </script>
</body>
</html>
