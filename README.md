# CineBook

CineBook là ứng dụng web đặt vé xem phim xây dựng bằng Laravel. Dự án phục vụ việc quản lý phim, suất chiếu, rạp/phòng chiếu, đặt ghế, thanh toán ghi nhận thủ công và quản lý khuyến mãi.

## Phạm vi và chức năng

- Khách hàng đăng ký, đăng nhập, tìm phim, xem rạp và suất chiếu, chọn ghế, tạo booking, chọn cách thanh toán, dùng mã khuyến mãi, xem lịch sử booking và đánh giá phim.
- Quản trị viên quản lý phim, thể loại, rạp, phòng, suất chiếu, khuyến mãi, booking, khách hàng, tài khoản quản trị và đánh giá; xác nhận hoặc thu hồi xác nhận thanh toán.
- Booking giữ ghế có thời hạn. Hủy hoặc hết hạn sẽ giải phóng ghế nhưng giữ lại lịch sử và thông tin snapshot.
- Thanh toán trong dự án là luồng ghi nhận/xác nhận thủ công, không tích hợp cổng thanh toán.
- Khi database chưa có phim, `DatabaseSeeder` tạo ba phim demo tiếng Việt (Mai, Lật Mặt 7: Một Điều Ước, Đào, Phở và Piano) cùng suất chiếu demo. Seeder không ghi đè dữ liệu phim đã có.
- Poster demo của Mai và Lật Mặt 7 lấy từ trang phim của [Lotte Cinema](https://www.lottecinemavn.com/LCHS/Contents/Movie/Movie-Detail-View.aspx?movie=11323) và [Lotte Cinema](https://www.lottecinemavn.com/LCHS/Contents/Movie/Movie-Detail-View.aspx?movie=11399). Phim thiếu poster dùng artwork CineBook theo thể loại; ảnh tải lỗi sẽ tự chuyển sang artwork này. Poster người quản trị tải lên được lưu trong Laravel Storage.

## Công nghệ

- PHP 8.3 trở lên, Laravel 13.
- MySQL cho môi trường chạy ứng dụng; Eloquent ORM và Laravel Migrations.
- Blade, Tailwind CSS, Alpine.js và Vite.
- PHPUnit cho kiểm thử; cấu hình test dùng SQLite trong bộ nhớ.
- Giao diện mặc định tiếng Việt (`APP_LOCALE=vi`) và dark cinema theme.

## Cấu trúc chính

```text
app/                 Models, Controllers, Middleware, Requests, Rules
database/migrations/ Lược đồ và các thay đổi database
database/seeders/    Dữ liệu khởi tạo
resources/views/     Giao diện Blade người dùng và quản trị
routes/              Routes web, auth và console
tests/               Feature và unit tests
```

## Yêu cầu

- PHP 8.3+ với các extension Laravel cần thiết (PDO MySQL, Mbstring, OpenSSL, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo).
- Composer, Node.js/npm và MySQL.
- Trên Windows có thể dùng Laragon với PHP 8.3+, MySQL và Node.js đã cài.

## Cài đặt

Từ thư mục dự án:

```bash
composer install
copy .env.example .env
php artisan key:generate
npm install
npm run build
```

Trong PowerShell có thể dùng `Copy-Item .env.example .env` thay cho lệnh `copy`.

Tạo database MySQL rỗng, ví dụ `cinema`, rồi chỉnh `.env`:

```dotenv
APP_NAME=CineBook
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cinema
DB_USERNAME=root
DB_PASSWORD=
```

Điều chỉnh thông tin kết nối theo MySQL trên máy của bạn. Không dùng `APP_DEBUG=true` trên môi trường public.

Khởi tạo schema và dữ liệu:

```bash
php artisan migrate --seed
php artisan storage:link
```

Seeder hiện tạo tài khoản quản trị `admin@cinema.test` (mật khẩu `admin1234`) và khách hàng `user@cinema.test` (mật khẩu `user1234`). Đây là thông tin mẫu có trong `DatabaseSeeder`; chỉ dùng môi trường local/demo và hãy đổi mật khẩu nếu triển khai ở nơi có người khác truy cập.

## Chạy với Laragon

Khởi động Apache/Nginx và MySQL trong Laragon, đặt repository trong thư mục `www`, cấu hình `.env`, chạy các lệnh cài đặt/migrate ở trên. Có thể truy cập qua Virtual Host Laragon nếu đã bật Auto Virtual Hosts. Để chạy nhanh độc lập, dùng:

```bash
php artisan serve
```

Sau đó mở URL được Artisan in ra (mặc định `http://127.0.0.1:8000`). Nếu thay đổi CSS/JS, chạy lại `npm run build` hoặc dùng `npm run dev` khi phát triển.

## Sử dụng

1. Khách hàng đăng ký hoặc đăng nhập, chọn phim và suất chiếu còn trong tương lai.
2. Chọn ghế còn trống, tạo booking và chọn chuyển khoản hoặc thanh toán tại quầy.
3. Có thể nhập mã khuyến mãi trước khi booking hết hạn; trạng thái thanh toán được quản trị viên ghi nhận trong trang quản trị.
4. Quản trị viên đăng nhập bằng tài khoản Seeder, mở `/admin` để quản lý dữ liệu và xác nhận thanh toán.

## Kiểm thử

```bash
php artisan test
```

Bộ test dùng SQLite `:memory:` theo `phpunit.xml`, không cần thay đổi database MySQL local. Có thể kiểm tra thêm:

```bash
php artisan route:list
php artisan migrate:status
```

`migrate:status` dùng cấu hình database trong `.env`; hãy đảm bảo MySQL đang chạy trước khi dùng lệnh này.
