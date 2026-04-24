<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Peminjaman Buku | @yield('title', 'Dashboard')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>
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
                },
            },
        }
    </script>

    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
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
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans overflow-x-hidden">
    @auth
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <nav id="sidebar" class="w-64 bg-gradient-to-b from-gray-900 to-gray-800 text-white h-screen fixed left-0 top-0 transition-all duration-300 ease-in-out z-50">
                <!-- Logo -->
                <div class="p-6 border-b border-gray-700">
                    <div class="flex items-center justify-center space-x-3">
                        <div class="bg-gradient-to-r from-primary-500 to-primary-600 p-3 rounded-xl shadow-lg">
                            <i class="bi bi-bookmarks-fill text-white text-xl"></i>
                        </div>
                        <h4 class="text-white font-extrabold text-xl tracking-tight">E-PERPUS</h4>
                    </div>
                </div>
                
                <!-- Navigation -->
                <div class="p-4">
                    @if(auth()->user()->isAdmin())
                        <!-- Admin Menu -->
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 px-2">Menu Admin</p>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('admin.dashboard') }}" 
                                   class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->is('admin/dashboard') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-grid-1x2-fill text-lg mr-3"></i>
                                    <span class="font-medium">Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.buku.index') }}" 
                                   class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->is('admin/buku*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-journal-bookmark-fill text-lg mr-3"></i>
                                    <span class="font-medium">Kelola Buku</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.kategori.index') }}" 
                                   class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->is('admin/kategori*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-tags-fill text-lg mr-3"></i>
                                    <span class="font-medium">Kategori</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.users') }}" 
                                   class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->is('admin/users*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-people-fill text-lg mr-3"></i>
                                    <span class="font-medium">Kelola User</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.transactions') }}" 
                                   class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->is('admin/transactions*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-arrow-left-right text-lg mr-3"></i>
                                    <span class="font-medium">Kelola Transaksi</span>
                                </a>
                            </li>
                        </ul>
                    @else
                        <!-- User Menu -->
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 px-2">Menu User</p>
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('user.dashboard') }}" 
                                   class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->is('user/dashboard') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-grid-1x2-fill text-lg mr-3"></i>
                                    <span class="font-medium">Dashboard</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.books') }}" 
                                   class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->is('user/books*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-search text-lg mr-3"></i>
                                    <span class="font-medium">Cari Buku</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.transactions') }}" 
                                   class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->is('user/transactions*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-arrow-repeat text-lg mr-3"></i>
                                    <span class="font-medium">Riwayat Peminjaman</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.profile') }}" 
                                   class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-white/10 hover:text-white transition-all duration-200 {{ request()->is('user/profile*') ? 'bg-gradient-to-r from-primary-500 to-primary-600 text-white shadow-lg' : '' }}">
                                    <i class="bi bi-person-circle text-lg mr-3"></i>
                                    <span class="font-medium">Profile</span>
                                </a>
                            </li>
                        </ul>
                    @endif
                </div>
            </nav>

            <!-- Main Content -->
            <div class="flex-1 ml-64">
                <!-- Top Navbar -->
                <nav class="bg-white/80 backdrop-blur-lg border-b border-gray-200 sticky top-0 z-40">
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <button id="sidebarToggle" class="p-2 text-gray-500 hover:text-primary-600 transition-colors">
                                    <i class="bi bi-list text-2xl"></i>
                                </button>
                                <div class="hidden md:flex items-center bg-gray-100 rounded-xl px-4 py-2 w-80">
                                    <i class="bi bi-search text-gray-400 mr-3"></i>
                                    <input type="text" placeholder="Cari sesuatu..." class="bg-transparent border-none outline-none w-full text-sm text-gray-700">
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-4">
                                <div class="relative">
                                    <button class="flex items-center space-x-3 bg-white rounded-full px-4 py-2 border border-gray-200 hover:bg-gray-50 transition-colors" data-bs-toggle="dropdown">
                                        <div class="text-right hidden sm:block">
                                            <p class="text-sm font-semibold text-gray-900 capitalize">{{ auth()->user()->name }}</p>
                                            <span class="text-xs text-green-600 flex items-center">
                                                <i class="bi bi-circle-fill text-[6px] mr-1"></i>
                                                {{ auth()->user()->role }}
                                            </span>
                                        </div>
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6366f1&color=fff" 
                                             class="w-9 h-9 rounded-full shadow-sm" alt="Avatar">
                                    </button>
                                    <ul class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2 hidden">
                                        @if(auth()->user()->isAdmin())
                                            <li><a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg mx-2" href="{{ route('admin.users') }}"><i class="bi bi-people mr-2"></i>Kelola User</a></li>
                                            <li><a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg mx-2" href="{{ route('admin.buku.index') }}"><i class="bi bi-book mr-2"></i>Kelola Buku</a></li>
                                            <li><a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg mx-2" href="{{ route('admin.kategori.index') }}"><i class="bi bi-tags mr-2"></i>Kategori</a></li>
                                        @else
                                            <li><a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg mx-2" href="{{ route('user.profile') }}"><i class="bi bi-person mr-2"></i>Profil</a></li>
                                            <li><a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg mx-2" href="{{ route('user.transactions') }}"><i class="bi bi-list-ul mr-2"></i>Riwayat</a></li>
                                        @endif
                                        <li class="border-t border-gray-100 my-2"></li>
                                        <li>
                                            <form action="{{ route('logout') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg mx-2">
                                                    <i class="bi bi-box-arrow-right mr-2"></i>Keluar
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>

                <!-- Content Area -->
                <main class="p-8">
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4 flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="bi bi-check-circle mr-2"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                            <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4 flex items-center justify-between">
                            <div class="flex items-cent=er">
                                <i class="bi bi-exclamation-triangle mr-2"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                            <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <!-- Guest Layout (Login/Register) -->
        <div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50">
            @yield('content')
        </div>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle Logic
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.querySelector('.flex-1');
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                mainContent.classList.remove('ml-0');
                mainContent.classList.add('ml-64');
            } else {
                sidebar.classList.add('-translate-x-full');
                mainContent.classList.remove('ml-64');
                mainContent.classList.add('ml-0');
            }
        });

        // Dropdown toggle
        document.querySelectorAll('[data-bs-toggle="dropdown"]').forEach(button => {
            button.addEventListener('click', function() {
                const dropdown = this.nextElementSibling;
                dropdown.classList.toggle('hidden');
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('[data-bs-toggle="dropdown"]') && !event.target.closest('.dropdown-menu')) {
                document.querySelectorAll('.dropdown-menu').forEach(dropdown => {
                    dropdown.classList.add('hidden');
                });
            }
        });
    </script>
</body>
</html>