<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Các cột room_id / cinema_id được thêm ở migration cũ dưới dạng nullable (để chuyển dữ liệu cũ).
// Nghiệp vụ luôn cần chúng, nên siết lại thành NOT NULL cho đúng toàn vẹn dữ liệu.
return new class extends Migration {
    public function up(): void
    {
        if (DB::table('showtimes')->whereNull('room_id')->exists()
            || DB::table('rooms')->whereNull('cinema_id')->exists()) {
            throw new RuntimeException('Còn suất chiếu chưa có phòng hoặc phòng chưa thuộc rạp. Hãy gán dữ liệu trước khi migrate.');
        }

        Schema::table('showtimes', function (Blueprint $t) {
            $t->unsignedBigInteger('room_id')->nullable(false)->change();
        });

        Schema::table('rooms', function (Blueprint $t) {
            $t->unsignedBigInteger('cinema_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('showtimes', function (Blueprint $t) {
            $t->unsignedBigInteger('room_id')->nullable()->change();
        });

        Schema::table('rooms', function (Blueprint $t) {
            $t->unsignedBigInteger('cinema_id')->nullable()->change();
        });
    }
};
