
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->enum('booking_status', [
                'pending',
                'confirmed',
                'checked_in',
                'completed',
                'cancelled',
                'no_show'
            ])->default('pending')->change();
        });
    }

    public function down(): void
    {
        DB::table('reservations')
            ->where('booking_status', 'no_show')
            ->update(['booking_status' => 'cancelled']);

        Schema::table('reservations', function (Blueprint $table) {
            $table->enum('booking_status', [
                'pending',
                'confirmed',
                'checked_in',
                'completed',
                'cancelled'
            ])->default('pending')->change();
        });
    }
};
