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
            // Menghapus kolom pickup_time
            $table->dropColumn('pickup_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Mengembalikan kolom pickup_time jika migration di-rollback
            // Diletakkan setelah kolom 'pickup_location' agar posisinya kembali seperti semula
            $table->time('pickup_time')->nullable()->after('pickup_location');
        });
    }
};