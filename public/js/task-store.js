(function () {
    'use strict';

    var SHARED_KEY = 'taskpulse.tasks.v1.shared';
    var MIGRATION_KEY = 'taskpulse.tasks.migrated.v1.shared';
    var STATE_KEY = window.TaskPulseStorageKey ? window.TaskPulseStorageKey('taskpulse.tasks.state.v1') : 'taskpulse.tasks.state.v1.guest';
    var ATT_KEY = window.TaskPulseStorageKey ? window.TaskPulseStorageKey('taskpulse.attendance.v1') : 'taskpulse.attendance.v1.guest';
    var MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    var MONTHS_SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    var DAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    function at(offsetDays, hh, mm) {
        var d = new Date();
        d.setDate(d.getDate() + offsetDays);
        d.setHours(hh, mm, 0, 0);
        return d.toISOString();
    }

    function defaultSteps() {
        return [
            { title: 'Baca ulang instruksi & kumpulkan referensi', note: 'Pahami kriteria penilaian dan sumber yang dibutuhkan.', minutes: 30, done: false },
            { title: 'Kerjakan bagian inti tugas', note: 'Fokus pada bagian yang paling menentukan nilai.', minutes: 60, done: false },
            { title: 'Periksa ulang & rapikan hasil', note: 'Cek kesalahan sebelum dikumpulkan.', minutes: 30, done: false }
        ];
    }

    function seed() {
        return [
            {
                id: 'normalisasi-basis-data',
                title: 'Laporan Normalisasi Basis Data',
                course: 'Basis Data',
                courseCode: 'IF2231',
                lecturer: 'Dr. Sari Wulandari',
                type: 'Laporan praktikum',
                difficulty: 'Sulit',
                hours: 4,
                deadline: at(1, 23, 59),
                status: 'Belum Dikerjakan',
                description: 'Lakukan normalisasi basis data untuk studi kasus sistem perpustakaan hingga bentuk normal ketiga (3NF). Jelaskan dependensi fungsional, perubahan struktur tabel pada setiap tahap, dan relasi antarentitas dalam laporan praktikum.',
                steps: [
                    { title: 'Identifikasi entitas dan dependensi fungsional', note: 'Tentukan atribut, kunci utama, dan relasi dari studi kasus.', minutes: 40, done: false },
                    { title: 'Normalisasi tabel hingga 1NF dan 2NF', note: 'Hilangkan atribut multivalue dan dependensi parsial.', minutes: 50, done: false },
                    { title: 'Lanjutkan ke 3NF dan validasi relasi', note: 'Periksa dependensi transitif serta integritas antartabel.', minutes: 50, done: false },
                    { title: 'Susun draf laporan praktikum', note: 'Rapikan dokumentasi tiap tahap normalisasi.', minutes: 60, done: false }
                ],
                submission: null
            },
            {
                id: 'algoritma-sorting',
                title: 'Implementasi Algoritma Sorting',
                course: 'Struktur Data',
                courseCode: 'IF2110',
                lecturer: 'Budi Hartono, M.Kom',
                type: 'Tugas pemrograman',
                difficulty: 'Sulit',
                hours: 3,
                deadline: at(2, 17, 0),
                status: 'Belum Dikerjakan',
                description: 'Implementasikan minimal tiga algoritma pengurutan (bubble, merge, quick) beserta analisis kompleksitas waktunya. Lampirkan kode sumber dan hasil pengujian.',
                steps: defaultSteps(),
                submission: null
            },
            {
                id: 'evaluasi-heuristik',
                title: 'Evaluasi Heuristik Aplikasi',
                course: 'Interaksi Manusia & Komputer',
                courseCode: 'IF2340',
                lecturer: 'Rina Kusuma, M.T',
                type: 'Analisis individu',
                difficulty: 'Sedang',
                hours: 2,
                deadline: at(2, 23, 59),
                status: 'Belum Dikerjakan',
                description: 'Evaluasi sebuah aplikasi mobile menggunakan 10 prinsip heuristik Nielsen. Berikan temuan, bukti tangkapan layar, dan rekomendasi perbaikan.',
                steps: defaultSteps(),
                submission: null
            },
            {
                id: 'distribusi-probabilitas',
                title: 'Latihan Distribusi Probabilitas',
                course: 'Statistika',
                courseCode: 'IF2201',
                lecturer: 'Agus Prasetyo, M.Si',
                type: 'Latihan soal',
                difficulty: 'Sedang',
                hours: 2,
                deadline: at(4, 23, 59),
                status: 'Belum Dikerjakan',
                description: 'Selesaikan 10 soal distribusi normal dan binomial. Tuliskan langkah pengerjaan secara lengkap.',
                steps: defaultSteps(),
                submission: null
            },
            {
                id: 'website-perpustakaan',
                title: 'Proyek Website Perpustakaan',
                course: 'Pemrograman Web',
                courseCode: 'IF2320',
                lecturer: 'Dewi Lestari, M.Kom',
                type: 'Proyek kelompok',
                difficulty: 'Sulit',
                hours: 6,
                deadline: at(7, 23, 59),
                status: 'Belum Dikerjakan',
                description: 'Bangun aplikasi perpustakaan sederhana beserta fitur peminjaman dan pengembalian. Kerjakan dalam kelompok dan unggah tautan repositori.',
                steps: defaultSteps(),
                submission: null
            },
            {
                id: 'artikel-teknologi',
                title: 'Ringkasan Artikel Teknologi',
                course: 'Bahasa Inggris',
                courseCode: 'UN1201',
                lecturer: 'Michael Tan, M.A',
                type: 'Tugas menulis',
                difficulty: 'Mudah',
                hours: 1.5,
                deadline: at(-1, 23, 59),
                status: 'Belum Dikerjakan',
                description: 'Buat ringkasan 300 kata dari satu artikel teknologi terbaru dan sertakan opini singkat.',
                steps: defaultSteps(),
                submission: null
            },
            {
                id: 'kuis-struktur-data',
                title: 'Kuis Struktur Data',
                course: 'Struktur Data',
                courseCode: 'IF2110',
                lecturer: 'Budi Hartono, M.Kom',
                type: 'Kuis online',
                difficulty: 'Sedang',
                hours: 1,
                deadline: at(-3, 10, 0),
                status: 'Belum Dikerjakan',
                description: 'Kuis pilihan ganda seputar linked list, stack, dan queue.',
                steps: [
                    { title: 'Kerjakan kuis online', note: 'Satu kali percobaan.', minutes: 60, done: false }
                ],
                submission: null
            }
        ];
    }

    function sharedTask(task) {
        return {
            id: task.id,
            title: task.title,
            course: task.course,
            courseCode: task.courseCode || '-',
            lecturer: task.lecturer || '-',
            ownerId: task.ownerId || null,
            type: task.type || 'Tugas Baru',
            difficulty: task.difficulty || 'Sedang',
            hours: typeof task.hours === 'number' ? task.hours : 2,
            deadline: task.deadline,
            description: task.description || '',
            steps: (task.steps || defaultSteps()).map(function (step) {
                return { title: step.title, note: step.note || '', minutes: step.minutes || 0, done: false };
            })
        };
    }

    function migrateLegacyTasks(tasks) {
        try {
            if (localStorage.getItem(MIGRATION_KEY)) { return tasks; }
            var prefix = 'taskpulse.tasks.v1.';
            var known = {};
            tasks.forEach(function (task) { known[task.id] = true; });

            for (var i = 0; i < localStorage.length; i++) {
                var key = localStorage.key(i);
                if (!key || key.indexOf(prefix) !== 0 || key === SHARED_KEY) { continue; }
                var parsed = JSON.parse(localStorage.getItem(key) || '[]');
                if (!Array.isArray(parsed)) { continue; }
                parsed.forEach(function (task) {
                    if (!task || !task.id || !task.ownerId || known[task.id]) { return; }
                    tasks.push(sharedTask(task));
                    known[task.id] = true;
                });
            }

            localStorage.setItem(MIGRATION_KEY, '1');
        } catch (e) {
            // abaikan; tugas lama tidak wajib dimigrasikan
        }
        return tasks;
    }

    function readShared() {
        try {
            var raw = localStorage.getItem(SHARED_KEY);
            var parsed = raw ? JSON.parse(raw) : null;

            if (!Array.isArray(parsed) || parsed.length === 0) {
                parsed = migrateLegacyTasks(seed());
                writeShared(parsed);
            }

            return parsed;
        } catch (e) {
            return seed();
        }
    }

    function writeShared(tasks) {
        try {
            localStorage.setItem(SHARED_KEY, JSON.stringify(tasks));
            return true;
        } catch (e) {
            return false;
        }
    }

    function readState() {
        try {
            var raw = localStorage.getItem(STATE_KEY);
            var parsed = raw ? JSON.parse(raw) : null;
            return parsed && typeof parsed === 'object' && !Array.isArray(parsed) ? parsed : {};
        } catch (e) {
            return {};
        }
    }

    function writeState(state) {
        try {
            localStorage.setItem(STATE_KEY, JSON.stringify(state));
            return true;
        } catch (e) {
            return false;
        }
    }

    function mergeTask(task, state) {
        var personal = state[task.id] || {};
        var steps = Array.isArray(personal.steps) && personal.steps.length ? personal.steps : task.steps;
        return Object.assign({}, task, {
            status: personal.status || 'Belum Dikerjakan',
            steps: steps.map(function (step) { return Object.assign({}, step); }),
            submission: personal.submission || null
        });
    }

    function all() {
        var state = readState();
        return readShared().map(function (task) { return mergeTask(task, state); });
    }

    function get(id) {
        var state = readState();
        var task = readShared().filter(function (t) { return t.id === id; })[0];
        return task ? mergeTask(task, state) : null;
    }

    function update(id, patch) {
        var personalFields = { status: true, steps: true, submission: true };
        var sharedPatch = {};
        var personalPatch = {};

        Object.keys(patch).forEach(function (key) {
            if (personalFields[key]) {
                personalPatch[key] = patch[key];
            } else {
                sharedPatch[key] = patch[key];
            }
        });

        if (Object.keys(sharedPatch).length) {
            writeShared(readShared().map(function (task) {
                return task.id === id ? Object.assign({}, task, sharedPatch) : task;
            }));
        }

        if (Object.keys(personalPatch).length) {
            var state = readState();
            state[id] = Object.assign({}, state[id] || {}, personalPatch);
            writeState(state);
        }

        return get(id);
    }

    function toggleStep(id, index) {
        var task = get(id);
        if (!task) { return null; }
        if (task.steps[index]) {
            task.steps[index].done = !task.steps[index].done;
        }
        if (task.status === 'Belum Dikerjakan' && task.steps.some(function (s) { return s.done; })) {
            task.status = 'Sedang Dikerjakan';
        }
        return update(id, { steps: task.steps, status: task.status });
    }

    function submit(id, payload) {
        var task = get(id);
        if (!task) { return null; }
        var submission = {
            method: payload.method || 'catatan',
            link: payload.link || '',
            fileName: payload.fileName || '',
            image: payload.image || '',
            note: payload.note || '',
            at: new Date().toISOString()
        };
        return update(id, { submission: submission, status: 'Selesai' });
    }

    function addTask(task) {
        var tasks = readShared();
        var stored = sharedTask(task);
        tasks.push(stored);
        writeShared(tasks);
        return mergeTask(stored, readState());
    }

    function removeTask(id) {
        writeShared(readShared().filter(function (t) { return t.id !== id; }));
        var state = readState();
        if (state[id]) {
            delete state[id];
            writeState(state);
        }
    }

    function attendanceRead() {
        try {
            var raw = localStorage.getItem(ATT_KEY);
            if (!raw) { return {}; }
            var parsed = JSON.parse(raw);
            if (!parsed || typeof parsed !== 'object' || Array.isArray(parsed)) { return {}; }
            return parsed;
        } catch (e) {
            return {};
        }
    }

    function attendanceWrite(data) {
        try {
            localStorage.setItem(ATT_KEY, JSON.stringify(data));
            return true;
        } catch (e) {
            return false;
        }
    }

    function attendanceAll() {
        return attendanceRead();
    }

    function attendanceFor(taskId) {
        var all = attendanceRead();
        return all[taskId] || {};
    }

    function setAttendance(taskId, studentId, status) {
        var all = attendanceRead();
        if (!all[taskId]) { all[taskId] = {}; }
        if (status) {
            all[taskId][studentId] = status;
        } else {
            delete all[taskId][studentId];
        }
        attendanceWrite(all);
        return all[taskId];
    }

    function removeAttendance(taskId) {
        var all = attendanceRead();
        if (all[taskId]) {
            delete all[taskId];
            attendanceWrite(all);
        }
    }

    function cancelSubmission(id) {
        var task = get(id);
        if (!task || !task.submission) { return task; }
        var status = task.steps.some(function (s) { return s.done; }) ? 'Sedang Dikerjakan' : 'Belum Dikerjakan';
        return update(id, { submission: null, status: status });
    }

    function reset() {
        writeShared(seed());
        writeState({});
    }

    function deadline(task) {
        return new Date(task.deadline);
    }

    function isPastDeadline(task) {
        return Date.now() > deadline(task).getTime();
    }

    function countdown(task) {
        var diff = deadline(task).getTime() - Date.now();
        var past = diff < 0;
        diff = Math.abs(diff);
        var days = Math.floor(diff / 86400000);
        var hours = Math.floor((diff % 86400000) / 3600000);
        var minutes = Math.floor((diff % 3600000) / 60000);
        var seconds = Math.floor((diff % 60000) / 1000);
        return { past: past, days: days, hours: hours, minutes: minutes, seconds: seconds };
    }

    function pad(n) {
        return String(n).padStart(2, '0');
    }

    function formatDate(value) {
        var d = value instanceof Date ? value : new Date(value);
        return d.getDate() + ' ' + MONTHS_SHORT[d.getMonth()] + ' ' + d.getFullYear();
    }

    function formatDateTime(value) {
        var d = value instanceof Date ? value : new Date(value);
        return d.getDate() + ' ' + MONTHS_SHORT[d.getMonth()] + ' ' + d.getFullYear() + ' · ' + pad(d.getHours()) + '.' + pad(d.getMinutes());
    }

    function formatLongDate(value) {
        var d = value instanceof Date ? value : new Date(value);
        return DAYS[d.getDay()] + ', ' + d.getDate() + ' ' + MONTHS[d.getMonth()] + ' ' + d.getFullYear();
    }

    function monthName(index) {
        return MONTHS[index];
    }

    function dayName(index) {
        return DAYS[index];
    }

    function toKey(value) {
        var d = value instanceof Date ? value : new Date(value);
        return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    }

    function stepsProgress(task) {
        var total = task.steps.length || 1;
        var done = task.steps.filter(function (s) { return s.done; }).length;
        return { done: done, total: task.steps.length, percent: Math.round((done / total) * 100) };
    }

    window.TaskStore = {
        KEY: SHARED_KEY,
        all: all,
        get: get,
        update: update,
        toggleStep: toggleStep,
        submit: submit,
        cancelSubmission: cancelSubmission,
        addTask: addTask,
        removeTask: removeTask,
        attendanceAll: attendanceAll,
        attendanceFor: attendanceFor,
        setAttendance: setAttendance,
        removeAttendance: removeAttendance,
        reset: reset,
        deadline: deadline,
        isPastDeadline: isPastDeadline,
        countdown: countdown,
        stepsProgress: stepsProgress,
        formatDate: formatDate,
        formatDateTime: formatDateTime,
        formatLongDate: formatLongDate,
        monthName: monthName,
        dayName: dayName,
        toKey: toKey,
        MONTHS_SHORT: MONTHS_SHORT
    };
})();
