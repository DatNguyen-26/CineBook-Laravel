<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;

class ReleaseExpiredBookings extends Command
{
    protected $signature = 'bookings:release-expired';

    protected $description = 'Hủy các đơn đặt vé chưa thanh toán đã quá hạn giữ ghế';

    public function handle(): int
    {
        $this->info('Đã giải phóng '.Booking::releaseExpired().' đơn hết hạn.');

        return self::SUCCESS;
    }
}
