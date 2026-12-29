<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskPulse AI - Admin Dashboard</title>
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

    <!-- SIDEBAR KIRI -->
    <aside id="mainSidebar" class="w-64 bg-white border-r border-gray-100 flex flex-col justify-between hidden md:flex shrink-0 sidebar-transition relative z-20">
        <div>
            <div class="p-5 flex items-center justify-between">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="w-8 h-8 bg-[#4e46e5] rounded-xl flex items-center justify-center text-white shadow-md shadow-indigo-200 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <span class="sidebar-text font-bold text-gray-900 text-sm tracking-tight whitespace-nowrap">TaskPulse AI</span>
                </div>
                <button id="toggleSidebarBtn" onclick="toggleSidebar()" title="Kecilkan/Buka Sidebar" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                    </svg>
                </button>
            </div>

            <!-- Navigasi Menu -->
            <div class="px-3 py-2">
                <p class="sidebar-text text-[10px] font-bold tracking-wider text-gray-400 uppercase px-3 mb-2 whitespace-nowrap">ADMIN</p>
                <nav class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" title="Dashboard Admin" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold bg-[#eef2ff] text-[#4e46e5]">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                        <span class="sidebar-text whitespace-nowrap">Dashboard Admin</span>
                    </a>

                    <a href="{{ route('admin.users') }}" title="Kelola User" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-gray-600 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a4 4 0 11-4-4"></path>
                        </svg>
                        <span class="sidebar-text whitespace-nowrap">Kelola User</span>
                    </a>

                    <a href="{{ route('dashboard') }}" title="Dashboard User" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-gray-600 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span class="sidebar-text whitespace-nowrap">Lihat sebagai User</span>
                    </a>

                    <a href="{{ route('tugas.kelola') }}" title="Kelola Tugas" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium text-gray-600 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span class="sidebar-text whitespace-nowrap">Kelola Tugas</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Profil Bawah Sidebar -->
        <div class="p-3">
            <div class="relative">
                <button id="profileMenuBtn" class="w-full flex items-center justify-between pt-2 border-t border-gray-100 hover:bg-gray-50 p-1 rounded-xl transition">
                    <div class="flex items-center gap-2.5 overflow-hidden">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-[#4e46e5] flex items-center justify-center font-bold text-xs shrink-0">{{ strtoupper(substr($currentUser->name, 0, 2)) }}</div>
                        <div class="sidebar-text text-left overflow-hidden">
                            <p class="text-xs font-semibold text-gray-900 truncate">{{ $currentUser->name }}</p>
                            <p class="text-[10px] text-gray-400 truncate">{{ $currentUser->roleLabel() }}</p>
                        </div>
                    </div>
                    <svg class="sidebar-text w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div id="profileDropdown" class="hidden absolute bottom-12 left-0 w-48 bg-white border border-gray-100 rounded-xl shadow-xl p-2 text-xs space-y-1 z-30">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-1.5 hover:bg-red-50 text-red-600 rounded-lg font-medium">Keluar (Logout)</button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <header class="bg-white border-b border-gray-100 h-16 px-8 flex items-center justify-between sticky top-0 z-10">
            <div class="text-xs text-gray-400 flex items-center gap-2">
                <span>Admin</span>
                <span>/</span>
                <span class="font-semibold text-gray-800">Dashboard Admin</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="bg-[#eef2ff] text-[#4e46e5] text-[10px] font-bold px-2.5 py-1 rounded-full">ADMIN</span>
                <div class="w-8 h-8 rounded-full bg-[#eef2ff] text-[#4e46e5] flex items-center justify-center font-bold text-xs">{{ strtoupper(substr($currentUser->name, 0, 2)) }}</div>
            </div>
        </header>

        <div class="p-8 space-y-6">
            <!-- Greeting -->
            <div>
                <h1 class="text-2xl font-bold text-gray-900 mb-1">Ringkasan aplikasi</h1>
                <p class="text-xs text-gray-500">Pantau jumlah pengguna TaskPulse AI dari sini.</p>
            </div>

            <!-- 3 Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs text-gray-500 font-medium">Total User</span>
                        <div class="w-7 h-7 bg-indigo-50 text-[#4e46e5] rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a4 4 0 11-4-4"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900">{{ $totalUsers }}</div>
                    <p class="text-[11px] text-gray-400">Semua akun terdaftar</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs text-gray-500 font-medium">Administrator</span>
                        <div class="w-7 h-7 bg-amber-50 text-amber-500 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900">{{ $totalAdmins }}</div>
                    <p class="text-[11px] text-gray-400">Akun dengan role admin</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs text-gray-500 font-medium">User Baru (7 hari)</span>
                        <div class="w-7 h-7 bg-emerald-50 text-emerald-500 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900">{{ $newUsersThisWeek }}</div>
                    <p class="text-[11px] text-emerald-600 font-medium">Pendaftaran terbaru</p>
                </div>
            </div>

            <!-- Tabel User Terbaru -->
            <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">User terbaru</h2>
                        <p class="text-[11px] text-gray-400">5 pendaftaran terakhir.</p>
                    </div>
                    <a href="{{ route('admin.users') }}" class="text-xs font-semibold text-[#4e46e5] hover:underline">Kelola semua →</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="text-left text-[10px] uppercase tracking-wider text-gray-400 border-b border-gray-100">
                                <th class="pb-2 font-semibold">Nama</th>
                                <th class="pb-2 font-semibold">Email</th>
                                <th class="pb-2 font-semibold">Role</th>
                                <th class="pb-2 font-semibold">Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($latestUsers as $user)
                                <tr>
                                    <td class="py-2.5 font-semibold text-gray-900">{{ $user->name }}</td>
                                    <td class="py-2.5 text-gray-500">{{ $user->email }}</td>
                                    <td class="py-2.5">
                                        <span class="{{ $user->isAdmin() ? 'bg-amber-50 text-amber-600' : 'bg-gray-100 text-gray-600' }} text-[10px] font-semibold px-2 py-0.5 rounded-full">{{ $user->roleLabel() }}</span>
                                    </td>
                                    <td class="py-2.5 text-gray-400">{{ $user->created_at?->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-gray-400">Belum ada user.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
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

        document.getElementById('profileMenuBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('profileDropdown').classList.toggle('hidden');
        });

        document.addEventListener('click', function() {
            document.getElementById('profileDropdown').classList.add('hidden');
        });
    </script>
</body>
</html>
