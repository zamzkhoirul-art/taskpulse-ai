(function () {
    'use strict';

    var KEY = window.TaskPulseStorageKey ? window.TaskPulseStorageKey('taskpulse.calendar-notes.v1') : 'taskpulse.calendar-notes.v1.guest';

    var CATEGORIES = {
        kuliah: { label: 'Agenda Perkuliahan', color: 'bg-teal-500', badge: 'bg-teal-50 text-teal-600', border: 'border-teal-200', dot: 'bg-teal-500' },
        tugas: { label: 'Tenggat Tugas', color: 'bg-[#4e46e5]', badge: 'bg-indigo-50 text-[#4e46e5]', border: 'border-indigo-200', dot: 'bg-[#4e46e5]' },
        materi: { label: 'Materi Kuliah', color: 'bg-sky-500', badge: 'bg-sky-50 text-sky-600', border: 'border-sky-200', dot: 'bg-sky-500' },
        ujian: { label: 'Ujian / Kuis', color: 'bg-rose-500', badge: 'bg-rose-50 text-rose-600', border: 'border-rose-200', dot: 'bg-rose-500' },
        lainnya: { label: 'Lainnya', color: 'bg-gray-400', badge: 'bg-gray-100 text-gray-600', border: 'border-gray-200', dot: 'bg-gray-400' }
    };

    function pad(n) {
        return String(n).padStart(2, '0');
    }

    function toKey(value) {
        var d = value instanceof Date ? value : new Date(value);
        return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
    }

    function makeId() {
        return 'n' + Date.now().toString(36) + Math.random().toString(36).slice(2, 7);
    }

    function seed() {
        var now = new Date();
        function day(offset) {
            var d = new Date(now);
            d.setDate(d.getDate() + offset);
            return toKey(d);
        }
        return [
            { id: makeId(), date: day(0), time: '08.00', category: 'kuliah', title: 'Kuliah: Basis Data', description: 'Ruang Lab 3, pertemuan 6.' },
            { id: makeId(), date: day(0), time: '09.00', category: 'materi', title: 'Materi: Normalisasi Basis Data', description: 'Baca slide pertemuan 5 dan catat poin penting.' },
            { id: makeId(), date: day(2), time: '13.00', category: 'ujian', title: 'Kuis Struktur Data', description: 'Fokus pada sorting dan kompleksitas algoritma.' }
        ];
    }

    function read() {
        try {
            var raw = localStorage.getItem(KEY);
            if (!raw) {
                var seeded = seed();
                write(seeded);
                return seeded;
            }
            var parsed = JSON.parse(raw);
            return Array.isArray(parsed) ? parsed : seed();
        } catch (e) {
            return seed();
        }
    }

    function write(list) {
        try {
            localStorage.setItem(KEY, JSON.stringify(list));
            return true;
        } catch (e) {
            return false;
        }
    }

    var notes = read();

    function all() {
        return notes.slice().sort(function (a, b) {
            if (a.date === b.date) {
                return (a.time || '').localeCompare(b.time || '');
            }
            return a.date < b.date ? -1 : 1;
        });
    }

    function forDate(key) {
        return all().filter(function (note) { return note.date === key; });
    }

    function add(note) {
        var entry = {
            id: makeId(),
            date: note.date,
            time: note.time || '',
            category: CATEGORIES[note.category] ? note.category : 'lainnya',
            title: note.title || 'Tanpa judul',
            description: note.description || '',
            createdAt: new Date().toISOString()
        };
        notes.push(entry);
        write(notes);
        return entry;
    }

    function update(id, patch) {
        notes = notes.map(function (note) {
            if (note.id !== id) {
                return note;
            }
            var merged = Object.assign({}, note, patch);
            if (!CATEGORIES[merged.category]) {
                merged.category = 'lainnya';
            }
            return merged;
        });
        write(notes);
        return get(id);
    }

    function get(id) {
        return notes.filter(function (note) { return note.id === id; })[0] || null;
    }

    function remove(id) {
        notes = notes.filter(function (note) { return note.id !== id; });
        write(notes);
    }

    function countForMonth(year, month) {
        return all().filter(function (note) {
            var parts = note.date.split('-').map(Number);
            return parts[0] === year && (parts[1] - 1) === month;
        }).length;
    }

    function reset() {
        notes = seed();
        write(notes);
    }

    window.CalendarStore = {
        KEY: KEY,
        CATEGORIES: CATEGORIES,
        all: all,
        get: get,
        forDate: forDate,
        add: add,
        update: update,
        remove: remove,
        countForMonth: countForMonth,
        toKey: toKey,
        reset: reset
    };
})();
