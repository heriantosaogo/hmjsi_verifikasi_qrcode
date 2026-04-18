<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - HMJ SI QR Code</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col items-center py-8 px-4 fixed h-full z-10 transition-all duration-300">
        <div class="mb-12 text-white text-2xl font-bold italic tracking-wider">
            HMJ SI
        </div>
        
        <nav class="w-full space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40' : 'hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all">
                <i class="fa-solid fa-chart-line"></i>
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="{{ route('surat.index') }}" class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('surat.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40' : 'hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all">
                <i class="fa-solid fa-envelope"></i>
                <span class="font-medium">Surat</span>
            </a>
            <a href="#" class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('sertifikat.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40' : 'hover:bg-slate-800 hover:text-white' }} rounded-xl transition-all">
                <i class="fa-solid fa-certificate"></i>
                <span class="font-medium">Sertifikat</span>
            </a>
            <a href="#" class="flex items-center space-x-3 px-4 py-3 hover:bg-slate-800 hover:text-white rounded-xl transition-all">
                <i class="fa-solid fa-box-archive"></i>
                <span class="font-medium">Arsip</span>
            </a>
        </nav>

        <div class="mt-auto w-full pt-8 border-t border-slate-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center space-x-3 px-4 py-3 w-full hover:bg-red-500/10 hover:text-red-500 rounded-xl transition-all">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-64 p-8">
        <header class="flex justify-between items-center mb-10">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">@yield('header_title', 'Dashboard')</h2>
                <p class="text-slate-500">@yield('header_subtitle', 'Selamat Datang, Admin')</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="bg-white p-2 rounded-full shadow-sm border border-slate-100 flex items-center space-x-3 pr-4">
                    <img src="https://ui-avatars.com/api/?name=Admin+HMJSI&background=0D8ABC&color=fff" class="w-10 h-10 rounded-full" alt="profile">
                    <div class="hidden md:block">
                        <p class="text-sm font-semibold text-slate-700 leading-tight">Admin HMJ SI</p>
                        <p class="text-xs text-slate-400">System Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-xl flex items-center space-x-3 shadow-sm shadow-emerald-100/50 transition-all duration-300">
                <i class="fa-solid fa-circle-check text-xl"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    @yield('scripts')
</body>
</html>
