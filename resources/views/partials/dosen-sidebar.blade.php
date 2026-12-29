{{--
    Sidebar "Dosen" bersama untuk dashboard dan halaman pendukung dosen.
    Variabel opsional: $active — dashboard | kelola-tugas | mahasiswa | kalender | chatbot | pengaturan | users.
--}}
@php($active = $active ?? '')
<aside class="w-64 bg-white border-r border-gray-100 flex flex-col justify-between hidden md:flex shrink-0">
    <div>
        <div class="p-6 flex items-center gap-3">
            <div class="w-8 h-8 bg-[#4e46e5] rounded-xl flex items-center justify-center text-white shadow-md shadow-indigo-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <span class="font-bold text-gray-900 text-sm tracking-tight">TaskPulse AI</span>
        </div>

        <div class="px-4 py-2">
            <p class="text-[10px] font-bold tracking-wider text-gray-400 uppercase px-3 mb-2">DOSEN</p>
            <nav class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'dashboard' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <svg class="w-4 h-4 {{ $active === 'dashboard' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span>Dashboard Dosen</span>
                </a>

                <a href="{{ route('tugas.kelola') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'kelola-tugas' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <svg class="w-4 h-4 {{ $active === 'kelola-tugas' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    <span>Kelola Tugas</span>
                </a>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'mahasiswa' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <svg class="w-4 h-4 {{ $active === 'mahasiswa' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0v7m0 0l-3-2m3 2l3-2"></path></svg>
                    <span>Mahasiswa</span>
                </a>
            </nav>

            <p class="text-[10px] font-bold tracking-wider text-gray-400 uppercase px-3 mb-2 mt-5">PENDUKUNG</p>
            <nav class="space-y-1">
                <a href="{{ route('kalender.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'kalender' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <svg class="w-4 h-4 {{ $active === 'kalender' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Kalender</span>
                </a>

                <a href="{{ route('chatbot.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'chatbot' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <svg class="w-4 h-4 {{ $active === 'chatbot' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    <span>Chatbot AI</span>
                </a>

                <a href="{{ route('pengaturan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'pengaturan' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <svg class="w-4 h-4 {{ $active === 'pengaturan' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span>Pengaturan</span>
                </a>

                @can('admin')
                    <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'users' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                        <svg class="w-4 h-4 {{ $active === 'users' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a4 4 0 11-4-4"></path></svg>
                        <span>Kelola User</span>
                    </a>
                @endcan
            </nav>
        </div>
    </div>

    <div class="p-4 space-y-4">
        <div class="bg-[#f8fafc] border border-indigo-50 rounded-2xl p-3.5">
            <div class="flex items-center gap-2 mb-1 text-[#4e46e5]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span class="text-xs font-semibold text-gray-900">Kelola kelas lebih rapi</span>
            </div>
            <p class="text-[10px] text-gray-500 leading-relaxed">Pantau tugas, kehadiran, dan pengumpulan mahasiswa dalam satu tempat.</p>
        </div>

        <div class="relative">
            <button id="profileMenuBtn" class="w-full flex items-center justify-between pt-2 border-t border-gray-100 hover:bg-gray-50 p-1 rounded-xl transition">
                <div class="flex items-center gap-2.5 overflow-hidden">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-[#4e46e5] flex items-center justify-center font-bold text-xs shrink-0">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                    <div class="text-left overflow-hidden">
                        <p class="text-xs font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-gray-400 truncate">{{ auth()->user()->roleLabel() }}</p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var profileButton = document.getElementById('profileMenuBtn');
        var profileDropdown = document.getElementById('profileDropdown');

        if (!profileButton || !profileDropdown) {
            return;
        }

        profileButton.addEventListener('click', function (event) {
            event.stopPropagation();
            profileDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function () {
            profileDropdown.classList.add('hidden');
        });
    });
</script>
