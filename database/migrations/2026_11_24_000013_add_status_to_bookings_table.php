<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'cancelled'])->default('pending')->after('end_time');
            $table->string('invoice_code', 20)->nullable()->after('status');
            $table->foreignId('transaction_id')->nullable()->constrained('transactions')->nullOnDelete()->after('invoice_code');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['status', 'invoice_code', 'transaction_id']);
        });
    }
};
