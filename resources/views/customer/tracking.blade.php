@extends('layouts.app')

@section('title', 'Lacak Status Pesanan - Rumah Sarapan Pak Nardi')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Header & Search Box -->
    <div class="text-center max-w-xl mx-auto space-y-3">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">Lacak Status Pesanan</h1>
        <p class="text-stone-500 text-xs sm:text-sm">
            Masukkan Nomor Pesanan Anda (contoh: <strong class="text-stone-800">ORD-XXXXXX</strong> untuk menu harian atau <strong class="text-stone-800">SPO-XXXXXX</strong> untuk pesanan khusus).
        </p>

        <form action="{{ route('tracking') }}" method="GET" class="pt-2 flex items-center gap-2">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="number" value="{{ $number }}" placeholder="Ketik kode pesanan (ORD-... / SPO-...)" required
                       class="w-full pl-10 pr-4 py-3 rounded-2xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-sm font-semibold uppercase tracking-wider text-stone-800 bg-white">
            </div>
            <button type="submit" class="px-6 py-3 bg-[#810505] hover:bg-[#6A0404] text-white font-bold rounded-2xl text-sm shadow-md shadow-red-900/20 transition-all cursor-pointer">
                Lacak
            </button>
        </form>
    </div>

    @if ($number && !$order && !$specialOrder)
        <div class="p-8 text-center bg-white rounded-3xl border border-stone-200">
            <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center mx-auto mb-3">
                <i data-lucide="help-circle" class="w-6 h-6"></i>
            </div>
            <h3 class="text-base font-bold text-stone-900 mb-1">Pesanan Tidak Ditemukan</h3>
            <p class="text-xs text-stone-500 max-w-sm mx-auto">
                Nomor pesanan <strong>"{{ $number }}"</strong> tidak terdaftar dalam database kami. Silakan periksa kembali ketikan huruf atau tanda hubungnya.
            </p>
        </div>
    @endif

    <!-- Regular Order Details Display -->
    @if ($order)
        <div class="bg-white rounded-3xl border border-stone-200 shadow-md overflow-hidden">
            <div class="p-6 bg-stone-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs text-stone-400 uppercase tracking-widest block font-medium">Pesanan Menu Harian</span>
                    <h3 class="text-xl font-extrabold tracking-tight">#{{ $order->order_number }}</h3>
                    <span class="text-xs text-stone-400">Dibuat pada: {{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                </div>
                <div class="text-right">
                    <span class="px-3 py-1.5 rounded-full text-xs font-bold border {{ $order->status_badge_color }}">
                        {{ $order->status_label }}
                    </span>
                </div>
            </div>

            <!-- Visual Tracking Steps -->
            @php
                $stages = [
                    'pending' => 'Menunggu Konfirmasi',
                    'confirmed' => 'Dikonfirmasi',
                    'cooking' => 'Sedang Dimasak',
                    'delivering' => 'Dalam Pengantaran',
                    'completed' => 'Selesai',
                ];
                $stageKeys = array_keys($stages);
                $currentIndex = array_search($order->status, $stageKeys);
                if ($currentIndex === false) $currentIndex = 0;
            @endphp

            <div class="p-6 border-b border-stone-200 bg-stone-50">
                <div class="flex items-center justify-between relative max-w-2xl mx-auto">
                    <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-1 bg-stone-200 -z-0"></div>
                    @foreach ($stages as $key => $label)
                        @php
                            $stepIndex = array_search($key, $stageKeys);
                            $isPassed = $stepIndex <= $currentIndex;
                        @endphp
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all {{ $isPassed ? 'bg-[#810505] text-white ring-4 ring-red-100' : 'bg-white border-2 border-stone-300 text-stone-400' }}">
                                @if ($isPassed)
                                    <i data-lucide="check" class="w-4 h-4"></i>
                                @else
                                    {{ $stepIndex + 1 }}
                                @endif
                            </div>
                            <span class="text-[10px] sm:text-xs font-semibold mt-2 text-center {{ $isPassed ? 'text-stone-900 font-bold' : 'text-stone-400' }}">
                                {{ $label }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Items & Delivery Details -->
            <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-8 text-xs">
                <div>
                    <h4 class="font-bold text-stone-900 text-sm mb-3">Item Pesanan</h4>
                    <div class="space-y-3">
                        @foreach ($order->items as $item)
                            <div class="flex justify-between items-center py-2 border-b border-stone-100">
                                <div>
                                    <span class="font-bold text-stone-800">{{ $item->food_name }}</span>
                                    <div class="text-[11px] text-stone-500">{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</div>
                                </div>
                                <span class="font-semibold text-stone-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <div class="pt-2 space-y-1">
                            <div class="flex justify-between text-stone-600">
                                <span>Subtotal:</span>
                                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-stone-600">
                                <span>Ongkos Kirim:</span>
                                <span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-sm font-bold text-stone-900 pt-2 border-t border-stone-200">
                                <span>Total Pembayaran:</span>
                                <span class="text-[#810505] font-extrabold">{{ $order->formatted_total }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4">
                    <h4 class="font-bold text-stone-900 text-sm mb-3">Informasi Pengantaran</h4>
                    <div class="bg-stone-50 p-4 rounded-2xl border border-stone-200 space-y-2">
                        <div>
                            <span class="text-stone-400 block text-[11px]">Penerima:</span>
                            <span class="font-bold text-stone-900">{{ $order->customer_name }} ({{ $order->customer_phone }})</span>
                        </div>
                        <div>
                            <span class="text-stone-400 block text-[11px]">Alamat Antar:</span>
                            <span class="text-stone-700">{{ $order->delivery_address }}</span>
                        </div>
                        <div>
                            <span class="text-stone-400 block text-[11px]">Jadwal Pengantaran:</span>
                            <span class="font-semibold text-stone-800">{{ $order->delivery_date->format('d M Y') }} • {{ $order->delivery_time_slot }}</span>
                        </div>
                        <div>
                            <span class="text-stone-400 block text-[11px]">Metode Pembayaran:</span>
                            <span class="font-semibold text-stone-800 uppercase">{{ $order->payment_method }}</span>
                        </div>
                        @if ($order->customer_notes)
                            <div class="pt-2 border-t border-stone-200 text-amber-800 italic">
                                "Catatan: {{ $order->customer_notes }}"
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Special Order Display -->
    @if ($specialOrder)
        <div class="bg-white rounded-3xl border border-stone-200 shadow-md overflow-hidden">
            <div class="p-6 bg-[#810505] text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs text-red-200 uppercase tracking-widest block font-medium">Permintaan Pesanan Khusus (Acara/Katering)</span>
                    <h3 class="text-xl font-extrabold tracking-tight">#{{ $specialOrder->special_order_number }}</h3>
                    <span class="text-xs text-red-200">Dibuat pada: {{ $specialOrder->created_at->format('d M Y, H:i') }} WIB</span>
                </div>
                <div class="text-right">
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-white text-[#810505] uppercase tracking-wider">
                        Status: {{ ucfirst($specialOrder->status) }}
                    </span>
                </div>
            </div>

            <!-- Admin Quote Notice if available -->
            @if ($specialOrder->admin_price_quote || $specialOrder->admin_response)
                <div class="p-6 bg-amber-50 border-b border-amber-200">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0">
                            <i data-lucide="message-square" class="w-4 h-4"></i>
                        </div>
                        <div class="text-xs space-y-1">
                            <h4 class="font-bold text-amber-950 text-sm">Tanggapan & Penawaran dari Admin Toko:</h4>
                            @if ($specialOrder->admin_price_quote)
                                <p class="text-stone-700">
                                    Estimasi Penawaran Total: <strong class="text-base text-amber-700 font-extrabold">Rp {{ number_format($specialOrder->admin_price_quote, 0, ',', '.') }}</strong>
                                </p>
                            @endif
                            @if ($specialOrder->admin_response)
                                <p class="text-stone-700 italic bg-white p-3 rounded-xl border border-amber-200 mt-2">
                                    "{{ $specialOrder->admin_response }}"
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-8 text-xs">
                <div class="space-y-3">
                    <h4 class="font-bold text-stone-900 text-sm">Rincian Permintaan Acara</h4>
                    <div class="space-y-2 text-stone-700">
                        <div>
                            <span class="text-stone-400 block text-[11px]">Jenis Acara:</span>
                            <span class="font-bold text-stone-900">{{ $specialOrder->event_type }}</span>
                        </div>
                        <div>
                            <span class="text-stone-400 block text-[11px]">Jumlah Porsi / Pax:</span>
                            <span class="font-bold text-[#810505] text-sm">{{ $specialOrder->portion_count }} Porsi</span>
                        </div>
                        <div>
                            <span class="text-stone-400 block text-[11px]">Tanggal & Waktu Acara:</span>
                            <span class="font-semibold text-stone-800">{{ $specialOrder->event_date->format('d M Y') }} jam {{ $specialOrder->event_time }}</span>
                        </div>
                        @if ($specialOrder->budget_estimate)
                            <div>
                                <span class="text-stone-400 block text-[11px]">Estimasi Anggaran Pemesan:</span>
                                <span class="font-semibold text-stone-800">Rp {{ number_format($specialOrder->budget_estimate, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div>
                            <span class="text-stone-400 block text-[11px]">Daftar Menu yang Diminta:</span>
                            <div class="p-3 bg-stone-50 rounded-xl border border-stone-200 mt-1 whitespace-pre-line leading-relaxed">
                                {{ $specialOrder->menu_request }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-3">
                    <h4 class="font-bold text-stone-900 text-sm">Kontak & Lokasi Pengantaran</h4>
                    <div class="bg-stone-50 p-4 rounded-2xl border border-stone-200 space-y-2">
                        <div>
                            <span class="text-stone-400 block text-[11px]">Pemesan:</span>
                            <span class="font-bold text-stone-900">{{ $specialOrder->customer_name }}</span>
                        </div>
                        <div>
                            <span class="text-stone-400 block text-[11px]">WhatsApp:</span>
                            <span class="text-stone-800 font-semibold">{{ $specialOrder->customer_phone }}</span>
                        </div>
                        <div>
                            <span class="text-stone-400 block text-[11px]">Alamat Antar Acara:</span>
                            <span class="text-stone-700">{{ $specialOrder->delivery_address }}</span>
                        </div>
                        @if ($specialOrder->dietary_notes)
                            <div class="pt-2 border-t border-stone-200">
                                <span class="text-rose-600 block text-[11px] font-bold">Pantangan / Alergi:</span>
                                <span class="text-stone-700">{{ $specialOrder->dietary_notes }}</span>
                            </div>
                        @endif
                        @if ($specialOrder->additional_notes)
                            <div class="pt-2 border-t border-stone-200">
                                <span class="text-stone-400 block text-[11px]">Catatan Lain:</span>
                                <span class="text-stone-700">{{ $specialOrder->additional_notes }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection

