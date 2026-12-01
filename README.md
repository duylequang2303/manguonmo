# ShopOnline (Laravel)

Website bán hàng đơn giản: sản phẩm, giỏ hàng, đặt hàng, tài khoản Khách hàng / Quản trị viên.
Dự án đã được chuyển từ MVC PHP tự viết sang **Laravel 12** (Blade, Eloquent, Migration, Seeder).

## Nghiệp vụ chính

| Chức năng | Quy tắc |
|---|---|
| Tồn kho | Không thêm quá số lượng còn trong kho; số lượng trong giỏ tự giảm theo tồn kho; sản phẩm hết hàng/ngừng bán bị loại khỏi giỏ |
| Đặt hàng | Khóa sản phẩm trong transaction, kiểm tra lại tồn kho và giá tại thời điểm đặt, sau đó trừ kho |
| Hủy đơn | Khách chỉ hủy được đơn đang "Chờ xử lý"; số lượng được hoàn lại kho |
| Trạng thái đơn | `pending → confirmed → shipping → completed`, được phép `cancelled` ở bước chờ xử lý hoặc đã xác nhận; các bước nhảy khác bị chặn |
| Phí vận chuyển | 30.000 đ, miễn phí cho đơn từ 1.000.000 đ |
| Thanh toán | COD hoặc chuyển khoản ngân hàng |
| Quản trị | Không xóa được loại đang có sản phẩm và sản phẩm đã nằm trong đơn hàng (chỉ ẩn) |

## Yêu cầu

- PHP >= 8.2 (khuyến nghị dùng PHP của XAMPP: `/opt/lampp/bin/php`)
- Composer

## Cài đặt

```bash
composer install
cp .env.example .env        # nếu chưa có .env
php artisan key:generate
php artisan migrate --seed  # tạo bảng + dữ liệu mẫu
php artisan storage:link    # để hiển thị ảnh sản phẩm đã upload
```

## Chạy

```bash
php artisan serve
```

Mở http://127.0.0.1:8000

Nếu chạy bằng XAMPP/Apache, trỏ trình duyệt vào thư mục `public/` của dự án
(ví dụ http://localhost/manguonmo/repo/public).

## Tài khoản demo

| Vai trò    | Email                | Mật khẩu |
|------------|----------------------|----------|
| Quản trị   | admin@shop.local     | password |
| Khách hàng | customer@shop.local  | password |

## Cấu hình cơ sở dữ liệu

Mặc định dùng SQLite (`database/database.sqlite`) để chạy ngay không cần cấu hình.
Để dùng MySQL của XAMPP, sửa `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shop_online
DB_USERNAME=root
DB_PASSWORD=
```

Sau đó tạo database `shop_online` rồi chạy lại `php artisan migrate --seed`.

## Cấu trúc chính

| Thành phần | Đường dẫn |
|---|---|
| Routes | `routes/web.php` |
| Controllers (storefront) | `app/Http/Controllers` |
| Controllers (quản trị) | `app/Http/Controllers/Admin` |
| Models | `app/Models` (User, Category, Product, Order, OrderItem) |
| Giỏ hàng (session) | `app/Services/Cart.php` |
| Middleware quyền admin | `app/Http/Middleware/EnsureUserIsAdmin.php` |
| Views (Blade) | `resources/views` |
| Migrations / Seeder | `database/migrations`, `database/seeders` |
| CSS/JS/Bootstrap | `public/assets` |
| Ảnh sản phẩm upload | `storage/app/public/products` |
