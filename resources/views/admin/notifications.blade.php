@extends('layouts.admin')

@section('title', 'Pusat Notifikasi - Admin Rumah Sarapan Pak Nardi')
@section('page_title', 'Pusat Notifikasi Pesanan')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-sm font-bold text-stone-900">Riwayat Notifikasi Masuk</h3>
            <p class="text-xs text-stone-500">Notifikasi otomatis dibuat setiap kali ada pesanan reguler baru atau permintaan pesanan khusus masuk.</p>
        </div>

        <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST">
            @csrf
            <button type="submit" class="px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 font-semibold rounded-xl text-xs border border-stone-300 transition-colors flex items-center gap-2 cursor-pointer">
                <i data-lucide="check-check" class="w-4 h-4 text-emerald-600"></i>
                <span>Tandai Semua Sudah Dibaca</span>
            </button>
        </form>
    </div>

    <!-- Notification Feed -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs divide-y divide-stone-100 overflow-hidden">
        @forelse ($notifications as $notif)
            @php
                $iconClass = match($notif->type) {
                    'order_new' => 'bg-amber-100 text-amber-700',
                    'special_order_new' => 'bg-orange-100 text-orange-700',
                    'order_status' => 'bg-blue-100 text-blue-700',
                    'special_order_status' => 'bg-purple-100 text-purple-700',
                    default => 'bg-stone-100 text-stone-700',
                };

                $iconName = match($notif->type) {
                    'order_new' => 'shopping-cart',
                    'special_order_new' => 'sparkles',
                    'order_status' => 'truck',
                    'special_order_status' => 'badge-check',
                    default => 'bell',
                };
            @endphp
            <div class="p-5 flex items-start justify-between gap-4 transition-colors {{ $notif->is_read ? 'bg-white' : 'bg-amber-50/40' }}">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl {{ $iconClass }} flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $iconName }}" class="w-5 h-5"></i>
                    </div>
                    <div class="text-xs space-y-1">
                        <div class="flex items-center gap-2">
                            <h4 class="font-bold text-stone-900 text-sm">{{ $notif->title }}</h4>
                            @if (!$notif->is_read)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-600 text-white">Baru</span>
                            @endif
                        </div>
                        <p class="text-stone-600 leading-relaxed max-w-2xl">{{ $notif->message }}</p>
                        <span class="text-stone-400 text-[11px] block">{{ $notif->created_at->diffForHumans() }} ({{ $notif->created_at->format('d M Y, H:i') }} WIB)</span>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if ($notif->action_url)
                        <form action="{{ route('admin.notifications.read', $notif) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl text-xs transition-colors flex items-center gap-1.5 cursor-pointer">
                                <span>Buka Pesanan</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-stone-400 text-xs">
                Belum ada notifikasi yang tercatat.
            </div>
        @endforelse
    </div>

    <div class="pt-2">
        {{ $notifications->links() }}
    </div>

</div>
@endsection

