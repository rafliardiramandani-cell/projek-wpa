@extends('layouts.app')

@section('title', 'Layanan Pesanan Khusus & Katering Acara - Rumah Sarapan Pak Nardi')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Header & Introduction -->
    <div class="text-center max-w-3xl mx-auto space-y-3">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-red-100 text-[#810505] border border-red-200">
            <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#810505]"></i> Bagian Khusus Pesanan Custom
        </span>
        <h1 class="text-3xl md:text-4xl font-extrabold text-stone-900 tracking-tight">
            Formulir Permintaan Pesanan Khusus
        </h1>
        <p class="text-stone-600 text-sm md:text-base leading-relaxed">
            Halaman ini khusus untuk pemesanan katering acara, tumpengan syukuran, rapat kantor, pesanan porsi besar, atau request menu khusus/diet. Admin akan segera menerima notifikasi pesanan dan memberikan penawaran harga terbaik.
        </p>
    </div>

    <!-- 3 Pillars Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-stone-200 flex items-start gap-3 shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-red-100 text-[#810505] flex items-center justify-center shrink-0">
                <i data-lucide="box" class="w-5 h-5"></i>
            </div>
            <div>
                <h4 class="font-bold text-stone-900 text-xs mb-1">Porsi Fleksibel</h4>
                <p class="text-stone-500 text-xs leading-relaxed">Mulai dari 5 porsi hingga ratusan box untuk keperluan acara Anda.</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-stone-200 flex items-start gap-3 shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                <i data-lucide="utensils" class="w-5 h-5"></i>
            </div>
            <div>
                <h4 class="font-bold text-stone-900 text-xs mb-1">Menu Custom Bebas</h4>
                <p class="text-stone-500 text-xs leading-relaxed">Bebas memilih lauk nusantara, request tumpeng, atau menu diet tanpa garam/minyak.</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-stone-200 flex items-start gap-3 shadow-xs">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                <i data-lucide="bell-ring" class="w-5 h-5"></i>
            </div>
            <div>
                <h4 class="font-bold text-stone-900 text-xs mb-1">Notifikasi & Konfirmasi</h4>
                <p class="text-stone-500 text-xs leading-relaxed">Admin akan langsung menerima notifikasi dan memberikan penawaran resmi.</p>
            </div>
        </div>
    </div>

    <!-- Main Order Form Container -->
    <div class="bg-white rounded-3xl border border-stone-200 shadow-md p-6 sm:p-10">
        <form action="{{ route('special-order.store') }}" method="POST" class="space-y-8">
            @csrf

            <!-- Section 1: Event Details -->
            <div class="space-y-4">
                <div class="border-b border-stone-200 pb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-[#810505] text-white text-xs font-bold flex items-center justify-center">1</span>
                    <h3 class="text-base font-bold text-stone-900">Rincian Acara & Kebutuhan</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1.5">Jenis Acara / Kebutuhan *</label>
                        <select name="event_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-stone-800 bg-white">
                            <option value="Katering Kantor / Rapat">Katering Kantor / Meeting Rapat</option>
                            <option value="Tumpengan & Syukuran">Tumpengan / Syukuran / Ulang Tahun</option>
                            <option value="Pernikahan / Hajatan">Pernikahan / Lamaran / Hajatan</option>
                            <option value="Menu Diet / Khusus">Menu Diet Sehat / Pantangan Tertentu</option>
                            <option value="Lainnya">Lainnya (Pesta / Komunitas / Wisata)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1.5">Jumlah Porsi / Pax *</label>
                        <input type="number" name="portion_count" value="20" min="5" max="5000" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-stone-800" placeholder="Minimal 5 porsi">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1.5">Tanggal Acara / Pengantaran *</label>
                        <input type="date" name="event_date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+2 days')) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-stone-800">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1.5">Jam Makanan Harus Sampai *</label>
                        <input type="time" name="event_time" value="11:30" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-stone-800">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-stone-700 mb-1.5">Estimasi Budget / Anggaran (Rp) <span class="text-stone-400 font-normal">(Opsional)</span></label>
                        <input type="number" name="budget_estimate" placeholder="Misal: 1500000" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-stone-800">
                        <span class="text-[11px] text-stone-500 mt-1 block">Bantu kami menyesuaikan menu dengan batas anggaran Anda.</span>
                    </div>
                </div>
            </div>

            <!-- Section 2: Menu Custom Requests -->
            <div class="space-y-4">
                <div class="border-b border-stone-200 pb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-[#810505] text-white text-xs font-bold flex items-center justify-center">2</span>
                    <h3 class="text-base font-bold text-stone-900">Rincian Menu yang Diinginkan</h3>
                </div>

                <div class="space-y-4 text-xs">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1.5">Daftar Menu / Makanan yang Diminta *</label>
                        <textarea name="menu_request" rows="3" required placeholder="Sebutkan menu yang diinginkan. Contoh: Paket Nasi Kuning Tumpeng Mini dengan Ayam Suwir, Sambal Goreng Kentang Ati, Telur Balado, Serundeng, dan Timun." class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-stone-800"></textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1.5">Catatan Diet, Alergi & Pantangan <span class="text-stone-400 font-normal">(Opsional)</span></label>
                        <textarea name="dietary_notes" rows="2" placeholder="Contoh: 5 porsi tanpa cabe sama sekali, bebas kacang, atau rendah garam..." class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-stone-800"></textarea>
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1.5">Catatan Tambahan untuk Admin / Dapur <span class="text-stone-400 font-normal">(Opsional)</span></label>
                        <input type="text" name="additional_notes" placeholder="Contoh: Butuh kuitansi stempel toko untuk klaim kantor..." class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-stone-800">
                    </div>
                </div>
            </div>

            <!-- Section 3: Contact and Delivery Address -->
            <div class="space-y-4">
                <div class="border-b border-stone-200 pb-3 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-[#810505] text-white text-xs font-bold flex items-center justify-center">3</span>
                    <h3 class="text-base font-bold text-stone-900">Kontak Pemesan & Alamat Pengantaran</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1.5">Nama Lengkap / Instansi *</label>
                        <input type="text" name="customer_name" value="{{ auth()->check() ? auth()->user()->name : old('customer_name') }}" required placeholder="Contoh: Ibu Rina / PT Maju Sejahtera" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-stone-800">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1.5">Nomor WhatsApp Aktif *</label>
                        <input type="tel" name="customer_phone" value="{{ auth()->check() ? auth()->user()->phone : old('customer_phone') }}" required placeholder="Contoh: 081234567890" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-stone-800">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-stone-700 mb-1.5">Email (Opsional)</label>
                        <input type="email" name="customer_email" value="{{ auth()->check() ? auth()->user()->email : old('customer_email') }}" placeholder="nama@email.com" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-stone-800">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-stone-700 mb-1.5">Alamat Lengkap Pengantaran *</label>
                        <textarea name="delivery_address" rows="2" required placeholder="Sebutkan gedung/lantai/ruang, jalan, nomor rumah, patokan lokasi..." class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 focus:ring-2 focus:ring-[#810505] focus:outline-none text-stone-800">{{ auth()->check() ? auth()->user()->address : old('delivery_address') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Submit Button & Disclaimer -->
            <div class="pt-4 border-t border-stone-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs text-stone-500 flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span>Notifikasi otomatis akan dikirim ke sistem admin setelah tombol ditekan.</span>
                </div>

                <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-[#810505] hover:bg-[#6A0404] text-white font-bold text-sm rounded-2xl shadow-lg shadow-red-900/25 transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Kirim Permintaan Pesanan Khusus</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

