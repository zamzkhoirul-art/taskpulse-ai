<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskPulse AI - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/settings.js') }}"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-transition { transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>
<body class="bg-[#f8fafc] min-h-screen flex text-gray-800">

    <!-- SIDEBAR KIRI (Bisa Expand / Collapse) -->
    <aside id="mainSidebar" class="w-64 bg-white border-r border-gray-100 flex flex-col justify-between hidden md:flex shrink-0 sidebar-transition relative z-20">
        <div>
            <!-- Header Sidebar & Tombol Collapse Toggle -->
            <div class="p-5 flex items-center justify-between">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="w-8 h-8 bg-[#4e46e5] rounded-xl flex items-center justify-center text-white shadow-md shadow-indigo-200 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <span class="sidebar-text font-bold text-gray-900 text-sm tracking-tight whitespace-nowrap">TaskPulse AI</span>
                </div>
                <!-- Tombol Collapse Sidebar -->
                <button id="toggleSidebarBtn" onclick="toggleSidebar()" title="Kecilkan/Buka Sidebar" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                    </svg>
                </button>
            </div>

            <!-- Navigasi Menu -->
            <div class="px-3 py-2">
                <p class="sidebar-text text-[10px] font-bold tracking-wider text-gray-400 uppercase px-3 mb-2 whitespace-nowrap">RUANG BELAJAR</p>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}" title="Dashboard" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold bg-[#eef2ff] text-[#4e46e5]">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                            <span class="sidebar-text whitespace-nowrap">Dashboard</span>
                        </div>
                    </a>

                    <a href="{{ route('tugas.index') }}" title="Daftar Tugas" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-medium text-gray-600 hover:bg-gray-50 transition">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                            <span class="sidebar-text whitespace-nowrap">Daftar Tugas</span>
                        </div>
                        <span class="sidebar-text bg-gray-100 text-gray-600 text-[10px] font-semibold px-2 py-0.5 rounded-full">6</span>
                    </a>

                    <a href="{{ route('prioritas.index') }}" title="Prioritas AI" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-gray-600 hover:bg-gray-50 transition">
                             <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                            <span class="sidebar-text whitespace-nowrap">Prioritas AI</span>
                    </a>

                    <a href="{{ route('analisis.index') }}" title="Analisis Tugas" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-gray-600 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        <span class="sidebar-text whitespace-nowrap">Analisis Tugas</span>
                    </a>

                    <a href="{{ route('kalender.index') }}" title="Kalender" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-gray-600 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="sidebar-text whitespace-nowrap">Kalender</span>
                    </a>

                    @can('manage-tasks')
                        <a href="{{ route('tugas.kelola') }}" title="Kelola Tugas" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-gray-600 hover:bg-gray-50 transition">
                            <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span class="sidebar-text whitespace-nowrap">Kelola Tugas</span>
                        </a>
                    @endcan

                    <a href="#" onclick="alert('Chatbot AI siap membantu!')" title="Chatbot AI" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-gray-600 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                        <span class="sidebar-text whitespace-nowrap">Chatbot AI</span>
                    </a>

                    <a href="{{ route('pengaturan.index') }}" title="Pengaturan" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-gray-600 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        </svg>
                        <span class="sidebar-text whitespace-nowrap">Pengaturan</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Banner & Profil Bawah Sidebar -->
        <div class="p-3 space-y-3">
            <div class="sidebar-text bg-[#f8fafc] border border-indigo-50 rounded-2xl p-3.5">
                <div class="flex items-center gap-2 mb-1 text-[#4e46e5]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <span class="text-xs font-semibold text-gray-900">Belajar lebih terarah</span>
                </div>
                <p class="text-[10px] text-gray-500 leading-relaxed mb-2">Atur tugas, jaga fokus, dan capai targetmu selangkah demi selangkah.</p>
                <a href="#" onclick="alert('Panduan Penggunaan')" class="text-[10px] font-bold text-[#4e46e5] hover:underline flex items-center gap-1">Panduan penggunaan →</a>
            </div>

            <div class="relative">
                <button id="profileMenuBtn" class="w-full flex items-center justify-between pt-2 border-t border-gray-100 hover:bg-gray-50 p-1 rounded-xl transition">
                    <div class="flex items-center gap-2.5 overflow-hidden">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-[#4e46e5] flex items-center justify-center font-bold text-xs shrink-0">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                        <div class="sidebar-text text-left overflow-hidden">
                            <p class="text-xs font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] text-gray-400 truncate">{{ auth()->user()->roleLabel() }}</p>
                        </div>
                    </div>
                    <svg class="sidebar-text w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div id="profileDropdown" class="hidden absolute bottom-12 left-0 w-48 bg-white border border-gray-100 rounded-xl shadow-xl p-2 text-xs space-y-1 z-30">
                    <a href="#" class="block px-3 py-1.5 hover:bg-gray-50 rounded-lg text-gray-700">Profil Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-1.5 hover:bg-red-50 text-red-600 rounded-lg font-medium">Keluar (Logout)</button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- KONTEN UTAMA DASHBOARD -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <!-- Top Navbar -->
        <header class="bg-white border-b border-gray-100 h-16 px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="text-xs text-gray-400 flex items-center gap-2">
                <span>Ruang belajar</span>
                <span>/</span>
                <span class="font-semibold text-gray-800">Dashboard</span>
            </div>
            <div class="flex items-center gap-4 relative">
                <div class="flex items-center gap-2 text-xs text-gray-600 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span id="headerDate">—</span>
                </div>

                <!-- Tombol Notifikasi -->
                <button id="notifBtn" class="w-8 h-8 rounded-full bg-gray-50 hover:bg-gray-100 flex items-center justify-center text-gray-500 relative transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <span id="notifCount" class="hidden absolute -top-0.5 -right-0.5 min-w-[16px] h-4 px-1 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center">0</span>
                </button>

                <div id="notifDropdown" class="hidden absolute right-10 top-10 w-80 bg-white border border-gray-100 rounded-2xl shadow-xl text-xs z-30 overflow-hidden">
                    <div class="flex items-center justify-between font-bold border-b border-gray-100 px-4 py-3">
                        <span class="flex items-center gap-2 text-gray-800">
                            Pemberitahuan
                            <span id="notifCountInline" class="text-[10px] font-semibold text-[#4e46e5] bg-[#eef2ff] px-2 py-0.5 rounded-full">0</span>
                        </span>
                        <button onclick="markAllNotificationsRead()" class="text-[10px] text-[#4e46e5] hover:underline font-medium">Tandai dibaca</button>
                    </div>
                    <div id="notifList" class="max-h-80 overflow-y-auto divide-y divide-gray-50"></div>
                </div>

                <div class="w-8 h-8 rounded-full bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center font-bold text-xs">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            </div>
        </header>

        <!-- Area Konten Body -->
        <div class="p-8 space-y-6">
            <!-- Greeting & Tombol Analisis -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">Selamat pagi, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
                    <p class="text-xs text-gray-500">Mulai minggu ini dengan fokus. Yuk, selesaikan satu tugas penting hari ini.</p>
                </div>
                <button id="btnAnalisis" onclick="openAnalysisPanel()" class="inline-flex items-center gap-2 bg-[#4e46e5] hover:bg-[#4338ca] text-white text-xs font-medium px-4 py-2.5 rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <span id="txtAnalisis">Analisis Tugas Saya</span>
                </button>
            </div>

            <!-- 4 Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('tugas.index') }}" class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:border-indigo-200 transition">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs text-gray-500 font-medium">Total Tugas Aktif</span>
                        <div class="w-7 h-7 bg-indigo-50 text-[#4e46e5] rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        </div>
                    </div>
                    <div id="statActive" class="text-3xl font-bold text-gray-900 mb-1">—</div>
                    <p id="statActiveSub" class="text-[11px] text-gray-400">—</p>
                </a>

                <a href="{{ route('kalender.index') }}" class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:border-amber-200 transition" title="Buka kalender akademik">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs text-gray-500 font-medium">Deadline Mendekat</span>
                        <div class="w-7 h-7 bg-amber-50 text-amber-500 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div id="statSoon" class="text-3xl font-bold text-gray-900 mb-1">-</div>
                    <p class="text-[11px] text-gray-400">Dalam 3 hari ke depan &bull; Buka kalender</p>
                </a>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs text-gray-500 font-medium">Tugas Selesai</span>
                        <div class="w-7 h-7 bg-emerald-50 text-emerald-500 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </div>
                    <div id="statDone" class="text-3xl font-bold text-gray-900 mb-1">—</div>
                    <p class="text-[11px] text-emerald-600 font-medium">Tugas terselesaikan</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs text-gray-500 font-medium">Produktivitas</span>
                        <div class="w-7 h-7 bg-purple-50 text-purple-500 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                    </div>
                    <div id="statProd" class="text-3xl font-bold text-gray-900 mb-1">—</div>
                    <p id="statProdSub" class="text-[11px] text-gray-400">—</p>
                </div>
            </div>

            <!-- Grid Tengah -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Prioritas Hari Ini -->
                <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-sm font-bold text-gray-900">Prioritas hari ini</h2>
                            <p class="text-[11px] text-gray-400">Urutan yang disarankan untuk mulai belajar.</p>
                        </div>
                        <a href="{{ route('tugas.index') }}" class="text-xs font-semibold text-[#4e46e5] hover:underline">Lihat semua →</a>
                    </div>

                    <div class="space-y-3" id="priorityList"></div>
                </div>

                <!-- Rekomendasi AI Card -->
                <div class="bg-[#4e46e5] text-white rounded-2xl p-6 shadow-md flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                                <span class="text-xs font-medium text-indigo-100">Rekomendasi AI</span>
                            </div>
                            <span class="bg-indigo-600/60 text-white text-[10px] font-semibold px-2 py-0.5 rounded-md border border-indigo-400/30">SARAN BELAJAR</span>
                        </div>
                        <h3 id="aiTitle" class="text-lg font-bold leading-snug mb-2">—</h3>
                        <p id="aiText" class="text-xs text-indigo-100/90 leading-relaxed mb-4">—</p>
                        <div class="bg-white/10 rounded-xl p-3 flex items-center gap-3 backdrop-blur-sm mb-4">
                            <svg class="w-4 h-4 text-indigo-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="text-xs font-medium text-white">50 menit fokus · 10 menit istirahat</span>
                        </div>
                    </div>
                    <a href="{{ route('tugas.detail') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-white hover:underline">
                        <span>Lihat prioritas lengkap</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Grid Bawah (Produktivitas & Deadline) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <h2 class="text-sm font-bold text-gray-900">Produktivitas mingguan</h2>
                            <p class="text-[11px] text-gray-400">Waktu fokus belajar • <span id="weekRange">—</span></p>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-3 mb-6">
                        <span class="text-2xl font-extrabold text-gray-900">12,5 jam</span>
                        <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">↑ 12% dari minggu sebelumnya</span>
                    </div>

                    <!-- Grafik Bar Batang -->
                    <div class="h-44 flex items-end justify-between gap-2 pt-6 px-4 border-b border-gray-100 pb-2 relative">
                        <div class="flex-1 flex flex-col items-center gap-1.5 z-10"><span class="text-[10px] font-semibold text-gray-600">1,5</span><div class="w-full max-w-[36px] bg-[#6366f1] rounded-t-lg h-16"></div><span class="text-[10px] text-gray-400">Sen</span></div>
                        <div class="flex-1 flex flex-col items-center gap-1.5 z-10"><span class="text-[10px] font-semibold text-gray-600">2,5</span><div class="w-full max-w-[36px] bg-[#6366f1] rounded-t-lg h-28"></div><span class="text-[10px] text-gray-400">Sel</span></div>
                        <div class="flex-1 flex flex-col items-center gap-1.5 z-10"><span class="text-[10px] font-semibold text-gray-600">1</span><div class="w-full max-w-[36px] bg-[#6366f1] rounded-t-lg h-11"></div><span class="text-[10px] text-gray-400">Rab</span></div>
                        <div class="flex-1 flex flex-col items-center gap-1.5 z-10"><span class="text-[10px] font-semibold text-gray-600">3</span><div class="w-full max-w-[36px] bg-[#4e46e5] rounded-t-lg h-36"></div><span class="text-[10px] text-gray-400">Kam</span></div>
                        <div class="flex-1 flex flex-col items-center gap-1.5 z-10"><span class="text-[10px] font-semibold text-gray-600">2</span><div class="w-full max-w-[36px] bg-[#6366f1] rounded-t-lg h-22"></div><span class="text-[10px] text-gray-400">Jum</span></div>
                        <div class="flex-1 flex flex-col items-center gap-1.5 z-10"><span class="text-[10px] font-semibold text-gray-600">1,5</span><div class="w-full max-w-[36px] bg-[#6366f1] rounded-t-lg h-16"></div><span class="text-[10px] text-gray-400">Sab</span></div>
                        <div class="flex-1 flex flex-col items-center gap-1.5 z-10"><span class="text-[10px] font-semibold text-gray-600">1</span><div class="w-full max-w-[36px] bg-[#6366f1] rounded-t-lg h-11"></div><span class="text-[10px] text-gray-400">Min</span></div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-sm font-bold text-gray-900">Deadline terdekat</h2>
                            <a href="{{ route('kalender.index') }}" class="text-xs font-semibold text-[#4e46e5] hover:underline">Kalender →</a>
                        </div>
                        <div class="space-y-4" id="deadlineList"></div>
                    </div>
                    <div class="flex items-center gap-2 pt-4 text-[11px] text-gray-400 border-t border-gray-50 mt-4">
                        <span>Jangan tunggu sampai menit terakhir.</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL: Panel Analisis Tugas -->
    <div id="analysisPanel" class="hidden fixed inset-0 z-50 bg-gray-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between p-6 pb-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Analisis Tugas Saya</h3>
                        <p class="text-[11px] text-gray-400">Ringkasan cepat prioritas belajarmu hari ini.</p>
                    </div>
                </div>
                <button onclick="closeAnalysisPanel()" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-6 space-y-4">
                <div id="panelLoading" class="space-y-3">
                    <div class="h-4 bg-gray-100 rounded-full animate-pulse w-3/4"></div>
                    <div class="h-4 bg-gray-100 rounded-full animate-pulse w-full"></div>
                    <div class="h-4 bg-gray-100 rounded-full animate-pulse w-2/3"></div>
                    <p class="text-[11px] text-gray-400 text-center pt-2">AI sedang menganalisis tugasmu...</p>
                </div>

                <div id="panelResult" class="hidden space-y-4">
                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                            <div id="pTasks" class="text-xl font-bold text-gray-900">—</div>
                            <p class="text-[10px] text-gray-400 mt-0.5">Tugas aktif</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                            <div id="pHours" class="text-xl font-bold text-gray-900">—</div>
                            <p class="text-[10px] text-gray-400 mt-0.5">Total jam</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                            <div id="pAvg" class="text-xl font-bold text-[#4e46e5]">—</div>
                            <p class="text-[10px] text-gray-400 mt-0.5">Rata-rata skor</p>
                        </div>
                    </div>

                    <div class="space-y-2" id="pTopList"></div>

                    <div class="bg-[#eef2ff] border border-indigo-100 rounded-xl p-3.5 flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-[#4e46e5] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                        <p id="pNote" class="text-xs text-gray-700 leading-relaxed">—</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('analisis.index') }}" class="flex-1 text-center bg-[#4e46e5] hover:bg-[#4338ca] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition">Lihat analisis lengkap</a>
                        <button onclick="closeAnalysisPanel()" class="px-4 py-2.5 border border-gray-200 hover:bg-gray-50 rounded-xl text-xs font-semibold text-gray-600 transition">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/task-store.js') }}"></script>
    <script>
        // Logika Toggle Collapse / Minimize Sidebar
        let isCollapsed = false;
        function toggleSidebar() {
            const sidebar = document.getElementById('mainSidebar');
            const texts = document.querySelectorAll('.sidebar-text');
            const btn = document.getElementById('toggleSidebarBtn');

            isCollapsed = !isCollapsed;

            if (isCollapsed) {
                sidebar.classList.remove('w-64');
                sidebar.classList.add('w-20');
                texts.forEach(el => el.classList.add('hidden'));
                btn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>`;
            } else {
                sidebar.classList.remove('w-20');
                sidebar.classList.add('w-64');
                texts.forEach(el => el.classList.remove('hidden'));
                btn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path></svg>`;
            }
        }

        // Toggle Profil Menu & Notifikasi
        document.getElementById('profileMenuBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('profileDropdown').classList.toggle('hidden');
        });

        document.getElementById('notifBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('notifDropdown').classList.toggle('hidden');
        });

        document.addEventListener('click', function() {
            document.getElementById('profileDropdown').classList.add('hidden');
            document.getElementById('notifDropdown').classList.add('hidden');
        });

        // Panel Analisis Tugas (ringkasan interaktif)
        const panelTasks = [
            { title: 'Laporan Normalisasi Basis Data', course: 'Basis Data', date: '2026-10-13', hours: 4, difficulty: 'Sulit' },
            { title: 'Implementasi Algoritma Sorting', course: 'Struktur Data', date: '2026-10-14', hours: 3, difficulty: 'Sulit' },
            { title: 'Evaluasi Heuristik Aplikasi', course: 'Interaksi Manusia & Komputer', date: '2026-10-14', hours: 2, difficulty: 'Sedang' },
            { title: 'Latihan Distribusi Probabilitas', course: 'Statistika', date: '2026-10-16', hours: 2, difficulty: 'Sedang' },
            { title: 'Proyek Website Perpustakaan', course: 'Pemrograman Web', date: '2026-10-20', hours: 6, difficulty: 'Sulit' },
            { title: 'Ringkasan Artikel Teknologi', course: 'Bahasa Inggris', date: '2026-10-22', hours: 1.5, difficulty: 'Mudah' }
        ];
        const DIFF_SCORE = { 'Sulit': 100, 'Sedang': 70, 'Mudah': 40 };

        function panelDaysLeft(dateStr) {
            const [y, m, d] = dateStr.split('-').map(Number);
            const target = new Date(y, m - 1, d);
            const now = new Date();
            now.setHours(0, 0, 0, 0);
            return Math.round((target - now) / 86400000);
        }

        function panelScore(task) {
            const days = panelDaysLeft(task.date);
            const deadline = Math.max(0, Math.min(100, 100 - days * 8));
            const difficulty = DIFF_SCORE[task.difficulty] ?? 60;
            const duration = Math.max(0, Math.min(100, (task.hours / 6) * 100));
            return Math.round(deadline * 0.6 + difficulty * 0.25 + duration * 0.15);
        }

        function openAnalysisPanel() {
            const panel = document.getElementById('analysisPanel');
            const loading = document.getElementById('panelLoading');
            const result = document.getElementById('panelResult');
            panel.classList.remove('hidden');
            loading.classList.remove('hidden');
            result.classList.add('hidden');

            setTimeout(() => {
                const ranked = panelTasks
                    .map(t => ({ ...t, score: panelScore(t), days: panelDaysLeft(t.date) }))
                    .sort((a, b) => b.score - a.score);

                const totalHours = ranked.reduce((sum, t) => sum + t.hours, 0);
                const avg = Math.round(ranked.reduce((sum, t) => sum + t.score, 0) / ranked.length);

                document.getElementById('pTasks').textContent = ranked.length;
                document.getElementById('pHours').textContent = totalHours;
                document.getElementById('pAvg').textContent = avg;

                document.getElementById('pTopList').innerHTML = ranked.slice(0, 3).map((t, i) => `
                    <a href="{{ route('tugas.detail') }}" class="flex items-center justify-between gap-3 p-3 rounded-xl border border-gray-100 hover:bg-indigo-50/50 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-6 h-6 ${i === 0 ? 'bg-[#4e46e5] text-white' : 'bg-gray-100 text-gray-600'} rounded-lg flex items-center justify-center font-bold text-xs shrink-0">${i + 1}</span>
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-gray-900 truncate">${t.title}</p>
                                <p class="text-[10px] text-gray-400">${t.course} • ${Math.max(0, t.days)} hari lagi • ${t.hours} jam</p>
                            </div>
                        </div>
                        <span class="text-sm font-black text-[#4e46e5] shrink-0">${t.score}</span>
                    </a>
                `).join('');

                const top = ranked[0];
                document.getElementById('pNote').innerHTML =
                    `<strong>${top.title}</strong> memimpin skor prioritas (${top.score}). Deadline ${Math.max(0, top.days)} hari lagi — mulai dari tugas ini hari ini.`;

                loading.classList.add('hidden');
                result.classList.remove('hidden');
            }, 900);
        }

        function closeAnalysisPanel() {
            document.getElementById('analysisPanel').classList.add('hidden');
        }

        document.getElementById('analysisPanel').addEventListener('click', function(e) {
            if (e.target.id === 'analysisPanel') {
                closeAnalysisPanel();
            }
        });

        // Pemberitahuan (tugas baru & deadline dekat) — dari TaskStore
        const WORK_URL = "{{ route('tugas.kerja') }}";
        const NOTIF_SEEN_KEY = window.TaskPulseStorageKey ? window.TaskPulseStorageKey('taskpulse.notif-seen.v1') : 'taskpulse.notif-seen.v1.guest';
        const NOTIF_ICON = {
            new: '<span class="w-7 h-7 rounded-lg bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center shrink-0"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg></span>',
            deadline: '<span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center shrink-0"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></span>',
            overdue: '<span class="w-7 h-7 rounded-lg bg-red-50 text-red-500 flex items-center justify-center shrink-0"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path></svg></span>'
        };

        let seenNotifIds = loadSeenNotifications();
        if (seenNotifIds === null) {
            seenNotifIds = TaskStore.all().map((t) => t.id);
            saveSeenNotifications(seenNotifIds);
        }

        function loadSeenNotifications() {
            try {
                const raw = localStorage.getItem(NOTIF_SEEN_KEY);
                return raw ? JSON.parse(raw) : null;
            } catch (e) {
                return null;
            }
        }

        function saveSeenNotifications(ids) {
            try { localStorage.setItem(NOTIF_SEEN_KEY, JSON.stringify(ids)); } catch (e) { /* abaikan */ }
        }

        function notifEnabled(type) {
            return !window.AppSettings || AppSettings.get('notifications.' + type) !== false;
        }

        function buildNotifications() {
            const notifs = [];
            TaskStore.all().forEach((t) => {
                const diff = new Date(t.deadline).getTime() - Date.now();
                const done = t.status === 'Selesai';

                if (notifEnabled('new') && seenNotifIds.indexOf(t.id) === -1) {
                    notifs.push({ type: 'new', task: t, title: 'Tugas baru: ' + t.title, sub: t.course + ' • deadline ' + TaskStore.formatDateTime(t.deadline) });
                }
                if (done) { return; }
                if (diff < 0) {
                    if (notifEnabled('overdue')) {
                        notifs.push({ type: 'overdue', task: t, title: 'Terlewat: ' + t.title, sub: 'Deadline ' + TaskStore.formatDateTime(t.deadline) + ' sudah lewat' });
                    }
                } else if (diff <= 3 * 86400000) {
                    if (notifEnabled('deadline')) {
                        const hours = Math.floor(diff / 3600000);
                        const days = Math.floor(diff / 86400000);
                        const when = days >= 1 ? days + ' hari lagi' : (hours >= 1 ? hours + ' jam lagi' : 'kurang dari 1 jam lagi');
                        notifs.push({ type: 'deadline', task: t, title: 'Deadline dekat: ' + t.title, sub: 'Tersisa ' + when + ' (' + TaskStore.formatDateTime(t.deadline) + ')' });
                    }
                }
            });
            return notifs;
        }

        function renderNotifications() {
            const notifs = buildNotifications();
            const count = notifs.length;
            const badge = document.getElementById('notifCount');
            const inline = document.getElementById('notifCountInline');
            const list = document.getElementById('notifList');

            badge.textContent = count;
            inline.textContent = count;
            badge.classList.toggle('hidden', count === 0);

            if (!count) {
                list.innerHTML = '<p class="text-gray-400 text-center py-6">Belum ada pemberitahuan baru.</p>';
                return;
            }

            list.innerHTML = notifs.map((n) => `
                <a href="${WORK_URL}?id=${encodeURIComponent(n.task.id)}" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 transition">
                    ${NOTIF_ICON[n.type]}
                    <div class="min-w-0">
                        <p class="font-semibold text-gray-800 leading-snug">${n.title}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">${n.sub}</p>
                    </div>
                </a>
            `).join('');
        }

        function markAllNotificationsRead() {
            seenNotifIds = TaskStore.all().map((t) => t.id);
            saveSeenNotifications(seenNotifIds);
            renderNotifications();
        }

        // Widget dashboard realtime (tanggal, prioritas, deadline, rekomendasi)
        function widgetStartOfDay(value) {
            const d = value instanceof Date ? new Date(value) : new Date(value);
            d.setHours(0, 0, 0, 0);
            return d;
        }

        function widgetDaysLeft(task) {
            const today = widgetStartOfDay(new Date());
            return Math.round((widgetStartOfDay(task.deadline) - today) / 86400000);
        }

        function widgetScore(task) {
            const days = widgetDaysLeft(task);
            const deadline = Math.max(0, Math.min(100, 100 - days * 8));
            const difficulty = DIFF_SCORE[task.difficulty] ?? 60;
            const duration = Math.max(0, Math.min(100, (task.hours / 6) * 100));
            return Math.round(deadline * 0.6 + difficulty * 0.25 + duration * 0.15);
        }

        function widgetUrgency(task) {
            const days = widgetDaysLeft(task);
            if (days < 0) { return { label: 'Terlewat', cls: 'bg-red-50 text-red-500', dateCls: 'bg-red-50 text-red-500' }; }
            if (days <= 1) { return { label: 'Mendesak', cls: 'bg-red-50 text-red-500', dateCls: 'bg-red-50 text-red-500' }; }
            if (days <= 3) { return { label: 'Prioritas tinggi', cls: 'bg-amber-50 text-amber-600', dateCls: 'bg-amber-50 text-amber-600' }; }
            return { label: 'Terjadwal', cls: 'bg-indigo-50 text-[#4e46e5]', dateCls: 'bg-indigo-50 text-[#4e46e5]' };
        }

        function widgetDateLabel(task) {
            const d = new Date(task.deadline);
            const pad = (n) => String(n).padStart(2, '0');
            return d.getDate() + ' ' + TaskStore.MONTHS_SHORT[d.getMonth()] + ' · ' + pad(d.getHours()) + '.' + pad(d.getMinutes());
        }

        function renderDashboardWidgets() {
            const all = TaskStore.all();
            const active = all.filter((t) => t.status !== 'Selesai');

            document.getElementById('headerDate').textContent = TaskStore.formatLongDate(new Date());

            const now = new Date();
            const offset = (now.getDay() + 6) % 7;
            const monday = new Date(now);
            monday.setDate(now.getDate() - offset);
            const sunday = new Date(monday);
            sunday.setDate(monday.getDate() + 6);
            document.getElementById('weekRange').textContent =
                monday.getDate() + ' ' + TaskStore.monthName(monday.getMonth()) + ' – ' +
                sunday.getDate() + ' ' + TaskStore.monthName(sunday.getMonth()) + ' ' + sunday.getFullYear();

            const done = all.filter((t) => t.status === 'Selesai').length;
            const belumMulai = all.filter((t) => t.status === 'Belum Dikerjakan').length;
            const dikerjakan = all.filter((t) => t.status === 'Sedang Dikerjakan').length;
            const soon = active.filter((t) => {
                const d = widgetDaysLeft(t);
                return d >= 0 && d <= 3;
            }).length;

            document.getElementById('statActive').textContent = active.length;
            document.getElementById('statActiveSub').textContent = belumMulai + ' belum mulai • ' + dikerjakan + ' dikerjakan';
            document.getElementById('statSoon').textContent = soon;
            document.getElementById('statDone').textContent = done;
            document.getElementById('statProd').textContent = (all.length ? Math.round((done / all.length) * 100) : 0) + '%';
            document.getElementById('statProdSub').textContent = done + ' dari ' + all.length + ' tugas selesai';

            const ranked = active.slice().sort((a, b) => widgetScore(b) - widgetScore(a)).slice(0, 3);
            const priorityList = document.getElementById('priorityList');
            priorityList.innerHTML = ranked.length ? ranked.map((t, i) => {
                const u = widgetUrgency(t);
                return `
                    <a href="${WORK_URL}?id=${encodeURIComponent(t.id)}" class="flex items-center justify-between p-3.5 bg-gray-50/70 hover:bg-indigo-50/50 rounded-xl transition border border-gray-100/60">
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 ${i === 0 ? 'bg-[#4e46e5] text-white' : 'bg-gray-200 text-gray-700'} rounded-lg flex items-center justify-center font-bold text-xs">${i + 1}</div>
                            <div>
                                <p class="text-xs font-semibold text-gray-900">${t.title}</p>
                                <p class="text-[11px] text-gray-400">${t.course} • ${t.hours} jam</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="${u.cls} text-[10px] font-semibold px-2.5 py-1 rounded-full">${u.label}</span>
                            <p class="text-[10px] text-gray-400 mt-1">${widgetDateLabel(t)}</p>
                        </div>
                    </a>`;
            }).join('') : '<p class="text-xs text-gray-400 text-center py-6">Tidak ada tugas aktif. Semua sudah beres.</p>';

            const byDeadline = active.slice().sort((a, b) => new Date(a.deadline) - new Date(b.deadline)).slice(0, 3);
            const deadlineList = document.getElementById('deadlineList');
            deadlineList.innerHTML = byDeadline.length ? byDeadline.map((t) => {
                const d = new Date(t.deadline);
                const u = widgetUrgency(t);
                const pad = (n) => String(n).padStart(2, '0');
                return `
                    <a href="${WORK_URL}?id=${encodeURIComponent(t.id)}" class="flex items-start gap-3 pb-3 border-b border-gray-50 hover:bg-gray-50 rounded-lg p-1">
                        <div class="${u.dateCls} rounded-xl p-2 text-center w-10 shrink-0">
                            <span class="block text-xs font-bold">${d.getDate()}</span>
                            <span class="block text-[8px] uppercase">${TaskStore.MONTHS_SHORT[d.getMonth()]}</span>
                        </div>
                        <div class="text-xs">
                            <p class="font-semibold text-gray-900 mb-0.5">${t.title}</p>
                            <p class="text-gray-400 text-[11px]">Pukul ${pad(d.getHours())}.${pad(d.getMinutes())} • ${t.hours} jam</p>
                        </div>
                    </a>`;
            }).join('') : '<p class="text-xs text-gray-400 text-center py-6">Belum ada deadline mendatang.</p>';

            const top = ranked[0];
            const aiTitle = document.getElementById('aiTitle');
            const aiText = document.getElementById('aiText');
            if (top) {
                const days = widgetDaysLeft(top);
                aiTitle.textContent = 'Dahulukan ' + top.course + ', kurangi beban mendatang.';
                aiText.textContent = days <= 0
                    ? 'Deadline ' + top.title + ' jatuh hari ini atau sudah lewat. Segera tuntaskan bagian intinya.'
                    : 'Deadline ' + top.title + ' tinggal ' + days + ' hari. Alokasikan sekitar ' + Math.round(top.hours * 60) + ' menit fokus untuk menuntaskannya.';
            } else {
                aiTitle.textContent = 'Semua tugas sudah beres.';
                aiText.textContent = 'Tidak ada tugas aktif saat ini. Waktu yang tepat untuk mengejar materi berikutnya.';
            }
        }

        renderNotifications();
        renderDashboardWidgets();
        setInterval(function () {
            renderNotifications();
            renderDashboardWidgets();
        }, 30000);
        window.addEventListener('storage', function () {
            renderNotifications();
            renderDashboardWidgets();
        });
        window.addEventListener('focus', function () {
            renderNotifications();
            renderDashboardWidgets();
        });
    </script>
</body>
</html>