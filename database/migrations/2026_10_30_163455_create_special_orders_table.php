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
        Schema::create('special_orders', function (Blueprint $table) {
            $table->id();
            $table->string('special_order_number')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->text('delivery_address');
            $table->string('event_type'); // 'Tumpengan & Syukuran', 'Katering Kantor / Rapat', 'Pernikahan / Hajatan', 'Menu Diet / Khusus', 'Lainnya'
            $table->date('event_date');
            $table->string('event_time')->default('11:00');
            $table->integer('portion_count'); // Jumlah porsi/pax
            $table->decimal('budget_estimate', 12, 2)->nullable();
            $table->text('menu_request'); // Rincian menu makanan yang diminta
            $table->text('dietary_notes')->nullable(); // Alergi, level pedas, pantangan
            $table->text('additional_notes')->nullable(); // Catatan tambahan
            $table->string('status')->default('pending'); // 'pending', 'reviewed', 'approved', 'rejected', 'completed'
            $table->decimal('admin_price_quote', 12, 2)->nullable(); // Penawaran harga dari admin
            $table->text('admin_response')->nullable(); // Catatan balasan admin untuk pelanggan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('special_orders');
    }
};
