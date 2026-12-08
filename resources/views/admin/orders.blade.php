@extends('layouts.admin')

@section('title', 'Manajemen Pesanan Masuk - Admin Rumah Sarapan Pak Nardi')
@section('page_title', 'Daftar Pesanan Pelanggan')

@section('content')
<div class="space-y-6">

    <!-- Status Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs font-bold">
        <a href="{{ route('admin.orders') }}" class="px-4 py-2.5 rounded-xl border transition-all {{ empty($status) ? 'bg-amber-500 text-white border-amber-600 shadow-sm' : 'bg-white text-stone-600 hover:bg-stone-50 border-stone-200' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.orders', ['status' => 'pending']) }}" class="px-4 py-2.5 rounded-xl border transition-all {{ $status === 'pending' ? 'bg-amber-500 text-white border-amber-600 shadow-sm' : 'bg-white text-stone-600 hover:bg-stone-50 border-stone-200' }}">
            Menunggu Konfirmasi ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('admin.orders', ['status' => 'cooking']) }}" class="px-4 py-2.5 rounded-xl border transition-all {{ $status === 'cooking' ? 'bg-amber-500 text-white border-amber-600 shadow-sm' : 'bg-white text-stone-600 hover:bg-stone-50 border-stone-200' }}">
            Sedang Dimasak ({{ $counts['cooking'] }})
        </a>
        <a href="{{ route('admin.orders', ['status' => 'delivering']) }}" class="px-4 py-2.5 rounded-xl border transition-all {{ $status === 'delivering' ? 'bg-amber-500 text-white border-amber-600 shadow-sm' : 'bg-white text-stone-600 hover:bg-stone-50 border-stone-200' }}">
            Dalam Pengantaran ({{ $counts['delivering'] }})
        </a>
        <a href="{{ route('admin.orders', ['status' => 'completed']) }}" class="px-4 py-2.5 rounded-xl border transition-all {{ $status === 'completed' ? 'bg-amber-500 text-white border-amber-600 shadow-sm' : 'bg-white text-stone-600 hover:bg-stone-50 border-stone-200' }}">
            Selesai ({{ $counts['completed'] }})
        </a>
    </div>

    <!-- Orders Cards / List -->
    <div class="space-y-4">
        @forelse ($orders as $order)
            <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden">
                <!-- Order Header -->
                <div class="p-4 sm:p-5 bg-stone-50 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="font-extrabold text-sm text-stone-900">#{{ $order->order_number }}</span>
                        <span class="px-2.5 py-1 rounded-full font-bold border {{ $order->status_badge_color }}">
                            {{ $order->status_label }}
                        </span>
                        <span class="text-stone-400 font-medium">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                    </div>

                    <!-- Change Status Form Dropdown -->
                    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        @method('PUT')
                        <span class="text-stone-500 font-semibold">Ubah Status:</span>
                        <select name="status" onchange="this.form.submit()" class="px-2.5 py-1 rounded-lg border border-stone-300 bg-white font-semibold text-stone-800 focus:ring-2 focus:ring-amber-500 focus:outline-none">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                            <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                            <option value="cooking" {{ $order->status === 'cooking' ? 'selected' : '' }}>Sedang Dimasak</option>
                            <option value="delivering" {{ $order->status === 'delivering' ? 'selected' : '' }}>Dalam Pengantaran</option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </form>
                </div>

                <!-- Order Body Details -->
                <div class="p-5 grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                    <!-- Column 1: Customer & Address -->
                    <div>
                        <span class="text-stone-400 uppercase tracking-wider block font-bold text-[10px] mb-1">Informasi Pemesan</span>
                        <div class="font-bold text-sm text-stone-900">{{ $order->customer_name }}</div>
                        <div class="text-amber-700 font-semibold mb-2">WhatsApp: {{ $order->customer_phone }}</div>
                        <div class="p-2.5 bg-stone-50 rounded-xl border border-stone-200 text-stone-700 leading-relaxed">
                            <span class="text-[10px] text-stone-400 block font-semibold">Alamat Pengiriman:</span>
                            {{ $order->delivery_address }}
                        </div>
                    </div>

                    <!-- Column 2: Delivery & Notes -->
                    <div>
                        <span class="text-stone-400 uppercase tracking-wider block font-bold text-[10px] mb-1">Waktu & Pembayaran</span>
                        <div class="space-y-1 text-stone-700">
                            <div>Tanggal Antar: <strong class="text-stone-900">{{ $order->delivery_date->format('d M Y') }}</strong></div>
                            <div>Slot Jam: <strong class="text-stone-900">{{ $order->delivery_time_slot }}</strong></div>
                            <div>Metode Bayar: <strong class="text-stone-900 uppercase">{{ $order->payment_method }}</strong></div>
                        </div>
                        @if ($order->customer_notes)
                            <div class="mt-2 p-2 bg-amber-50 border border-amber-200 rounded-lg text-amber-900 text-[11px] italic">
                                "Catatan: {{ $order->customer_notes }}"
                            </div>
                        @endif
                    </div>

                    <!-- Column 3: Items & Total -->
                    <div>
                        <span class="text-stone-400 uppercase tracking-wider block font-bold text-[10px] mb-1">Daftar Makanan Dipesan</span>
                        <div class="divide-y divide-stone-100">
                            @foreach ($order->items as $item)
                                <div class="py-1.5 flex justify-between">
                                    <span>{{ $item->food_name }} <strong class="text-stone-900">x{{ $item->quantity }}</strong></span>
                                    <span class="font-semibold text-stone-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                            <div class="pt-2 flex justify-between font-extrabold text-stone-900 text-sm">
                                <span>Total Bayar:</span>
                                <span class="text-amber-600">{{ $order->formatted_total }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white p-12 text-center rounded-2xl border border-stone-200 text-stone-400 text-xs">
                Tidak ada pesanan dengan status yang dipilih.
            </div>
        @endforelse

        <div class="pt-4">
            {{ $orders->links() }}
        </div>
    </div>

</div>
@endsection

