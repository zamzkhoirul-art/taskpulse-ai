<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskPulse AI - Masuk</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/settings.js') }}"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-white min-h-screen flex">

    <!-- SISI KIRI (Background Biru Muda) -->
    <div class="hidden lg:flex lg:w-[42%] bg-[#f4f7fd] flex-col justify-between p-12 relative overflow-hidden">
        <div>
            <!-- Logo & Brand -->
            <div class="flex items-center gap-3 mb-10">
                <div class="w-9 h-9 bg-[#4e46e5] rounded-xl flex items-center justify-center text-white shadow-md shadow-indigo-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <span class="font-semibold text-gray-900 text-lg tracking-tight">TaskPulse AI</span>
            </div>

            <!-- Header Teks -->
            <div class="mb-8">
                <span class="text-[11px] font-bold tracking-wider text-[#4e46e5] uppercase block mb-3">RUANG BELAJAR MAHASISWA</span>
                <h1 class="text-4xl font-extrabold text-gray-900 leading-[1.15] mb-4">
                    Selamat datang<br>kembali.
                </h1>
                <p class="text-gray-600 text-sm leading-relaxed max-w-md">
                    Masuk untuk melanjutkan mengatur tugas kuliah, prioritas AI, dan ritme belajarmu.
                </p>
            </div>

            <!-- Fitur Tambahan (Bullet Points) -->
            <div class="space-y-2.5 text-xs text-gray-600">
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-[#4e46e5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                    <span>Semua tugas dalam satu tempat</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-[#4e46e5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>Deadline jelas, jadwal lebih seimbang</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-[#4e46e5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span>Prioritas yang sesuai dengan bebanmu</span>
                </div>
            </div>
        </div>

        <!-- Footer Kiri -->
        <div class="text-[11px] text-gray-400 pt-6">
            © 2026 TaskPulse AI. Belajar lebih terarah.
        </div>
    </div>

    <!-- SISI KANAN (Form Login) -->
    <div class="w-full lg:w-[58%] flex items-center justify-center p-8 lg:p-16 bg-white overflow-y-auto">
        <div class="w-full max-w-[440px]">
            <!-- Judul Form -->
            <div class="mb-7">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Masuk ke akunmu</h2>
                <p class="text-gray-500 text-xs leading-relaxed">
                    Gunakan email dan kata sandi untuk mengakses dashboard TaskPulse AI.
                </p>
            </div>

            <!-- Alert Error Validasi -->
            @if ($errors->any())
                <div class="mb-5 bg-red-50 border border-red-100 text-red-600 text-xs rounded-xl px-4 py-3 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Form Inputs -->
            <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Alamat Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-gray-700 mb-1.5">Alamat email</label>
                    <div class="relative">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full px-3.5 py-2.5 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5] text-gray-800 placeholder-gray-400 shadow-sm transition pr-10"
                               placeholder="nama@mahasiswa.ac.id">
                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Kata Sandi -->
                <div>
                    <label for="password" class="block text-xs font-semibold text-gray-700 mb-1.5">Kata sandi</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required
                               class="w-full px-3.5 py-2.5 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5] text-gray-800 shadow-sm transition pr-10"
                               placeholder="••••••••">
                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Ingat Saya -->
                <div class="flex items-center gap-2.5 pt-1">
                    <input type="checkbox" id="remember" name="remember" value="1" class="w-4 h-4 rounded border-gray-300 text-[#4e46e5] focus:ring-[#4e46e5]">
                    <label for="remember" class="text-[11px] text-gray-600 leading-normal">
                        Ingat saya di perangkat ini
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="w-full py-3 bg-[#4e46e5] hover:bg-[#4338ca] text-white font-medium text-xs rounded-xl shadow-md shadow-indigo-100 transition duration-200">
                    Masuk
                </button>
            </form>

            <!-- Footer Register Link -->
            <div class="text-center mt-6 text-xs text-gray-500">
                Belum punya akun?
                <a href="{{ route('register.show') }}" class="text-[#4e46e5] font-semibold hover:underline">Daftar di sini</a>
            </div>

            <!-- Catatan Data Pribadi -->
            <div class="flex items-center justify-center gap-1.5 mt-6 text-[10px] text-gray-400">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                <span>Data pribadimu hanya untuk pengalaman belajarmu.</span>
            </div>
        </div>
    </div>

</body>
</html>
