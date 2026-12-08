@extends('layouts.admin')

@section('title', 'Atur Menu Makanan Per Hari - Admin Rumah Sarapan Pak Nardi')
@section('page_title', 'Pengaturan Menu Makanan Per Hari')

@section('content')
<div class="space-y-6">

    @php
        $daysOfWeek = [
            'monday' => 'Senin',
            'tuesday' => 'Selasa',
            'wednesday' => 'Rabu',
            'thursday' => 'Kamis',
            'friday' => 'Jumat',
            'saturday' => 'Sabtu',
            'sunday' => 'Minggu',
        ];
    @endphp

    <!-- Day Navigation Bar -->
    <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-stone-500 uppercase tracking-wider">Pilih Hari yang Ingin Diatur:</span>
            <span class="text-xs text-amber-600 font-semibold">Mengatur Menu: {{ $daysOfWeek[$selectedDay] }}</span>
        </div>
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            @foreach ($daysOfWeek as $key => $name)
                @php $isSelected = ($key === $selectedDay); @endphp
                <a href="{{ route('admin.daily-menus', ['day' => $key]) }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 border {{ $isSelected ? 'bg-amber-500 text-white border-amber-600 shadow-sm' : 'bg-stone-50 text-stone-600 hover:bg-stone-100 border-stone-200' }}">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                    <span>{{ $name }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Quick Add Menu Form to Selected Day -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs p-5">
        <div class="flex items-center gap-2 mb-4">
            <i data-lucide="plus-circle" class="w-5 h-5 text-amber-500"></i>
            <h3 class="text-sm font-bold text-stone-900">Tambahkan Menu ke Hari {{ $daysOfWeek[$selectedDay] }}</h3>
        </div>

        <form action="{{ route('admin.daily-menus.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs items-end">
            @csrf
            <input type="hidden" name="day_of_week" value="{{ $selectedDay }}">

            <div class="sm:col-span-2">
                <label class="block font-semibold text-stone-700 mb-1">Pilih Makanan dari Katalog *</label>
                <select name="food_item_id" required class="w-full px-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-amber-500 focus:outline-none bg-white">
                    <option value="">-- Pilih Makanan --</option>
                    @foreach ($allFoodItems as $food)
                        <option value="{{ $food->id }}">
                            {{ $food->name }} (Rp {{ number_format($food->price, 0, ',', '.') }}) - {{ $food->category->name ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-stone-700 mb-1">Kuota Porsi *</label>
                <input type="number" name="quota" value="40" min="1" max="1000" required class="w-full px-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-amber-500 focus:outline-none">
            </div>

            <div>
                <label class="block font-semibold text-stone-700 mb-1">Badge Promosi (Opsional)</label>
                <input type="text" name="badge_label" placeholder="Misal: Spesial Hari Ini" class="w-full px-3 py-2 rounded-xl border border-stone-300 focus:ring-2 focus:ring-amber-500 focus:outline-none">
            </div>

            <div class="sm:col-span-4 flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl text-xs shadow-sm transition-all flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Tambahkan ke Jadwal {{ $daysOfWeek[$selectedDay] }}</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Active Daily Menu Table -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-stone-200 flex items-center justify-between">
            <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2">
                <span>Daftar Menu Aktif Hari {{ $daysOfWeek[$selectedDay] }}</span>
                <span class="px-2 py-0.5 bg-amber-100 text-amber-800 text-[11px] rounded-full font-bold">{{ $dailyMenus->count() }} Menu</span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-stone-500 font-semibold border-b border-stone-200">
                    <tr>
                        <th class="p-4">Makanan</th>
                        <th class="p-4">Kategori & Harga</th>
                        <th class="p-4">Badge</th>
                        <th class="p-4">Kuota / Terjual</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($dailyMenus as $menu)
                        <tr class="hover:bg-stone-50/80 transition-colors">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $menu->foodItem->image_url ?? 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=150' }}" 
                                         class="w-12 h-12 rounded-xl object-cover shrink-0">
                                    <div>
                                        <h4 class="font-bold text-stone-900 text-xs">{{ $menu->foodItem->name }}</h4>
                                        <span class="text-[11px] text-stone-400">{{ $menu->foodItem->portion_info }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="font-semibold text-stone-800 block">{{ $menu->foodItem->category->name ?? '-' }}</span>
                                <span class="text-amber-700 font-bold">Rp {{ number_format($menu->foodItem->price, 0, ',', '.') }}</span>
                            </td>
                            <td class="p-4">
                                @if ($menu->badge_label)
                                    <span class="px-2 py-0.5 bg-amber-100 text-amber-800 rounded font-semibold text-[11px]">
                                        {{ $menu->badge_label }}
                                    </span>
                                @else
                                    <span class="text-stone-300">-</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <form action="{{ route('admin.daily-menus.update', $menu) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quota" value="{{ $menu->quota }}" min="1" class="w-16 px-2 py-1 border border-stone-300 rounded text-center text-xs font-bold">
                                    <span class="text-stone-400">/ Terjual {{ $menu->ordered_count }}</span>
                                    <button type="submit" class="p-1 text-stone-500 hover:text-amber-600" title="Simpan Perubahan Kuota">
                                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="p-4">
                                <form action="{{ route('admin.daily-menus.update', $menu) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="quota" value="{{ $menu->quota }}">
                                    <input type="hidden" name="badge_label" value="{{ $menu->badge_label }}">
                                    @if ($menu->is_available)
                                        <button type="submit" class="px-2.5 py-1 bg-emerald-100 text-emerald-800 border border-emerald-300 rounded-full font-bold text-[10px] hover:bg-emerald-200">
                                            Aktif Dijual
                                        </button>
                                    @else
                                        <input type="hidden" name="is_available" value="1">
                                        <button type="submit" class="px-2.5 py-1 bg-rose-100 text-rose-800 border border-rose-300 rounded-full font-bold text-[10px] hover:bg-rose-200">
                                            Dinonaktifkan
                                        </button>
                                    @endif
                                </form>
                            </td>
                            <td class="p-4 text-right">
                                <form action="{{ route('admin.daily-menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu ini dari hari {{ $daysOfWeek[$selectedDay] }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer" title="Hapus dari jadwal hari ini">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-stone-400">
                                Belum ada menu untuk hari {{ $daysOfWeek[$selectedDay] }}. Gunakan form di atas untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

