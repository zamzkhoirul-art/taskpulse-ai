<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskPulse AI - Detail Tugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/settings.js') }}"></script>
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#f8fafc] min-h-screen flex text-gray-800">

    <!-- SIDEBAR KIRI -->
    <aside class="w-64 bg-white border-r border-gray-100 flex flex-col justify-between hidden md:flex shrink-0">
        <div cla ss="p-6 flex items-center gap-3">
            <div class="w-8 h-8 bg-[#4e46e5] rounded-xl flex items-center justify-center text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <span class="font-bold text-gray-900 text-sm">TaskPulse AI</span>
        </div>
        <div class="px-4 py-2">
            <nav class="space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-gray-600 hover:bg-gray-50">Dashboard</a>
                <a href="{{ route('tugas.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold bg-[#eef2ff] text-[#4e46e5]">
                    <span>Daftar Tugas</span>
                    <span class="bg-indigo-100 text-[#4e46e5] text-[10px] px-2 py-0.5 rounded-full">6</span>
                </a>
            </nav>
        </div>
        <div class="p-4">
            <p class="text-xs font-semibold">{{ auth()->user()->name }}</p>
        </div>
    </aside>

    <!-- KONTEN UTAMA DETAIL TUGAS -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <div class="p-8 space-y-6">
            <!-- Back Link -->
            <a href="{{ route('tugas.index') }}" class="inline-flex items-center gap-1.5 text-xs text-gray-500 hover:text-[#4e46e5]">
                ← Kembali ke Daftar Tugas
            </a>

            <!-- Header Title & Action Buttons -->
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">Laporan Normalisasi Basis Data</h1>
                    <p class="text-xs text-gray-500">Basis Data · Laporan praktikum</p>
                </div>
                <div class="flex items-center gap-2">
                    <button class="px-3.5 py-2 border border-gray-200 rounded-xl text-xs font-medium text-gray-700 hover:bg-gray-50 flex items-center gap-1.5">
                        ✏️ Edit Tugas
                    </button>
                    <button class="px-3.5 py-2 border border-red-100 bg-red-50 text-red-600 rounded-xl text-xs font-medium hover:bg-red-100 flex items-center gap-1.5">
                        🗑️ Hapus
                    </button>
                </div>
            </div>

            <!-- Banner Warning Deadline -->
            <div class="bg-red-50/80 border border-red-100 rounded-2xl p-4 flex items-center gap-3 text-red-600 text-xs">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Deadline besok, 13 Oktober 2026 pukul 23.59. Selesaikan tahap 3NF hari ini agar ada waktu untuk pemeriksaan.</span>
            </div>

            <!-- Layout 2 Kolom -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kolom Kiri: Detail & Step AI -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Tentang Tugas -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm space-y-4">
                        <h2 class="text-sm font-bold text-gray-900">Tentang tugas</h2>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Lakukan normalisasi basis data untuk studi kasus sistem perpustakaan hingga bentuk normal ketiga (3NF). Jelaskan dependensi fungsional, perubahan struktur tabel pada setiap tahap, dan relasi antarentitas dalam laporan praktikum.
                        </p>
                        <div class="grid grid-cols-3 gap-4 pt-2 border-t border-gray-50 text-xs">
                            <div>
                                <p class="text-[10px] text-gray-400">Tingkat kesulitan</p>
                                <span class="bg-red-50 text-red-500 font-semibold text-[10px] px-2 py-0.5 rounded-full inline-block mt-1">Sulit</span>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400">Estimasi waktu</p>
                                <p class="font-bold text-gray-900 mt-1">4 jam</p>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400">Deadline</p>
                                <p class="font-bold text-gray-900 mt-1">13 Okt 2026 · 23.59</p>
                            </div>
                        </div>
                    </div>

                    <!-- Rekomendasi Pengerjaan AI -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-sm font-bold text-gray-900">Rekomendasi pengerjaan AI</h2>
                                <p class="text-[11px] text-gray-400">Pecah tugas besar menjadi langkah yang lebih ringan.</p>
                            </div>
                        </div>

                        <!-- Checkbox Steps -->
                        <div class="space-y-3">
                            <div class="p-3.5 bg-emerald-50/50 border border-emerald-100 rounded-xl flex items-start justify-between text-xs">
                                <div class="flex items-start gap-3">
                                    <input type="checkbox" checked class="mt-0.5 rounded text-emerald-600">
                                    <div>
                                        <p class="font-semibold text-gray-900">Identifikasi entitas dan dependensi fungsional</p>
                                        <p class="text-[10px] text-gray-400">Tentukan atribut, kunci utama, dan relasi dari studi kasus.</p>
                                    </div>
                                </div>
                                <span class="text-[10px] text-gray-400">40 menit</span>
                            </div>

                            <div class="p-3.5 bg-emerald-50/50 border border-emerald-100 rounded-xl flex items-start justify-between text-xs">
                                <div class="flex items-start gap-3">
                                    <input type="checkbox" checked class="mt-0.5 rounded text-emerald-600">
                                    <div>
                                        <p class="font-semibold text-gray-900">Normalisasi tabel hingga 1NF dan 2NF</p>
                                        <p class="text-[10px] text-gray-400">Hilangkan atribut multivalue dan dependensi parsial.</p>
                                    </div>
                                </div>
                                <span class="text-[10px] text-gray-400">50 menit</span>
                            </div>

                            <div class="p-3.5 bg-gray-50 border border-gray-100 rounded-xl flex items-start justify-between text-xs">
                                <div class="flex items-start gap-3">
                                    <input type="checkbox" class="mt-0.5 rounded text-[#4e46e5]">
                                    <div>
                                        <p class="font-semibold text-gray-900">Lanjutkan ke 3NF dan validasi relasi</p>
                                        <p class="text-[10px] text-gray-400">Periksa dependensi transitif serta integritas antartabel.</p>
                                    </div>
                                </div>
                                <span class="text-[10px] text-gray-400">50 menit</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Status & Sesi Fokus -->
                <div class="space-y-6">
                    <!-- Progress Card -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm space-y-4">
                        <h2 class="text-sm font-bold text-gray-900">Progres pengerjaan</h2>
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-gray-500">2 dari 4 langkah selesai</span>
                                <span class="text-[#4e46e5]">50%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-[#4e46e5] h-2 rounded-full w-1/2"></div>
                            </div>
                        </div>
                        <div class="pt-2">
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">Status tugas</label>
                            <select class="w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl">
                                <option>Sedang Dikerjakan</option>
                                <option>Selesai</option>
                            </select>
                            <button class="w-full mt-3 py-2.5 bg-[#4e46e5] text-white text-xs font-semibold rounded-xl">
                                Perbarui Status
                            </button>
                        </div>
                    </div>

                    <!-- Sesi Fokus -->
                    <div class="bg-[#eef2ff] rounded-2xl p-6 border border-indigo-100 space-y-3">
                        <h2 class="text-sm font-bold text-gray-900">Sesi fokus berikutnya</h2>
                        <div class="bg-white/80 rounded-xl p-3 text-xs font-semibold text-[#4e46e5]">
                            ⏱️ 16.00–16.50 · 50 menit
                        </div>
                        <p class="text-[11px] text-gray-500">Fokus pada 3NF, lalu ambil jeda 10 menit sebelum menyusun draf laporan.</p>
                        <button onclick="alert('Memulai Sesi Fokus!')" class="w-full py-2.5 bg-[#4e46e5] text-white text-xs font-semibold rounded-xl">
                            ▶ Mulai Sesi Fokus
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>