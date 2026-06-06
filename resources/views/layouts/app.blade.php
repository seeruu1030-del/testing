<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard | Hexa Nusa Corporation</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f7fe; }
        .sidebar { transition: all 0.3s ease; }
        .nav-link-active { background: #0056b3; color: white !important; box-shadow: 0 10px 20px rgba(0, 86, 179, 0.2); }
        .nav-link:hover:not(.nav-link-active) { background: #f0f4ff; color: #0056b3 !important; }
    </style>
</head>
<body class="bg-[#f4f7fe]">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-72 bg-white shadow-xl sidebar fixed h-full z-50">
            <div class="p-8">
                <a href="/" class="text-2xl font-extrabold tracking-tighter text-slate-900">
                    Hexa<span class="text-blue-600">Nusa</span>
                </a>
            </div>
            
            <nav class="mt-4 px-4 space-y-2">
                <div class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 px-4">Menu Utama</div>
                
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3.5 text-slate-600 font-semibold rounded-xl transition-all nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-th-large mr-3 w-5"></i> Dashboard
                </a>
                
                <div class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-8 mb-4 px-4">Konten Website</div>
                
                <a href="{{ route('admin.sliders.index') }}" class="flex items-center px-4 py-3.5 text-slate-600 font-semibold rounded-xl transition-all nav-link {{ request()->is('admin/sliders*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-images mr-3 w-5"></i> Manajemen Slider
                </a>
                
                <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-3.5 text-slate-600 font-semibold rounded-xl transition-all nav-link {{ request()->is('admin/settings*') ? 'nav-link-active' : '' }}">
                    <i class="fas fa-cog mr-3 w-5"></i> Pengaturan Umum
                </a>

                <a href="#" class="flex items-center px-4 py-3.5 text-slate-400 font-semibold rounded-xl cursor-not-allowed">
                    <i class="fas fa-list-check mr-3 w-5"></i> Layanan (Soon)
                </a>

                <a href="#" class="flex items-center px-4 py-3.5 text-slate-400 font-semibold rounded-xl cursor-not-allowed">
                    <i class="fas fa-briefcase mr-3 w-5"></i> Karir (Soon)
                </a>
                
                <div class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-8 mb-4 px-4">Akun</div>
                
                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3.5 text-slate-600 font-semibold rounded-xl transition-all nav-link">
                    <i class="fas fa-user-circle mr-3 w-5"></i> Profil Saya
                </a>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-3.5 text-red-500 font-semibold rounded-xl hover:bg-red-50 transition-all text-left">
                        <i class="fas fa-sign-out-alt mr-3 w-5"></i> Keluar
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 ml-72">
            <!-- Top Header -->
            <header class="h-20 bg-white/80 backdrop-blur-md flex items-center justify-between px-10 sticky top-0 z-40 border-b border-slate-100">
                <h2 class="text-xl font-bold text-slate-800">
                    @isset($header) {{ $header }} @else Dashboard @endisset
                </h2>
                
                <div class="flex items-center space-x-4">
                    <div class="text-right mr-2">
                        <p class="text-sm font-bold text-slate-800 leading-none">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500 mt-1 uppercase tracking-tighter">Administrator</p>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0056b3&color=fff" class="w-10 h-10 rounded-xl shadow-md border-2 border-white">
                </div>
            </header>

            <!-- Main Page Content -->
            <main class="p-10">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
