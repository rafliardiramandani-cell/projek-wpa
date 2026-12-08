<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - Rumah Sarapan Pak Nardi')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/mascot.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen flex antialiased">

    <!-- Sidebar -->
    <aside class="w-64 bg-[#2B0505] text-stone-300 flex flex-col shrink-0 min-h-screen border-r border-red-950">
        <!-- Logo -->
        <div class="h-20 px-6 flex items-center gap-3 border-b border-red-950">
            <div class="w-10 h-10 rounded-xl bg-[#810505] p-1 flex items-center justify-center shadow-md shrink-0">
                <img src="{{ asset('images/mascot.png') }}" alt="Logo Rumah Sarapan Pak Nardi" class="w-full h-full object-contain">
            </div>
            <div>
                <span class="text-base font-bold text-white block leading-tight">Admin<span class="text-amber-400">Panel</span></span>
                <span class="text-[11px] text-stone-400 font-medium tracking-wide">Rumah Sarapan Pak Nardi</span>
            </div>
        </div>

        <!-- Navigation Menus -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 text-sm font-medium">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-[#810505] text-white font-bold shadow-md shadow-red-950/30' : 'text-stone-300 hover:bg-[#3F0808] hover:text-white' }}">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                <span>Dashboard Overview</span>
            </a>

            <div class="pt-4 pb-2 px-3 text-[11px] font-bold uppercase tracking-wider text-stone-400">
                Menu & Jadwal
            </div>

            <a href="{{ route('admin.daily-menus') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.daily-menus*') ? 'bg-[#810505] text-white font-bold shadow-md shadow-red-950/30' : 'text-stone-300 hover:bg-[#3F0808] hover:text-white' }}">
                <i data-lucide="calendar" class="w-4 h-4"></i>
                <span>Atur Menu Per Hari</span>
            </a>

            <div class="pt-4 pb-2 px-3 text-[11px] font-bold uppercase tracking-wider text-stone-400">
                Pemesanan Makanan
            </div>

            <a href="{{ route('admin.orders') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.orders*') ? 'bg-[#810505] text-white font-bold shadow-md shadow-red-950/30' : 'text-stone-300 hover:bg-[#3F0808] hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                    <span>Pesanan Masuk</span>
                </div>
                @php
                    $pendingOrdersCount = \App\Models\Order::where('status', 'pending')->count();
                @endphp
                @if ($pendingOrdersCount > 0)
                    <span class="px-2 py-0.5 text-xs bg-amber-400 text-[#5B0303] rounded-full font-bold">{{ $pendingOrdersCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.special-orders') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.special-orders*') ? 'bg-[#810505] text-white font-bold shadow-md shadow-red-950/30' : 'text-stone-300 hover:bg-[#3F0808] hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <i data-lucide="sparkles" class="w-4 h-4 text-amber-400"></i>
                    <span>Pesanan Khusus</span>
                </div>
                @php
                    $pendingSpecialCount = \App\Models\SpecialOrder::where('status', 'pending')->count();
                @endphp
                @if ($pendingSpecialCount > 0)
                    <span class="px-2 py-0.5 text-xs bg-amber-500 text-white rounded-full font-bold animate-pulse">{{ $pendingSpecialCount }}</span>
                @endif
            </a>

            <div class="pt-4 pb-2 px-3 text-[11px] font-bold uppercase tracking-wider text-stone-400">
                Sistem Notifikasi
            </div>

            <a href="{{ route('admin.notifications') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('admin.notifications*') ? 'bg-[#810505] text-white font-bold shadow-md shadow-red-950/30' : 'text-stone-300 hover:bg-[#3F0808] hover:text-white' }}">
                <div class="flex items-center gap-3">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                    <span>Pusat Notifikasi</span>
                </div>
                @php
                    $unreadNotifCount = \App\Models\AppNotification::forAdmin()->where('is_read', false)->count();
                @endphp
                @if ($unreadNotifCount > 0)
                    <span class="px-2 py-0.5 text-xs bg-rose-600 text-white rounded-full font-bold">{{ $unreadNotifCount }}</span>
                @endif
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-red-950">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-2.5 bg-[#3F0808] hover:bg-[#520A0A] text-stone-200 text-xs font-semibold rounded-xl border border-red-900 transition-colors">
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                <span>Lihat Tampilan Website</span>
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Topbar -->
        <header class="h-20 bg-white border-b border-stone-200 px-6 sm:px-8 flex items-center justify-between shadow-2xs">
            <div>
                <h1 class="text-xl font-bold text-stone-900 leading-tight">@yield('page_title', 'Dashboard')</h1>
                <p class="text-xs text-stone-500">Panel Manajemen Pemesanan Makanan & Jadwal Harian</p>
            </div>

            <div class="flex items-center gap-4">
                <!-- Notification Bell with Dropdown Link -->
                <a href="{{ route('admin.notifications') }}" class="relative p-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl transition-colors" title="Pusat Notifikasi">
                    <i data-lucide="bell" class="w-5 h-5"></i>
                    @if ($unreadNotifCount > 0)
                        <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-rose-600 rounded-full ring-2 ring-white animate-ping"></span>
                        <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-rose-600 rounded-full ring-2 ring-white"></span>
                    @endif
                </a>

                <!-- Admin Profile Pill -->
                <div class="flex items-center gap-3 pl-2 border-l border-stone-200">
                    <div class="w-9 h-9 rounded-full bg-[#810505] text-white font-bold flex items-center justify-center text-sm shadow-sm">
                        PN
                    </div>
                    <div class="hidden sm:block text-left text-xs">
                        <span class="font-bold text-stone-900 block leading-tight">Admin Pak Nardi</span>
                        <span class="text-emerald-600 font-semibold flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Online
                        </span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-6 sm:px-8 pt-4">
            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-xs">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5"></i>
                    <div class="text-sm font-semibold">{{ session('success') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-xs">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5"></i>
                    <div class="text-sm">
                        <p class="font-bold mb-1">Ada data yang perlu diperbaiki:</p>
                        <ul class="list-disc pl-5 space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>

        <!-- Page Body -->
        <main class="flex-1 p-6 sm:p-8 overflow-y-auto">
            @yield('content')
        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>
