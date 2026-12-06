<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // 34 tỉnh/thành sau sắp xếp đơn vị hành chính 2025
    private array $cities = [
        'Hà Nội', 'TP. Hồ Chí Minh', 'Hải Phòng', 'Đà Nẵng', 'Cần Thơ', 'Huế', 'Cà Mau',
        'An Giang', 'Bắc Ninh', 'Cao Bằng', 'Đắk Lắk', 'Điện Biên', 'Đồng Nai', 'Đồng Tháp',
        'Gia Lai', 'Hà Tĩnh', 'Hưng Yên', 'Khánh Hòa', 'Lai Châu', 'Lạng Sơn', 'Lào Cai',
        'Lâm Đồng', 'Nghệ An', 'Ninh Bình', 'Phú Thọ', 'Quảng Ngãi', 'Quảng Ninh', 'Quảng Trị',
        'Sơn La', 'Tây Ninh', 'Thái Nguyên', 'Thanh Hóa', 'Tuyên Quang', 'Vĩnh Long',
    ];

    public function up(): void
    {
        Schema::create('cities', function (Blueprint $t) {
            $t->id();
            $t->string('name', 60)->unique();
            $t->timestamps();
        });

        foreach ($this->cities as $name) {
            DB::table('cities')->insert(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
        }

        Schema::create('cinemas', function (Blueprint $t) {
            $t->id();
            $t->string('brand', 20);                       // CGV | Lotte | Beta | Cinestar
            $t->string('name', 120);
            $t->foreignId('city_id')->constrained('cities')->restrictOnDelete();
            $t->string('address', 255);
            $t->decimal('latitude', 10, 7)->nullable();    // không bắt buộc, trống thì tìm theo địa chỉ
            $t->decimal('longitude', 10, 7)->nullable();
            $t->string('phone', 30)->nullable();
            $t->timestamps();
        });

        Schema::table('rooms', function (Blueprint $t) {
            $t->dropUnique('rooms_name_unique');            // tên phòng chỉ cần duy nhất trong 1 rạp
            $t->foreignId('cinema_id')->nullable()->after('id')->constrained('cinemas')->restrictOnDelete();
        });

        // Phòng cũ chưa thuộc rạp nào -> gán vào 1 rạp mặc định để web vẫn chạy
        if (DB::table('rooms')->exists()) {
            $cinemaId = DB::table('cinemas')->insertGetId([
                'brand' => 'CGV',
                'name' => 'CGV Vincom Center Landmark 81',
                'city_id' => DB::table('cities')->where('name', 'TP. Hồ Chí Minh')->value('id'),
                'address' => '720A Điện Biên Phủ, Phường 22, Quận Bình Thạnh, TP. Hồ Chí Minh',
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('rooms')->update(['cinema_id' => $cinemaId]);
        }

        Schema::table('rooms', function (Blueprint $t) {
            $t->unique(['cinema_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $t) {
            $t->dropUnique(['cinema_id', 'name']);
            $t->dropConstrainedForeignId('cinema_id');
            $t->unique('name');
        });
        Schema::dropIfExists('cinemas');
        Schema::dropIfExists('cities');
    }
};
