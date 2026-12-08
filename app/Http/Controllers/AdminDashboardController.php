<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Category;
use App\Models\DailyMenu;
use App\Models\FoodItem;
use App\Models\Order;
use App\Models\SpecialOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Dashboard Overview
     */
    public function index(): View
    {
        $todayEnglish = strtolower(now()->format('l'));
        
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue' => (float) Order::where('status', '!=', 'cancelled')->sum('total_amount'),
            'special_orders_pending' => SpecialOrder::where('status', 'pending')->count(),
            'daily_menus_today_count' => DailyMenu::where('day_of_week', $todayEnglish)->count(),
            'unread_notifications' => AppNotification::where('is_read', false)->count(),
        ];

        $todayDailyMenus = DailyMenu::with('foodItem.category')
            ->where('day_of_week', $todayEnglish)
            ->get();

        $recentOrders = Order::with('items')->latest()->take(5)->get();
        $recentSpecialOrders = SpecialOrder::latest()->take(5)->get();
        $recentNotifications = AppNotification::latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'stats',
            'todayDailyMenus',
            'recentOrders',
            'recentSpecialOrders',
            'recentNotifications',
            'todayEnglish'
        ));
    }

    /**
     * Kelola Menu Harian (Senin - Minggu)
     */
    public function dailyMenus(Request $request): View
    {
        $selectedDay = $request->query('day', strtolower(now()->format('l')));
        if (!in_array($selectedDay, ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])) {
            $selectedDay = 'monday';
        }

        $dailyMenus = DailyMenu::with('foodItem.category')
            ->where('day_of_week', $selectedDay)
            ->latest()
            ->get();

        $allFoodItems = FoodItem::where('is_active', true)->orderBy('name')->get();
        $categories = Category::all();

        return view('admin.daily-menus', compact('dailyMenus', 'allFoodItems', 'categories', 'selectedDay'));
    }

    /**
     * Tambah Menu ke Hari Tertentu
     */
    public function storeDailyMenu(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'food_item_id' => 'required|exists:food_items,id',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'quota' => 'required|integer|min:1',
            'badge_label' => 'nullable|string|max:50',
        ]);

        $exists = DailyMenu::where('food_item_id', $validated['food_item_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->first();

        if ($exists) {
            $exists->update([
                'quota' => $validated['quota'],
                'badge_label' => $validated['badge_label'],
                'is_available' => true,
            ]);
            return redirect()->back()->with('success', 'Menu harian berhasil diperbarui.');
        }

        DailyMenu::create([
            'food_item_id' => $validated['food_item_id'],
            'day_of_week' => $validated['day_of_week'],
            'quota' => $validated['quota'],
            'badge_label' => $validated['badge_label'] ?? null,
            'is_available' => true,
        ]);

        return redirect()->back()->with('success', 'Menu makanan berhasil ditambahkan ke jadwal harian.');
    }

    /**
     * Update Kuota / Status Ketersediaan Menu Harian
     */
    public function updateDailyMenu(Request $request, DailyMenu $dailyMenu): RedirectResponse
    {
        $validated = $request->validate([
            'quota' => 'required|integer|min:1',
            'is_available' => 'nullable|boolean',
            'badge_label' => 'nullable|string|max:50',
        ]);

        $dailyMenu->update([
            'quota' => $validated['quota'],
            'is_available' => $request->has('is_available'),
            'badge_label' => $validated['badge_label'],
        ]);

        return redirect()->back()->with('success', 'Pengaturan menu harian berhasil diupdate.');
    }

    /**
     * Hapus Menu dari Jadwal Hari
     */
    public function destroyDailyMenu(DailyMenu $dailyMenu): RedirectResponse
    {
        $dailyMenu->delete();
        return redirect()->back()->with('success', 'Menu berhasil dihapus dari jadwal hari tersebut.');
    }

    /**
     * Daftar Pesanan Masuk (Reguler)
     */
    public function orders(Request $request): View
    {
        $status = $request->query('status');
        $query = Order::with('items')->latest();

        if ($status && in_array($status, ['pending', 'confirmed', 'cooking', 'delivering', 'completed', 'cancelled'])) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(15);
        $counts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'cooking' => Order::where('status', 'cooking')->count(),
            'delivering' => Order::where('status', 'delivering')->count(),
            'completed' => Order::where('status', 'completed')->count(),
        ];

        return view('admin.orders', compact('orders', 'counts', 'status'));
    }

    /**
     * Update Status Pesanan Reguler
     */
    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cooking,delivering,completed,cancelled',
        ]);

        $order->update(['status' => $validated['status']]);

        // Buat notifikasi riwayat status
        AppNotification::create([
            'user_id' => $order->user_id,
            'type' => 'order_status',
            'title' => 'Update Status Pesanan #' . $order->order_number,
            'message' => 'Pesanan sekarang berstatus: ' . $order->status_label,
            'action_url' => '/tracking?number=' . $order->order_number,
            'order_id' => $order->id,
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Status pesanan #' . $order->order_number . ' diubah menjadi ' . $order->status_label);
    }

    /**
     * Kelola Bagian Pesanan Khusus (Custom Catering / Event)
     */
    public function specialOrders(Request $request): View
    {
        $status = $request->query('status');
        $query = SpecialOrder::latest();

        if ($status && in_array($status, ['pending', 'reviewed', 'approved', 'rejected', 'completed'])) {
            $query->where('status', $status);
        }

        $specialOrders = $query->paginate(15);
        $counts = [
            'all' => SpecialOrder::count(),
            'pending' => SpecialOrder::where('status', 'pending')->count(),
            'approved' => SpecialOrder::where('status', 'approved')->count(),
        ];

        return view('admin.special-orders', compact('specialOrders', 'counts', 'status'));
    }

    /**
     * Berikan Penawaran Harga & Respon untuk Pesanan Khusus
     */
    public function updateSpecialOrder(Request $request, SpecialOrder $specialOrder): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,reviewed,approved,rejected,completed',
            'admin_price_quote' => 'nullable|numeric|min:0',
            'admin_response' => 'nullable|string',
        ]);

        $specialOrder->update($validated);

        // Buat notifikasi
        AppNotification::create([
            'user_id' => $specialOrder->user_id,
            'type' => 'special_order_status',
            'title' => 'Tanggapan Pesanan Khusus #' . $specialOrder->special_order_number,
            'message' => 'Admin telah merespon pesanan khusus Anda. Status: ' . ucfirst($specialOrder->status),
            'action_url' => '/tracking?number=' . $specialOrder->special_order_number,
            'special_order_id' => $specialOrder->id,
            'is_read' => false,
        ]);

        return redirect()->back()->with('success', 'Pesanan khusus #' . $specialOrder->special_order_number . ' berhasil diupdate.');
    }

    /**
     * Pusat Notifikasi
     */
    public function notifications(): View
    {
        $notifications = AppNotification::with(['order', 'specialOrder'])->latest()->paginate(20);
        return view('admin.notifications', compact('notifications'));
    }

    /**
     * Tandai Notifikasi Dibaca
     */
    public function markNotificationRead(AppNotification $notification): RedirectResponse
    {
        $notification->update(['is_read' => true]);
        if ($notification->action_url) {
            return redirect($notification->action_url);
        }
        return redirect()->back();
    }

    /**
     * Tandai Semua Notifikasi Dibaca
     */
    public function markAllNotificationsRead(): RedirectResponse
    {
        AppNotification::where('is_read', false)->update(['is_read' => true]);
        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }
}
