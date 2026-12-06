<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('genres', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });

        Schema::create('movies', function (Blueprint $t) {
            $t->id();
            $t->foreignId('genre_id')->constrained()->cascadeOnDelete();
            $t->string('title', 150);
            $t->text('description')->nullable();
            $t->unsignedSmallInteger('duration');          // phút
            $t->string('poster')->nullable();
            $t->date('release_date')->nullable();
            $t->softDeletes();                              // Soft Delete (điểm cộng)
            $t->timestamps();
        });

        Schema::create('showtimes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $t->string('room', 50);
            $t->dateTime('start_time');
            $t->unsignedInteger('price');
            $t->timestamps();
        });

        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('showtime_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('total_price');
            $t->timestamps();
        });

        Schema::create('booking_seats', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $t->foreignId('showtime_id')->constrained()->cascadeOnDelete();
            $t->string('seat_code', 4);
            $t->timestamps();
            $t->unique(['showtime_id', 'seat_code']);       // chặn đặt trùng ghế
        });
    }

    public function down(): void
    {
        foreach (['booking_seats', 'bookings', 'showtimes', 'movies', 'genres'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
