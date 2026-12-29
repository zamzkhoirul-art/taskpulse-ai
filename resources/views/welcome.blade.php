<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskPulse AI - Mulai belajar lebih terarah</title>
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
                    Tugas tertata.<br>Belajar terarah.
                </h1>
                <p class="text-gray-600 text-sm leading-relaxed max-w-md">
                    Kelola tugas kuliah, susun prioritas dengan AI, dan temukan ritme belajar yang cocok untukmu.
                </p>
            </div>

            <!-- Card Rekomendasi / Pulse Assistant -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-indigo-50/60 mb-8 max-w-md">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 bg-indigo-50 rounded-lg flex items-center justify-center text-[#4e46e5]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-semibold text-gray-900">Satu tugas, satu langkah.</h3>
                            <p class="text-[10px] text-gray-400">Rekomendasi Pulse Assistant</p>
                        </div>
                    </div>
                </div>
                <p class="text-xs font-medium text-gray-700 mb-3.5 pb-3 border-b border-gray-100">
                    Dahulukan Basis Data, kurangi beban besok.
                </p>
                
                <!-- List Tugas -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between p-2 bg-gray-50/70 rounded-xl text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 bg-[#4e46e5] text-white rounded-md flex items-center justify-center font-bold text-[10px]">1</span>
                            <div>
                                <p class="font-medium text-gray-900 text-[11px]">Laporan Normalisasi Basis Data</p>
                                <p class="text-[10px] text-gray-400">Basis Data • 4 jam</p>
                            </div>
                        </div>
                        <span class="bg-red-50 text-red-500 text-[10px] font-semibold px-2 py-0.5 rounded-full">Mendesak</span>
                    </div>

                    <div class="flex items-center justify-between p-2 bg-gray-50/70 rounded-xl text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 bg-gray-200 text-gray-700 rounded-md flex items-center justify-center font-bold text-[10px]">2</span>
                            <div>
                                <p class="font-medium text-gray-900 text-[11px]">Implementasi Algoritma Sorting</p>
                                <p class="text-[10px] text-gray-400">Struktur Data • 3 jam</p>
                            </div>
                        </div>
                        <span class="bg-slate-100 text-slate-600 text-[10px] font-medium px-2 py-0.5 rounded-full">Berikutnya</span>
                    </div>
                </div>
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

    <!-- SISI KANAN (Form Pendaftaran dengan dukungan CSRF Laravel) -->
    <div class="w-full lg:w-[58%] flex items-center justify-center p-8 lg:p-16 bg-white overflow-y-auto">
        <div class="w-full max-w-[440px]">
            <!-- Judul Form -->
            <div class="mb-7">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Mulai belajar lebih terarah</h2>
                <p class="text-gray-500 text-xs leading-relaxed">
                    Buat akun untuk mengatur tugas kuliah dan rencana belajar dalam satu tempat.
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
            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf <!-- Keamanan wajib Laravel -->

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Nama lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5] text-gray-800 placeholder-gray-400 shadow-sm transition @error('name') border-red-300 @enderror" placeholder="Nama lengkapmu">
                    @error('name')
                        <p class="text-[10px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Alamat Email -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Alamat email</label>
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3.5 py-2.5 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5] text-gray-800 placeholder-gray-400 shadow-sm transition pr-10 @error('email') border-red-300 @enderror" placeholder="nama@mahasiswa.ac.id">
                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </span>
                    </div>
                    @error('email')
                        <p class="text-[10px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Program Studi & Semester -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Program studi</label>
                        <div class="relative">
                            <select name="program_studi" class="w-full px-3.5 py-2.5 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5] text-gray-800 appearance-none shadow-sm transition pr-8">
                                <option>Teknik Informatika</option>
                                <option>Sistem Informasi</option>
                                <option>Ilmu Komputer</option>
                            </select>
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">Semester</label>
                        <div class="relative">
                            <select name="semester" class="w-full px-3.5 py-2.5 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5] text-gray-800 appearance-none shadow-sm transition pr-8">
                                <option selected>5</option>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4</option>
                                <option>6</option>
                                <option>7</option>
                                <option>8</option>
                            </select>
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Kata Sandi -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Kata sandi</label>
                    <div class="relative">
                        <input type="password" name="password" required class="w-full px-3.5 py-2.5 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5] text-gray-800 shadow-sm transition pr-10 @error('password') border-red-300 @enderror">
                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                            </svg>
                        </span>
                    </div>
                    @error('password')
                        <p class="text-[10px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-[10px] text-gray-400 mt-1">Minimal 8 karakter, dengan huruf dan angka.</p>
                </div>

                <!-- Konfirmasi Kata Sandi -->
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Konfirmasi kata sandi</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" required class="w-full px-3.5 py-2.5 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#4e46e5] text-gray-800 shadow-sm transition pr-10">
                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                            </svg>
                        </span>
                    </div>
                </div>

                <!-- Checkbox Persetujuan -->
                <div class="flex items-start gap-2.5 pt-1">
                    <input type="checkbox" id="terms" name="terms" checked class="w-4 h-4 mt-0.5 rounded border-gray-300 text-[#4e46e5] focus:ring-[#4e46e5]">
                    <label for="terms" class="text-[11px] text-gray-600 leading-normal">
                        Saya menyetujui Ketentuan Penggunaan dan Kebijakan Privasi TaskPulse AI.
                    </label>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="w-full py-3 bg-[#4e46e5] hover:bg-[#4338ca] text-white font-medium text-xs rounded-xl shadow-md shadow-indigo-100 transition duration-200">
                    Buat Akun
                </button>
            </form>

            <!-- Footer Login Link -->
            <div class="text-center mt-6 text-xs text-gray-500">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-[#4e46e5] font-semibold hover:underline">Masuk di sini</a>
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