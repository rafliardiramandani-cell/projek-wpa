<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyMenu extends Model
{
    use HasFactory;

    protected $fillable = [
        'food_item_id',
        'day_of_week',
        'specific_date',
        'quota',
        'ordered_count',
        'is_available',
        'badge_label',
    ];

    protected function casts(): array
    {
        return [
            'specific_date' => 'date',
            'quota' => 'integer',
            'ordered_count' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function foodItem(): BelongsTo
    {
        return $this->belongsTo(FoodItem::class);
    }

    public function getRemainingQuotaAttribute(): int
    {
        return max(0, $this->quota - $this->ordered_count);
    }

    public static function getDayNameInIndonesian(string $day): string
    {
        $days = [
            'monday' => 'Senin',
            'tuesday' => 'Selasa',
            'wednesday' => 'Rabu',
            'thursday' => 'Kamis',
            'friday' => 'Jumat',
            'saturday' => 'Sabtu',
            'sunday' => 'Minggu',
        ];

        return $days[strtolower($day)] ?? ucfirst($day);
    }
}
