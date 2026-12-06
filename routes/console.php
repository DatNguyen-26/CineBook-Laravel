<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Tự trả ghế của đơn hết hạn giữ chỗ (cần chạy `php artisan schedule:work` hoặc cron).
// Dù không chạy scheduler, ghế vẫn được trả lại khi có người mở trang đặt vé / lịch sử vé.
Schedule::command('bookings:release-expired')->everyFiveMinutes();
