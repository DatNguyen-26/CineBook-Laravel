<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $t) {
            $t->string('payment_method', 10)->nullable()->after('total_price');      // transfer | counter
            $t->string('payment_status', 10)->default('unpaid')->after('payment_method'); // unpaid | paid
            $t->timestamp('paid_at')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $t) => $t->dropColumn(['payment_method', 'payment_status', 'paid_at']));
    }
};
