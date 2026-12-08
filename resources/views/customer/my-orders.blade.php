@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya - Rumah Sarapan Pak Nardi')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Header Banner -->
    <div class="bg-white rounded-3xl border border-stone-200 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#810505] text-white font-extrabold text-xl flex items-center justify-center shadow-md shadow-red-900/20">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
                <span class="text-xs text-[#810505] font-bold uppercase tracking-wider block">Profil Pelanggan</span>
                <h1 class="text-2xl font-extrabold text-stone-900 tracking-tight">{{ $user->name }}</h1>
                <span class="text-xs text-stone-500">{{ $user->email }} • {{ $user->phone }}</span>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="px-4 py-2.5 bg-[#810505] hover:bg-[#6A0404] text-white font-bold rounded-xl text-xs shadow-md shadow-red-900/20 transition-all flex items-center gap-1.5">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Pesan Menu Baru</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold rounded-xl text-xs border border-stone-300 transition-colors flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="log-out" class="w-3.5 h-3.5 text-stone-500"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Section 1: Pesanan Reguler -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-stone-900 flex items-center gap-2">
                <i data-lucide="shopping-bag" class="w-5 h-5 text-[#810505]"></i>
                <span>Pesanan Harian Reguler</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 bg-red-100 text-[#810505] rounded-full">{{ $orders->count() }}</span>
            </h2>
        </div>

        @if ($orders->isEmpty())
            <div class="bg-white p-8 rounded-3xl border border-stone-200 text-center text-xs text-stone-500">
                Anda belum pernah memesan menu harian. <a href="{{ route('home') }}" class="text-[#810505] font-bold hover:underline">Pilih menu hari ini sekarang!</a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($orders as $order)
                    <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs space-y-4 text-xs">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-stone-100 pb-3">
                            <div class="flex items-center gap-3">
                                <span class="font-extrabold text-sm text-stone-900">#{{ $order->order_number }}</span>
                                <span class="px-2.5 py-0.5 rounded-full font-bold border {{ $order->status_badge_color }}">
                                    {{ $order->status_label }}
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-stone-400">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                                <a href="{{ route('tracking', ['number' => $order->order_number]) }}" class="px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-700 font-bold rounded-lg transition-colors flex items-center gap-1">
                                    <span>Lacak Pesanan</span>
                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                </a>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <span class="text-stone-400 block font-semibold text-[11px]">Daftar Item:</span>
                                <ul class="space-y-1 mt-1 text-stone-800">
                                    @foreach ($order->items as $item)
                                        <li>• {{ $item->food_name }} ({{ $item->quantity }}x)</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div>
                                <span class="text-stone-400 block font-semibold text-[11px]">Jadwal Pengantaran:</span>
                                <span class="font-bold text-stone-900 mt-1 block">{{ $order->delivery_date->format('d M Y') }}</span>
                                <span class="text-stone-500">{{ $order->delivery_time_slot }}</span>
                            </div>
                            <div class="sm:text-right">
                                <span class="text-stone-400 block font-semibold text-[11px]">Total Pembayaran:</span>
                                <span class="text-base font-extrabold text-[#810505] mt-1 block">{{ $order->formatted_total }}</span>
                                <span class="text-stone-500 uppercase text-[10px]">Metode: {{ $order->payment_method }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Section 2: Pesanan Khusus (Acara / Katering) -->
    <div class="space-y-4 pt-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-stone-900 flex items-center gap-2">
                <i data-lucide="sparkles" class="w-5 h-5 text-[#810505]"></i>
                <span>Permintaan Pesanan Khusus (Katering Acara)</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 bg-red-100 text-[#810505] rounded-full">{{ $specialOrders->count() }}</span>
            </h2>
            <a href="{{ route('special-order.form') }}" class="text-xs font-bold text-[#810505] hover:text-[#6A0404] flex items-center gap-1">
                <span>Ajukan Baru</span>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        @if ($specialOrders->isEmpty())
            <div class="bg-white p-8 rounded-3xl border border-stone-200 text-center text-xs text-stone-500">
                Belum ada permintaan pesanan khusus. <a href="{{ route('special-order.form') }}" class="text-[#810505] font-bold hover:underline">Ajukan kebutuhan katering acara di sini!</a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($specialOrders as $special)
                    <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs space-y-4 text-xs">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-stone-100 pb-3">
                            <div class="flex items-center gap-3">
                                <span class="font-extrabold text-sm text-stone-900">#{{ $special->special_order_number }}</span>
                                <span class="px-2.5 py-0.5 rounded-full font-bold bg-red-100 text-[#810505] border border-red-200">
                                    {{ $special->event_type }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full font-bold uppercase tracking-wider text-[10px]
                                    {{ $special->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($special->status === 'pending' ? 'bg-amber-100 text-amber-800 animate-pulse' : 'bg-stone-200 text-stone-700') }}">
                                    {{ ucfirst($special->status) }}
                                </span>
                            </div>
                            <a href="{{ route('tracking', ['number' => $special->special_order_number]) }}" class="px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-700 font-bold rounded-lg transition-colors flex items-center gap-1 self-start sm:self-auto">
                                <span>Lihat Tanggapan Admin</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <span class="text-stone-400 block font-semibold text-[11px]">Jumlah Porsi / Tanggal:</span>
                                <span class="font-bold text-stone-900 mt-1 block">{{ $special->portion_count }} Porsi / Pax</span>
                                <span class="text-stone-500">{{ $special->event_date->format('d M Y') }} jam {{ $special->event_time }}</span>
                            </div>
                            <div>
                                <span class="text-stone-400 block font-semibold text-[11px]">Menu yang Diminta:</span>
                                <p class="text-stone-700 line-clamp-2 mt-1 leading-relaxed">{{ $special->menu_request }}</p>
                            </div>
                            <div class="sm:text-right">
                                <span class="text-stone-400 block font-semibold text-[11px]">Penawaran Harga Toko:</span>
                                @if ($special->admin_price_quote)
                                    <span class="text-base font-extrabold text-[#810505] mt-1 block">
                                        Rp {{ number_format($special->admin_price_quote, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-stone-400 italic block mt-1">Sedang dihitung admin</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
