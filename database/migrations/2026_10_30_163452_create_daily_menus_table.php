<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('daily_menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_item_id')->constrained()->cascadeOnDelete();
            $table->string('day_of_week')->nullable(); // 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'
            $table->date('specific_date')->nullable(); // For special dates override
            $table->integer('quota')->default(50);
            $table->integer('ordered_count')->default(0);
            $table->boolean('is_available')->default(true);
            $table->string('badge_label')->nullable(); // e.g. "Spesial Hari Ini", "Menu Favorit", "Promo Jumat"
            $table->timestamps();

            $table->index(['day_of_week', 'is_available']);
            $table->index(['specific_date', 'is_available']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_menus');
    }
};
