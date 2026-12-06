<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['showtime_id']);
            $table->dropForeign(['promotion_id']);
            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('showtime_id')->references('id')->on('showtimes')->restrictOnDelete();
            $table->foreign('promotion_id')->references('id')->on('promotions')->restrictOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('customer_name_snapshot', 100)->nullable();
            $table->string('customer_email_snapshot')->nullable();
            $table->unsignedBigInteger('movie_id_snapshot')->nullable();
            $table->string('movie_title_snapshot', 150)->nullable();
            $table->string('cinema_name_snapshot', 120)->nullable();
            $table->string('room_name_snapshot', 50)->nullable();
            $table->dateTime('showtime_start_snapshot')->nullable();
            $table->unsignedInteger('ticket_price_snapshot')->nullable();
            $table->foreign('movie_id_snapshot')->references('id')->on('movies')->restrictOnDelete();
        });

        Schema::table('booking_seats', function (Blueprint $table) {
            $table->dropForeign(['booking_id']);
            $table->dropForeign(['showtime_id']);
            $table->dropUnique(['showtime_id', 'seat_code']);
            $table->foreign('booking_id')->references('id')->on('bookings')->restrictOnDelete();
            $table->foreign('showtime_id')->references('id')->on('showtimes')->restrictOnDelete();
            $table->unsignedTinyInteger('seat_claim_key')->nullable()->default(1);
            $table->unique(['showtime_id', 'seat_code', 'seat_claim_key'], 'booking_seats_active_claim_unique');
        });

        Schema::table('showtimes', function (Blueprint $table) {
            $table->dropForeign(['movie_id']);
            $table->foreign('movie_id')->references('id')->on('movies')->restrictOnDelete();
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['movie_id']);
            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('movie_id')->references('id')->on('movies')->restrictOnDelete();
        });

        DB::table('bookings')
            ->leftJoin('showtimes', 'showtimes.id', '=', 'bookings.showtime_id')
            ->leftJoin('movies', 'movies.id', '=', 'showtimes.movie_id')
            ->leftJoin('rooms', 'rooms.id', '=', 'showtimes.room_id')
            ->leftJoin('cinemas', 'cinemas.id', '=', 'rooms.cinema_id')
            ->select([
                'bookings.id', 'showtimes.movie_id', 'movies.title as movie_title', 'cinemas.name as cinema_name',
                'rooms.name as room_name', 'showtimes.start_time', 'showtimes.price',
                'users.name as customer_name', 'users.email as customer_email',
            ])
            ->leftJoin('users', 'users.id', '=', 'bookings.user_id')
            ->orderBy('bookings.id')
            ->chunk(200, function ($bookings): void {
                foreach ($bookings as $booking) {
                    DB::table('bookings')->where('id', $booking->id)->update([
                        'movie_title_snapshot' => $booking->movie_title,
                        'movie_id_snapshot' => $booking->movie_id,
                        'cinema_name_snapshot' => $booking->cinema_name,
                        'room_name_snapshot' => $booking->room_name,
                        'showtime_start_snapshot' => $booking->start_time,
                        'ticket_price_snapshot' => $booking->price,
                        'customer_name_snapshot' => $booking->customer_name,
                        'customer_email_snapshot' => $booking->customer_email,
                    ]);
                }
            });

        Schema::create('booking_payment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->restrictOnDelete();
            $table->foreignId('performed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('event_type', 20);
            $table->unsignedInteger('amount');
            $table->string('payment_method', 20)->nullable();
            $table->timestamp('recorded_at');
            $table->timestamps();
            $table->index(['booking_id', 'recorded_at']);
        });

        DB::table('bookings')->where('payment_status', 'paid')->orderBy('id')->chunk(200, function ($bookings): void {
            foreach ($bookings as $booking) {
                DB::table('booking_payment_events')->insert([
                    'booking_id' => $booking->id,
                    'event_type' => 'confirmed',
                    'amount' => $booking->total_price,
                    'payment_method' => $booking->payment_method,
                    'recorded_at' => $booking->paid_at ?? $booking->updated_at,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        if (DB::table('bookings')->exists() || DB::table('booking_payment_events')->exists()) {
            throw new RuntimeException('Rollback would discard booking history. Preserve the data and apply a forward migration instead.');
        }

        Schema::dropIfExists('booking_payment_events');

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['movie_id']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('movie_id')->references('id')->on('movies')->cascadeOnDelete();
        });

        Schema::table('showtimes', function (Blueprint $table) {
            $table->dropForeign(['movie_id']);
            $table->foreign('movie_id')->references('id')->on('movies')->cascadeOnDelete();
        });

        Schema::table('booking_seats', function (Blueprint $table) {
            if (DB::table('booking_seats')->select('showtime_id', 'seat_code')->groupBy('showtime_id', 'seat_code')->havingRaw('COUNT(*) > 1')->exists()) {
                throw new RuntimeException('Rollback cannot restore unique seats because released seats have since been booked again.');
            }
            $table->dropUnique('booking_seats_active_claim_unique');
            $table->dropForeign(['booking_id']);
            $table->dropForeign(['showtime_id']);
            $table->dropColumn('seat_claim_key');
            $table->foreign('booking_id')->references('id')->on('bookings')->cascadeOnDelete();
            $table->foreign('showtime_id')->references('id')->on('showtimes')->cascadeOnDelete();
            $table->unique(['showtime_id', 'seat_code']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['showtime_id']);
            $table->dropForeign(['promotion_id']);
            $table->dropForeign(['movie_id_snapshot']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('showtime_id')->references('id')->on('showtimes')->cascadeOnDelete();
            $table->foreign('promotion_id')->references('id')->on('promotions')->nullOnDelete();
            $table->dropColumn([
                'cancelled_at', 'customer_name_snapshot', 'customer_email_snapshot', 'movie_id_snapshot', 'movie_title_snapshot', 'cinema_name_snapshot', 'room_name_snapshot',
                'showtime_start_snapshot', 'ticket_price_snapshot',
            ]);
        });

        Schema::table('users', fn (Blueprint $table) => $table->dropSoftDeletes());
    }
};
