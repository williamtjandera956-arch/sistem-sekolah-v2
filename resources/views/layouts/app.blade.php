<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Sekolah')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF9F5] text-[#16213A] antialiased">

    <div class="min-h-screen flex flex-col">

        <!-- Navbar -->
        <header class="border-b border-[#E5E3DB] bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">

                <a href="/" class="font-display text-xl font-semibold text-[#16213A]">
                    Sistem Sekolah
                </a>

                <nav class="flex items-center gap-6 text-sm font-medium text-[#16213A]">
                    <a href="{{ route('students.index') }}" class="hover:text-[#A16207]">Siswa</a>
                    <a href="{{ route('teachers.index') }}" class="hover:text-[#A16207]">Guru</a>
                    <a href="{{ route('classes.index') }}" class="hover:text-[#A16207]">Kelas</a>
                    <a href="{{ route('majors.index') }}" class="hover:text-[#A16207]">Jurusan</a>
                </nav>

            </div>
        </header>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="mx-auto mt-6 max-w-6xl px-6">
                <div class="border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mx-auto mt-6 max-w-6xl px-6">
                <div class="border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <!-- Main Content -->
        <main class="mx-auto w-full max-w-6xl flex-1 px-6 py-10">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="border-t border-[#E5E3DB] bg-white py-5">
            <p class="mx-auto max-w-6xl px-6 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} Sistem Sekolah. Tahun Ajaran 2025/2026.
            </p>
        </footer>

    </div>

</body>
</html>