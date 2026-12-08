@extends('layouts.admin')

@section('title', 'Admin Dashboard - Ringkasan Toko')
@section('page_title', 'Dashboard Overview')

@section('content')
<div class="space-y-8">

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Orders -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-stone-500 uppercase tracking-wider block">Total Pesanan</span>
                <span class="text-2xl font-extrabold text-stone-900 mt-1 block">{{ $stats['total_orders'] }}</span>
                <span class="text-[11px] text-amber-600 font-medium">{{ $stats['pending_orders'] }} menunggu konfirmasi</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="shopping-bag" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Card 2: Special Orders -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-stone-500 uppercase tracking-wider block">Pesanan Khusus</span>
                <span class="text-2xl font-extrabold text-stone-900 mt-1 block">{{ $stats['special_orders_pending'] }}</span>
                <span class="text-[11px] text-orange-600 font-medium">Permintaan butuh review</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                <i data-lucide="sparkles" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Card 3: Total Revenue -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-stone-500 uppercase tracking-wider block">Total Penjualan</span>
                <span class="text-xl font-extrabold text-stone-900 mt-1 block">
                    Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-emerald-600 font-medium">Akumulasi pesanan aktif</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="badge-dollar-sign" class="w-6 h-6"></i>
            </div>
        </div>

        <!-- Card 4: Daily Menus Active Today -->
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-stone-500 uppercase tracking-wider block">Menu Aktif Hari Ini</span>
                <span class="text-2xl font-extrabold text-stone-900 mt-1 block">{{ $stats['daily_menus_today_count'] }}</span>
                <span class="text-[11px] text-stone-500 capitalize">{{ \App\Models\DailyMenu::getDayNameInIndonesian($todayEnglish) }}</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <i data-lucide="calendar-check" class="w-6 h-6"></i>
            </div>
        </div>
    </div>

    <!-- Active Menu Today Preview -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-stone-200 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="utensils" class="w-5 h-5 text-amber-500"></i>
                <h3 class="text-sm font-bold text-stone-900">
                    Menu Terjadwal Hari Ini ({{ \App\Models\DailyMenu::getDayNameInIndonesian($todayEnglish) }})
                </h3>
            </div>
            <a href="{{ route('admin.daily-menus', ['day' => $todayEnglish]) }}" class="text-xs font-bold text-amber-600 hover:text-amber-700 flex items-center gap-1">
                <span>Atur Jadwal Menu</span>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="p-5">
            @if ($todayDailyMenus->isEmpty())
                <div class="text-center py-8 text-stone-500 text-xs">
                    Belum ada menu yang diaktifkan untuk hari ini. Silakan atur menu di halaman Pengaturan Menu Harian.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($todayDailyMenus as $item)
                        <div class="p-3.5 rounded-xl border border-stone-200 bg-stone-50 flex items-center gap-3">
                            <img src="{{ $item->foodItem->image_url ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=200' }}" 
                                 class="w-14 h-14 rounded-lg object-cover shrink-0">
                            <div class="flex-1 min-w-0">
                                <h4 class="text-xs font-bold text-stone-900 truncate">{{ $item->foodItem->name }}</h4>
                                <span class="text-[11px] text-stone-500 block">Rp {{ number_format($item->foodItem->price, 0, ',', '.') }}</span>
                                <div class="mt-1 flex items-center gap-2 text-[10px] font-semibold">
                                    <span class="text-amber-700">Terjual: {{ $item->ordered_count }} / {{ $item->quota }}</span>
                                    <span class="text-emerald-700">Sisa: {{ $item->remaining_quota }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Orders & Notifications Split Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Orders (2 Columns) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden">
            <div class="p-5 border-b border-stone-200 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="shopping-cart" class="w-5 h-5 text-amber-500"></i>
                    <h3 class="text-sm font-bold text-stone-900">Pesanan Pelanggan Terbaru</h3>
                </div>
                <a href="{{ route('admin.orders') }}" class="text-xs font-bold text-amber-600 hover:text-amber-700 flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-stone-600">
                    <thead class="bg-stone-50 text-stone-500 font-semibold border-b border-stone-200">
                        <tr>
                            <th class="p-3.5">No. Pesanan</th>
                            <th class="p-3.5">Pelanggan</th>
                            <th class="p-3.5">Total</th>
                            <th class="p-3.5">Status</th>
                            <th class="p-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-stone-50/80 transition-colors">
                                <td class="p-3.5 font-bold text-stone-900">#{{ $order->order_number }}</td>
                                <td class="p-3.5">
                                    <div class="font-semibold text-stone-800">{{ $order->customer_name }}</div>
                                    <span class="text-[10px] text-stone-400">{{ $order->customer_phone }}</span>
                                </td>
                                <td class="p-3.5 font-bold text-stone-900">{{ $order->formatted_total }}</td>
                                <td class="p-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $order->status_badge_color }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                                <td class="p-3.5 text-right">
                                    <a href="{{ route('admin.orders') }}" class="px-2.5 py-1 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-lg font-semibold text-[11px]">
                                        Kelola
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-stone-400">Belum ada pesanan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Notifications (1 Column) -->
        <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden flex flex-col">
            <div class="p-5 border-b border-stone-200 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="bell" class="w-5 h-5 text-amber-500"></i>
                    <h3 class="text-sm font-bold text-stone-900">Notifikasi Terbaru</h3>
                </div>
                <a href="{{ route('admin.notifications') }}" class="text-xs font-bold text-amber-600 hover:text-amber-700">
                    Semua
                </a>
            </div>

            <div class="p-4 flex-1 divide-y divide-stone-100 space-y-3">
                @forelse ($recentNotifications as $notif)
                    <div class="pt-3 first:pt-0 flex items-start gap-3">
                        <div class="w-2 h-2 rounded-full mt-1.5 shrink-0 {{ $notif->is_read ? 'bg-stone-300' : 'bg-amber-500 ring-4 ring-amber-100' }}"></div>
                        <div class="flex-1 min-w-0 text-xs">
                            <h4 class="font-bold text-stone-800 {{ $notif->is_read ? 'text-stone-600' : 'text-stone-900' }}">{{ $notif->title }}</h4>
                            <p class="text-stone-500 text-[11px] mt-0.5 leading-relaxed">{{ $notif->message }}</p>
                            <span class="text-[10px] text-stone-400 block mt-1">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-stone-400 text-xs">
                        Tidak ada notifikasi baru.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection

