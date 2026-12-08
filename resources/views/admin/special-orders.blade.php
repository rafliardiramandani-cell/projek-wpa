@extends('layouts.admin')

@section('title', 'Pesanan Khusus / Katering Acara - Admin Rumah Sarapan Pak Nardi')
@section('page_title', 'Manajemen Pesanan Khusus (Acara & Katering)')

@section('content')
<div class="space-y-6">

    <!-- Description Header -->
    <div class="bg-orange-50 border border-orange-200 p-5 rounded-2xl flex items-start gap-3 shadow-2xs">
        <div class="w-10 h-10 rounded-xl bg-orange-600 text-white flex items-center justify-center shrink-0">
            <i data-lucide="sparkles" class="w-5 h-5"></i>
        </div>
        <div class="text-xs space-y-1">
            <h3 class="font-bold text-orange-950 text-sm">Bagian Khusus Permintaan Pesanan Custom</h3>
            <p class="text-orange-900 leading-relaxed">
                Di bagian ini Anda dapat meninjau permintaan katering porsi besar, pesanan acara syukuran/rapat/hajatan, serta menu khusus/diet. Anda dapat memberikan penawaran harga resmi (*Price Quote*) dan catatan balasan langsung kepada pelanggan.
            </p>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs font-bold">
        <a href="{{ route('admin.special-orders') }}" class="px-4 py-2 rounded-xl border transition-all {{ empty($status) ? 'bg-orange-600 text-white border-orange-700 shadow-sm' : 'bg-white text-stone-600 hover:bg-stone-50 border-stone-200' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.special-orders', ['status' => 'pending']) }}" class="px-4 py-2 rounded-xl border transition-all {{ $status === 'pending' ? 'bg-orange-600 text-white border-orange-700 shadow-sm' : 'bg-white text-stone-600 hover:bg-stone-50 border-stone-200' }}">
            Menunggu Review ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('admin.special-orders', ['status' => 'approved']) }}" class="px-4 py-2 rounded-xl border transition-all {{ $status === 'approved' ? 'bg-orange-600 text-white border-orange-700 shadow-sm' : 'bg-white text-stone-600 hover:bg-stone-50 border-stone-200' }}">
            Disetujui ({{ $counts['approved'] }})
        </a>
    </div>

    <!-- Special Orders List -->
    <div class="space-y-6">
        @forelse ($specialOrders as $item)
            <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden">
                <!-- Header -->
                <div class="p-4 sm:p-5 bg-stone-50 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="font-extrabold text-sm text-stone-900">#{{ $item->special_order_number }}</span>
                        <span class="px-2.5 py-1 rounded-full font-bold bg-orange-100 text-orange-900 border border-orange-300">
                            {{ $item->event_type }}
                        </span>
                        <span class="text-stone-400">{{ $item->created_at->format('d M Y, H:i') }} WIB</span>
                    </div>

                    <div>
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider
                            {{ $item->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($item->status === 'pending' ? 'bg-amber-100 text-amber-800 animate-pulse' : 'bg-stone-200 text-stone-700') }}">
                            Status: {{ ucfirst($item->status) }}
                        </span>
                    </div>
                </div>

                <!-- Body Details -->
                <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-3 gap-6 text-xs">
                    <!-- Left Column: Details -->
                    <div class="space-y-3">
                        <span class="text-stone-400 uppercase tracking-wider block font-bold text-[10px]">Data Pemesan & Acara</span>
                        <div>
                            <span class="font-bold text-stone-900 text-sm block">{{ $item->customer_name }}</span>
                            <span class="text-orange-700 font-semibold">WhatsApp: {{ $item->customer_phone }}</span>
                            @if ($item->customer_email)
                                <span class="text-stone-400 block text-[11px]">{{ $item->customer_email }}</span>
                            @endif
                        </div>
                        <div class="space-y-1 text-stone-700 pt-2 border-t border-stone-100">
                            <div>Jumlah Porsi: <strong class="text-orange-700 font-bold text-sm">{{ $item->portion_count }} Porsi/Pax</strong></div>
                            <div>Jadwal Acara: <strong class="text-stone-900">{{ $item->event_date->format('d M Y') }}</strong> (Jam {{ $item->event_time }})</div>
                            @if ($item->budget_estimate)
                                <div>Estimasi Budget: <strong class="text-emerald-700">Rp {{ number_format($item->budget_estimate, 0, ',', '.') }}</strong></div>
                            @endif
                        </div>
                        <div class="p-2.5 bg-stone-50 rounded-xl border border-stone-200">
                            <span class="text-[10px] text-stone-400 block font-semibold">Alamat Pengiriman Acara:</span>
                            {{ $item->delivery_address }}
                        </div>
                    </div>

                    <!-- Middle Column: Requested Menu & Restrictions -->
                    <div class="space-y-3">
                        <span class="text-stone-400 uppercase tracking-wider block font-bold text-[10px]">Permintaan Menu Khusus</span>
                        <div class="p-3 bg-stone-50 rounded-xl border border-stone-200 text-stone-800 whitespace-pre-line leading-relaxed">
                            {{ $item->menu_request }}
                        </div>

                        @if ($item->dietary_notes)
                            <div class="p-2.5 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-[11px]">
                                <strong class="block font-bold">Pantangan / Alergi:</strong>
                                {{ $item->dietary_notes }}
                            </div>
                        @endif

                        @if ($item->additional_notes)
                            <div class="p-2.5 bg-stone-50 border border-stone-200 rounded-xl text-stone-600 text-[11px]">
                                <strong class="block font-bold text-stone-800">Catatan Lain:</strong>
                                {{ $item->additional_notes }}
                            </div>
                        @endif
                    </div>

                    <!-- Right Column: Admin Quote & Response Action Form -->
                    <div class="bg-stone-50 p-4 rounded-2xl border border-stone-200 flex flex-col justify-between">
                        <form action="{{ route('admin.special-orders.update', $item) }}" method="POST" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <span class="text-stone-700 font-bold block text-xs border-b border-stone-200 pb-2">
                                Berikan Tanggapan & Penawaran
                            </span>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Status Permintaan</label>
                                <select name="status" class="w-full px-3 py-2 rounded-xl border border-stone-300 bg-white font-semibold text-stone-800 focus:ring-2 focus:ring-orange-500 focus:outline-none">
                                    <option value="pending" {{ $item->status === 'pending' ? 'selected' : '' }}>Menunggu Review (Pending)</option>
                                    <option value="reviewed" {{ $item->status === 'reviewed' ? 'selected' : '' }}>Sedang Ditinjau (Reviewed)</option>
                                    <option value="approved" {{ $item->status === 'approved' ? 'selected' : '' }}>Disetujui (Approved)</option>
                                    <option value="rejected" {{ $item->status === 'rejected' ? 'selected' : '' }}>Ditolak (Rejected)</option>
                                    <option value="completed" {{ $item->status === 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Penawaran Harga Toko (Rp)</label>
                                <input type="number" name="admin_price_quote" value="{{ (int) $item->admin_price_quote }}" placeholder="Contoh: 1250000" class="w-full px-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-orange-500 focus:outline-none bg-white">
                            </div>

                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Catatan Balasan untuk Pelanggan</label>
                                <textarea name="admin_response" rows="2" placeholder="Tuliskan respon, rincian menu yang disanggupi, atau opsi alternatif..." class="w-full px-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-orange-500 focus:outline-none bg-white">{{ $item->admin_response }}</textarea>
                            </div>

                            <button type="submit" class="w-full py-2.5 bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-xl shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer">
                                <i data-lucide="check" class="w-4 h-4"></i>
                                <span>Simpan Penawaran & Kirim Notif</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white p-12 text-center rounded-2xl border border-stone-200 text-stone-400 text-xs">
                Belum ada permintaan pesanan khusus pada filter ini.
            </div>
        @endforelse

        <div class="pt-4">
            {{ $specialOrders->links() }}
        </div>
    </div>

</div>
@endsection

