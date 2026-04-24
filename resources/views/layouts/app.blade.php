<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Peminjaman Buku | @yield('title', 'Dashboard')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        },
                    },
                    boxShadow: {
                        'soft': '0 4px 20px -2px rgba(0, 0, 0, 0.05)',
                        'glow': '0 0 20px rgba(99, 102, 241, 0.3)',
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Base styles */
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #f8fafc, #eff6ff);
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* Smooth transitions */
        * {
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-blue-50 min-h-screen">
    @auth
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <nav id="sidebar" class="fixed left-0 top-0 h-full w-64 bg-gradient-to-b from-slate-800 to-slate-900 text-white z-50 shadow-2xl transition-all duration-300">
                <div class="p-6 border-b border-white/10 relative overflow-hidden">
                    <div class="flex items-center justify-center">
                        <div class="bg-gradient-to-r from-primary-500 to-primary-600 p-3 rounded-xl shadow-lg mr-3">
                            <i class="bi bi-bookmarks-fill text-white text-2xl"></i>
                        </div>
                        <h4 class="text-white font-extrabold tracking-tight text-xl">E-PERPUS</h4>
                    </div>
                </div>
                
                <div class="mt-6 px-3">
                    @if(auth()->user()->isAdmin())
                        <p class="text-xs font-bold text-slate-400 px-4 mb-3 uppercase tracking-wider">Menu Admin</p>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-all {{ request()->is('admin/dashboard') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-grid-1x2-fill text-lg mr-3 w-6"></i> Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.buku.index') }}" class="flex items-center px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-all {{ request()->is('admin/buku*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-journal-bookmark-fill text-lg mr-3 w-6"></i> Kelola Buku
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.kategori.index') }}" class="flex items-center px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-all {{ request()->is('admin/kategori*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-tags-fill text-lg mr-3 w-6"></i> Kategori
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.users') }}" class="flex items-center px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-all {{ request()->is('admin/users*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-people-fill text-lg mr-3 w-6"></i> Kelola User
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.transactions') }}" class="flex items-center px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-all {{ request()->is('admin/transactions*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-arrow-left-right text-lg mr-3 w-6"></i> Kelola Transaksi
                                </a>
                            </li>
                        </ul>
                    @else
                        <p class="text-xs font-bold text-slate-400 px-4 mb-3 uppercase tracking-wider">Menu User</p>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('user.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-all {{ request()->is('user/dashboard') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-grid-1x2-fill text-lg mr-3 w-6"></i> Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.books') }}" class="flex items-center px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-all {{ request()->is('user/books*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-search text-lg mr-3 w-6"></i> Cari Buku
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.transactions') }}" class="flex items-center px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-all {{ request()->is('user/transactions*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-arrow-repeat text-lg mr-3 w-6"></i> Riwayat Peminjaman
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.profile') }}" class="flex items-center px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-all {{ request()->is('user/profile*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-person-circle text-lg mr-3 w-6"></i> Profile
                                </a>
                            </li>
                        </ul>
                    @endif
                </div>
            </nav>

            <!-- Main Content -->
            <div class="flex-1 ml-64">
                <!-- Top Navbar -->
                <nav class="bg-white/95 backdrop-blur-sm border-b border-slate-200 px-6 py-4 shadow-sm">
                    <div class="flex items-center justify-between">
                        <button id="sidebarToggle" class="text-slate-600 hover:text-slate-900 transition-colors">
                            <i class="bi bi-list text-3xl"></i>
                        </button>

                        <div class="hidden md:flex items-center bg-gradient-to-r from-slate-50 to-slate-100 border border-slate-200 rounded-xl px-4 py-2.5 w-80 shadow-sm focus-within:ring-2 focus-within:ring-primary-500 focus-within:border-primary-500 transition-all">
                            <i class="bi bi-search text-slate-400"></i>
                            <input type="text" placeholder="Cari sesuatu..." class="bg-transparent border-none outline-none w-full ml-2 text-sm text-slate-700 placeholder-slate-400">
                        </div>
                        
                        <div class="flex items-center">
                            <div class="relative">
                                <button id="profileDropdown" class="flex items-center gap-3 bg-gradient-to-r from-white to-slate-50 px-4 py-2 rounded-full border border-slate-200 hover:border-primary-500 hover:shadow-lg transition-all">
                                    <div class="text-right hidden sm:block">
                                        <p class="text-sm font-bold text-slate-900 capitalize">{{ auth()->user()->name }}</p>
                                        <span class="text-xs text-green-600 font-medium">
                                            <i class="bi bi-circle-fill text-[6px] mr-1"></i>{{ auth()->user()->role }}
                                        </span>
                                    </div>
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6366f1&color=fff" 
                                         class="w-9 h-9 rounded-full shadow-sm" alt="Avatar">
                                </button>
                                <div id="dropdownMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50">
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.users') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded-lg transition-colors">
                                            <i class="bi bi-people mr-2"></i>Kelola User
                                        </a>
                                        <a href="{{ route('admin.buku.index') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded-lg transition-colors">
                                            <i class="bi bi-book mr-2"></i>Kelola Buku
                                        </a>
                                        <a href="{{ route('admin.kategori.index') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded-lg transition-colors">
                                            <i class="bi bi-tags mr-2"></i>Kategori
                                        </a>
                                    @else
                                        <a href="{{ route('user.profile') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded-lg transition-colors">
                                            <i class="bi bi-person mr-2"></i>Profil
                                        </a>
                                        <a href="{{ route('user.transactions') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 rounded-lg transition-colors">
                                            <i class="bi bi-list-ul mr-2"></i>Riwayat
                                        </a>
                                    @endif
                                    <hr class="my-2 border-slate-100">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                            <i class="bi bi-box-arrow-right mr-2"></i>Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>

                <!-- Content Area -->
                <main class="p-6">
                    @if(session('success'))
                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl px-4 py-3 mb-4 shadow-sm">
                            <div class="flex items-center">
                                <i class="bi bi-check-circle text-green-600 mr-2"></i>
                                <span class="text-green-800">{{ session('success') }}</span>
                                <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-green-600 hover:text-green-800">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-gradient-to-r from-red-50 to-rose-50 border border-red-200 rounded-xl px-4 py-3 mb-4 shadow-sm">
                            <div class="flex items-center">
                                <i class="bi bi-exclamation-triangle text-red-600 mr-2"></i>
                                <span class="text-red-800">{{ session('error') }}</span>
                                <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-red-600 hover:text-red-800">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <div class="min-h-screen">
            @yield('content')
        </div>
    @endauth

    <script>
        // Sidebar toggle
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.querySelector('.flex-1');
            sidebar.classList.toggle('-translate-x-full');
            mainContent.classList.toggle('ml-0');
            mainContent.classList.toggle('ml-64');
        });

        // Profile dropdown
        document.getElementById('profileDropdown').addEventListener('click', function() {
            document.getElementById('dropdownMenu').classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('dropdownMenu');
            const button = document.getElementById('profileDropdown');
            if (!dropdown.contains(e.target) && !button.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html>