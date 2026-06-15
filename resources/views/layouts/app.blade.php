<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Gestion Réclamations') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#6366f1',
                        secondary: '#10b981',
                        dark: '#0f172a',
                        surface: '#1e293b',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Premium Design System -->
    <link rel="stylesheet" href="{{ asset('css/premium.css') }}">
</head>
<body class="bg-[var(--dark)] text-[var(--text-main)] font-sans min-h-screen selection:bg-primary/30">

    @auth
    <!-- Sidebar -->
    <aside id="sidebar" class="fixed left-0 top-0 h-screen w-72 glass border-r border-[var(--glass-border)] z-50 transition-all duration-300 transform -translate-x-full lg:translate-x-0 overflow-y-auto">
        <div class="p-8 border-b border-[var(--glass-border)] mb-6">
            <div class="flex items-center space-x-3 mb-2">
                <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white shadow-lg shadow-primary/30">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <span class="text-xl font-black tracking-tighter text-[var(--text-main)] uppercase">Gestion de Réclamation</span>
            </div>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Portal de Gestion</p>
        </div>
        
        <nav class="px-4 space-y-2">
            @if(auth()->user()->isAdmin())
                <div class="px-4 py-2">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Admin</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link-premium {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i> Dashboard
                </a>
                <a href="{{ route('admin.reclamations.index') }}" class="nav-link-premium {{ request()->routeIs('admin.reclamations.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-ticket"></i> Réclamations
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-link-premium {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i> Utilisateurs
                </a>
                <a href="{{ route('admin.categories.index') }}" class="nav-link-premium {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-tags"></i> Catégories
                </a>
            @elseif(auth()->user()->isAgent())
                <div class="px-4 py-2">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Agent</p>
                </div>
                <a href="{{ route('agent.reclamations.index') }}" class="nav-link-premium {{ request()->routeIs('agent.reclamations.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-list-check"></i> Mes Assignations
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <span class="ml-auto bg-primary text-white text-[10px] px-2 py-0.5 rounded-full">{{ auth()->user()->unreadNotifications->count() }}</span>
                    @endif
                </a>
            @elseif(auth()->user()->isClient())
                <div class="px-4 py-2">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Client</p>
                </div>
                <a href="{{ route('client.reclamations.index') }}" class="nav-link-premium {{ request()->routeIs('client.reclamations.index') ? 'active' : '' }}">
                    <i class="fa-solid fa-inbox"></i> Mes Réclamations
                </a>
                <a href="{{ route('client.reclamations.create') }}" class="nav-link-premium {{ request()->routeIs('client.reclamations.create') ? 'active' : '' }}">
                    <i class="fa-solid fa-plus"></i> Nouvelle Demande
                </a>
            @endif
        </nav>

        <div class="absolute bottom-6 left-0 w-full px-4">
            <div class="glass-card !rounded-2xl p-4 flex items-center space-x-3 border-[var(--glass-border)]">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-indigo-600 flex items-center justify-center font-bold text-white shadow-lg shadow-primary/20">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="flex-1 overflow-hidden">
                    <p class="text-sm font-bold text-[var(--text-main)] truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-slate-500 uppercase font-black tracking-widest">{{ auth()->user()->role }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-slate-500 hover:text-red-400 transition-colors p-1">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>
    @endauth

    <!-- Main Content -->
    <main class="@auth lg:ml-72 @endauth min-h-screen p-4 lg:p-8 transition-all duration-300">
        @auth
        <header class="flex items-center justify-between mb-10 glass px-6 py-4 rounded-3xl border border-[var(--glass-border)] sticky top-4 z-40">
            <div class="flex items-center space-x-4">
                <button onclick="toggleSidebar()" class="lg:hidden text-[var(--text-main)]">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
                <h2 class="text-xs font-black text-slate-500 uppercase tracking-[0.3em]">@yield('page_title', 'Application')</h2>
            </div>
            <div class="flex items-center space-x-4">
                <span id="current-time" class="hidden md:block text-slate-500 text-sm font-medium"></span>
                
                <!-- Theme Toggle -->
                <button onclick="toggleTheme()" class="glass w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:text-white transition-all duration-300">
                    <i id="theme-icon" class="fa-solid fa-moon"></i>
                </button>

                <div class="relative group">
                    <button class="glass p-2 rounded-xl h-10 w-10 flex items-center justify-center relative text-slate-400 hover:text-white transition-colors">
                        <i class="fa-regular fa-bell"></i>
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full border-2 border-dark"></span>
                        @endif
                    </button>
                    
                    <!-- Notification Dropdown -->
                    <div class="absolute right-0 mt-2 w-80 glass border border-white/10 rounded-2xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-[60] origin-top-right overflow-hidden">
                        <div class="p-4 border-b border-white/10 flex items-center justify-between bg-white/5">
                            <h4 class="text-xs font-black uppercase tracking-widest text-slate-400">Notifications</h4>
                            <span class="text-[10px] bg-primary/20 text-primary px-2 py-0.5 rounded-full font-bold">{{ auth()->user()->unreadNotifications->count() }} nouvelles</span>
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            @php
                                $routeName = match(auth()->user()->role) {
                                    'admin' => 'admin.reclamations.show',
                                    'agent' => 'agent.reclamations.show',
                                    default => 'client.reclamations.show',
                                };
                            @endphp
                            @forelse(auth()->user()->unreadNotifications->take(8) as $notification)
                                <a href="{{ isset($notification->data['reclamation_id']) ? route($routeName, $notification->data['reclamation_id']) : '#' }}" 
                                   class="p-4 border-b border-white/5 hover:bg-white/5 transition-colors cursor-pointer block group/item">
                                    <div class="flex items-start space-x-3">
                                        <div class="w-2 h-2 mt-1.5 rounded-full bg-primary shrink-0"></div>
                                        <div>
                                            <p class="text-xs text-slate-300 line-clamp-2 mb-1 group-hover/item:text-white transition-colors">{{ $notification->data['message'] ?? 'Nouvelle activité' }}</p>
                                            <span class="text-[10px] text-slate-500 font-medium">{{ $notification->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="p-8 text-center">
                                    <i class="fa-solid fa-bell-slash text-slate-700 text-2xl mb-2 block"></i>
                                    <p class="text-[10px] text-slate-500 uppercase font-bold tracking-widest">Aucune notification</p>
                                </div>
                            @endforelse
                        </div>
                        @if(auth()->user()->unreadNotifications->count() > 0)
                        <div class="p-3 bg-white/5 text-center">
                            <form action="{{ route('notifications.markAsRead') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-[10px] font-black uppercase tracking-widest text-primary hover:text-white transition-colors">
                                    Tout marquer comme lu
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </header>
        @endauth

        <!-- Flash messages -->
        @if(session('success'))
            <div class="mb-6 slide-in bg-secondary/10 border border-secondary/20 text-secondary p-4 rounded-2xl flex items-center space-x-3">
                <i class="fa-solid fa-circle-check text-xl"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 slide-in bg-red-500/10 border border-red-500/20 text-red-500 p-4 rounded-2xl flex items-center space-x-3">
                <i class="fa-solid fa-circle-exclamation text-xl"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        <div class="slide-in">
            @yield('content')
        </div>
    </main>

    <script>
        // Theme management
        function toggleTheme() {
            const body = document.body;
            const icon = document.getElementById('theme-icon');
            
            body.classList.toggle('light-mode');
            const isLight = body.classList.contains('light-mode');
            
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
            icon.className = isLight ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        }

        // Initialize theme on load
        (function() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'light') {
                document.body.classList.add('light-mode');
                const icon = document.getElementById('theme-icon');
                if (icon) icon.className = 'fa-solid fa-sun';
            }
        })();

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        // Live clock
        function updateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
            const timeEl = document.getElementById('current-time');
            if (timeEl) timeEl.innerText = now.toLocaleDateString('fr-FR', options);
        }
        setInterval(updateTime, 1000);
        updateTime();
    </script>
</body>
</html>
