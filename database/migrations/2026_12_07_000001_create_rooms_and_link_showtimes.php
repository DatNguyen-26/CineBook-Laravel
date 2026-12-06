<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $t) {
            $t->id();
            $t->string('name', 50)->unique();
            $t->unsignedTinyInteger('seat_rows')->default(5);       // số hàng ghế (A, B, C...)
            $t->unsignedTinyInteger('seats_per_row')->default(8);   // số ghế mỗi hàng
            $t->timestamps();
        });

        Schema::table('showtimes', function (Blueprint $t) {
            $t->foreignId('room_id')->nullable()->after('movie_id')->constrained('rooms')->restrictOnDelete();
        });

        // Chuyển dữ liệu cũ: mỗi tên phòng (chữ) -> 1 dòng trong bảng rooms
        foreach (DB::table('showtimes')->distinct()->pluck('room') as $name) {
            if (! $name) {
                continue;
            }
            $id = DB::table('rooms')->insertGetId([
                'name' => $name, 'seat_rows' => 5, 'seats_per_row' => 8,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('showtimes')->where('room', $name)->update(['room_id' => $id]);
        }

        Schema::table('showtimes', fn (Blueprint $t) => $t->dropColumn('room'));
    }

    public function down(): void
    {
        Schema::table('showtimes', fn (Blueprint $t) => $t->string('room', 50)->default('Phòng 1')->after('movie_id'));
        foreach (DB::table('rooms')->get() as $r) {
            DB::table('showtimes')->where('room_id', $r->id)->update(['room' => $r->name]);
        }
        Schema::table('showtimes', fn (Blueprint $t) => $t->dropConstrainedForeignId('room_id'));
        Schema::dropIfExists('rooms');
    }
};
