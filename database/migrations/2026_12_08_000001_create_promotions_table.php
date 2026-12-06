<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $t) {
            $t->id();
            $t->string('code', 30)->unique();                 // mã khách nhập, luôn viết hoa
            $t->string('description')->nullable();
            $t->string('type', 10);                           // percent | fixed
            $t->unsignedInteger('value');                     // % (1-100) hoặc số tiền (đ)
            $t->unsignedInteger('max_discount')->nullable();  // trần giảm tối đa (chỉ cho loại %)
            $t->unsignedInteger('min_order')->nullable();     // giá trị đơn tối thiểu để áp mã
            $t->unsignedInteger('usage_limit')->nullable();   // tổng số lượt dùng, null = không giới hạn
            $t->date('starts_at')->nullable();
            $t->date('ends_at')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::table('bookings', function (Blueprint $t) {
            $t->foreignId('promotion_id')->nullable()->after('total_price')->constrained('promotions')->nullOnDelete();
            $t->unsignedInteger('discount_amount')->default(0)->after('promotion_id');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $t) => $t->dropConstrainedForeignId('promotion_id'));
        Schema::table('bookings', fn (Blueprint $t) => $t->dropColumn('discount_amount'));
        Schema::dropIfExists('promotions');
    }
};
