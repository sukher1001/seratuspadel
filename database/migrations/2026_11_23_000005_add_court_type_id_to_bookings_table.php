<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('court_type_id')
                ->nullable()
                ->after('id')
                ->constrained('court_types')
                ->nullOnDelete();
        });

        // Booking lama (sebelum ada lapangan) diarahkan ke jenis lapangan pertama.
        $firstCourt = DB::table('court_types')->orderBy('id')->value('id');
        if ($firstCourt) {
            DB::table('bookings')->whereNull('court_type_id')->update(['court_type_id' => $firstCourt]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('court_type_id');
        });
    }
};
