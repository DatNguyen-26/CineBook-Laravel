<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Xác định nút "Quay lại" cho từng trang: đường dẫn dự phòng (trang cha) và có dùng lịch sử trình duyệt hay không.
class BackLink
{
    // Trang chủ không cần nút quay lại
    private const HIDDEN = ['home', 'admin.home'];

    // Trang luôn quay về trang cha cố định, không dùng lịch sử trình duyệt
    // (trang đến sau khi gửi form: quay lại bằng lịch sử sẽ về lại form vừa gửi)
    private const STRICT = ['bookings.payment'];

    /** @return array{url: string, strict: bool}|null */
    public static function resolve(?Request $request = null): ?array
    {
        $request ??= request();
        $name = $request->route()?->getName();

        if (! $name || in_array($name, self::HIDDEN, true)) {
            return null;
        }

        $url = route('home');
        $strict = in_array($name, self::STRICT, true);

        if (str_starts_with($name, 'admin.')) {
            $url = route('admin.home');

            // admin.<tài nguyên>.(index|create|edit|show)
            if (preg_match('/^admin\.([a-z]+)\.(index|create|edit|show)$/', $name, $m)) {
                if ($m[2] === 'index') {
                    $strict = true;               // danh sách -> bảng điều khiển
                } else {
                    $url = Route::has("admin.{$m[1]}.index") ? route("admin.{$m[1]}.index") : $url;
                    $strict = $m[2] !== 'show';   // form -> danh sách; trang chi tiết dùng lịch sử
                }
            }

            return ['url' => $url, 'strict' => $strict];
        }

        $url = match ($name) {
            'bookings.create' => route('movies.show', $request->route('showtime')->movie_id),
            'bookings.payment' => route('bookings.index'),
            default => $url,
        };

        return ['url' => $url, 'strict' => $strict];
    }
}
