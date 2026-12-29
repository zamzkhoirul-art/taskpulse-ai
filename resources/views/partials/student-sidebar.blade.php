{{--
    Sidebar "Ruang Belajar" bersama untuk seluruh halaman mahasiswa.
    Variabel opsional: $active — dashboard | tugas | prioritas | analisis | kalender | chatbot | pengaturan.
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
            <p class="text-[10px] font-bold tracking-wider text-gray-400 uppercase px-3 mb-2">RUANG BELAJAR</p>
            <nav class="space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'dashboard' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <svg class="w-4 h-4 {{ $active === 'dashboard' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('tugas.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs {{ $active === 'tugas' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ $active === 'tugas' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        <span>Daftar Tugas</span>
                    </div>
                    <span id="sidebarCount" class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $active === 'tugas' ? 'bg-indigo-100 text-[#4e46e5]' : 'bg-gray-100 text-gray-600' }}">0</span>
                </a>

                <a href="{{ route('prioritas.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'prioritas' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <svg class="w-4 h-4 {{ $active === 'prioritas' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    <span>Prioritas AI</span>
                </a>

                <a href="{{ route('analisis.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'analisis' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <svg class="w-4 h-4 {{ $active === 'analisis' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span>Analisis Tugas</span>
                </a>

                <a href="{{ route('kalender.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'kalender' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <svg class="w-4 h-4 {{ $active === 'kalender' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Kalender</span>
                </a>

                <a href="{{ route('chatbot.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'chatbot' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <svg class="w-4 h-4 {{ $active === 'chatbot' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    <span>Chatbot AI</span>
                </a>

                <a href="{{ route('pengaturan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs {{ $active === 'pengaturan' ? 'font-semibold bg-[#eef2ff] text-[#4e46e5]' : 'font-medium text-gray-600 hover:bg-gray-50 transition' }}">
                    <svg class="w-4 h-4 {{ $active === 'pengaturan' ? '' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                    <span>Pengaturan</span>
                </a>
            </nav>
        </div>
    </div>

    <div class="p-4 space-y-4">
        <div class="bg-[#f8fafc] border border-indigo-50 rounded-2xl p-3.5">
            <div class="flex items-center gap-2 mb-1 text-[#4e46e5]">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span class="text-xs font-semibold text-gray-900">Belajar lebih terarah</span>
            </div>
            <p class="text-[10px] text-gray-500 leading-relaxed mb-2">Buka mata kuliah, kerjakan tugas, dan kumpulkan sebelum deadline.</p>
        </div>

        <div class="flex items-center gap-2.5 pt-2 border-t border-gray-100">
            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-[#4e46e5] flex items-center justify-center font-bold text-xs">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div>
                <p class="text-xs font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-gray-400">Teknik Informatika</p>
            </div>
        </div>
    </div>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var el = document.getElementById('sidebarCount');
        if (el && window.TaskStore) {
            el.textContent = window.TaskStore.all().filter(function (t) { return t.status !== 'Selesai'; }).length;
        }
    });
</script>
