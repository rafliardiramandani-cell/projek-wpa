<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpecialOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'special_order_number',
        'user_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'delivery_address',
        'event_type',
        'event_date',
        'event_time',
        'portion_count',
        'budget_estimate',
        'menu_request',
        'dietary_notes',
        'additional_notes',
        'status',
        'admin_price_quote',
        'admin_response',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'portion_count' => 'integer',
            'budget_estimate' => 'decimal:2',
            'admin_price_quote' => 'decimal:2',
        ];
    }

    /**
     * Catat notifikasi untuk pelanggan setiap kali admin memperbarui status,
     * penawaran harga, atau catatan balasan pesanan khusus.
     */
    protected static function booted(): void
    {
        static::updated(function (SpecialOrder $specialOrder): void {
            if ($specialOrder->user_id === null) {
                return;
            }

            $statusChanged = $specialOrder->wasChanged('status');
            $quoteChanged = $specialOrder->wasChanged(['admin_price_quote', 'admin_response']);

            if (! $statusChanged && ! $quoteChanged) {
                return;
            }

            $message = 'Admin telah memperbarui pesanan khusus Anda. Status: '.$specialOrder->status_label.'.';

            if ((float) $specialOrder->admin_price_quote > 0) {
                $message .= ' Penawaran harga: Rp '.number_format((float) $specialOrder->admin_price_quote, 0, ',', '.').'.';
            }

            AppNotification::create([
                'user_id' => $specialOrder->user_id,
                'type' => 'special_order_status',
                'title' => 'Tanggapan Pesanan Khusus #'.$specialOrder->special_order_number,
                'message' => $message,
                'action_url' => route('tracking', ['number' => $specialOrder->special_order_number]),
                'special_order_id' => $specialOrder->id,
                'is_read' => false,
            ]);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Peninjauan Admin',
            'reviewed' => 'Sedang Ditinjau Admin',
            'approved' => 'Disetujui & Diberi Penawaran',
            'rejected' => 'Tidak Dapat Diproses',
            'completed' => 'Pesanan Khusus Selesai',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-100 text-amber-800 border-amber-300',
            'reviewed' => 'bg-blue-100 text-blue-800 border-blue-300',
            'approved' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'rejected' => 'bg-rose-100 text-rose-800 border-rose-300',
            'completed' => 'bg-purple-100 text-purple-800 border-purple-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }
}
