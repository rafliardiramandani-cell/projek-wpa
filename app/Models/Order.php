<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    /**
     * Slot jam pengantaran yang tersedia untuk pesanan reguler.
     *
     * @var list<string>
     */
    public const DELIVERY_TIME_SLOTS = [
        'Pagi (08:00 - 09:30)',
        'Siang (11:30 - 13:00)',
        'Sore (16:30 - 18:00)',
    ];

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'delivery_address',
        'delivery_date',
        'delivery_time_slot',
        'payment_method',
        'subtotal',
        'delivery_fee',
        'total_amount',
        'customer_notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'delivery_date' => 'date',
            'subtotal' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    /**
     * Catat notifikasi untuk pelanggan setiap kali admin mengubah status pesanan.
     * Pemanggilan dari Filament, form edit, maupun controller mana pun otomatis tercakup.
     */
    protected static function booted(): void
    {
        static::updated(function (Order $order): void {
            if (! $order->wasChanged('status')) {
                return;
            }

            // Kembalikan kuota menu harian jika pesanan dibatalkan
            if ($order->status === 'cancelled' && $order->getOriginal('status') !== 'cancelled') {
                $deliveryDay = strtolower($order->delivery_date->format('l'));
                foreach ($order->items as $item) {
                    $dailyMenu = DailyMenu::where('food_item_id', $item->food_item_id)
                        ->where('day_of_week', $deliveryDay)
                        ->first();

                    if ($dailyMenu && $dailyMenu->ordered_count >= $item->quantity) {
                        $dailyMenu->decrement('ordered_count', $item->quantity);
                    }
                }
            }

            // Kirim notifikasi ke pelanggan terdaftar
            if ($order->user_id !== null) {
                AppNotification::create([
                    'user_id' => $order->user_id,
                    'type' => 'order_status',
                    'title' => 'Update Status Pesanan #' . $order->order_number,
                    'message' => 'Pesanan sekarang berstatus: ' . $order->status_label,
                    'action_url' => route('tracking', ['number' => $order->order_number]),
                    'order_id' => $order->id,
                    'is_read' => false,
                ]);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp '.number_format((float) $this->total_amount, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Konfirmasi',
            'confirmed' => 'Dikonfirmasi',
            'cooking' => 'Sedang Dimasak',
            'delivering' => 'Dalam Pengantaran',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-100 text-amber-800 border-amber-300',
            'confirmed' => 'bg-blue-100 text-blue-800 border-blue-300',
            'cooking' => 'bg-orange-100 text-orange-800 border-orange-300',
            'delivering' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
            'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'cancelled' => 'bg-rose-100 text-rose-800 border-rose-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }
}
