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
        Schema::table('bookings', function (Blueprint $table) {
            // Menambahkan kolom-kolom baru secara aman tanpa merusak kolom lama
            $table->string('destination_name')->nullable()->after('tour_guide_id');
            $table->integer('participants')->default(1)->after('total_days');
            $table->string('pickup_location')->nullable()->after('participants');
            $table->string('payment_method')->nullable()->after('total_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Antisipasi jika migration di-rollback
            $table->dropColumn(['destination_name', 'participants', 'pickup_location', 'pickup_time', 'payment_method']);
        });
    }
};