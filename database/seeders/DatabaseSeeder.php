<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Quản trị viên',
            'email' => 'admin@shop.local',
            'password' => 'password',
            'phone' => '0900000000',
            'address' => 'Hà Nội',
            'role' => User::ROLE_ADMIN,
        ]);

        $customer = User::create([
            'name' => 'Nguyễn Văn An',
            'email' => 'customer@shop.local',
            'password' => 'password',
            'phone' => '0911111111',
            'address' => '12 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $customer2 = User::create([
            'name' => 'Trần Minh Anh',
            'email' => 'minhanh@shop.local',
            'password' => 'password',
            'phone' => '0987654321',
            'address' => '45 Trần Phú, Hải Châu, Đà Nẵng',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $categories = collect([
            ['name' => 'Điện thoại', 'slug' => 'dien-thoai'],
            ['name' => 'Laptop', 'slug' => 'laptop'],
            ['name' => 'Phụ kiện', 'slug' => 'phu-kien'],
        ])->map(fn (array $category) => Category::create($category + ['status' => true]));

        $productData = [
            [0, 'Điện thoại Galaxy A55 5G', 'Màn hình Super AMOLED 6.6 inch 120Hz, camera 50MP chống rung quang học, pin 5000mAh sạc nhanh 25W. Phù hợp học tập và giải trí hằng ngày.', 8990000, 25, 'products/dien-thoai-galaxy-a55.jpg'],
            [0, 'iPhone 13 128GB', 'Chip A15 Bionic, màn hình 6.1 inch, camera kép 12MP, pin dùng thoải mái cả ngày. Máy nguyên seal, bảo hành 12 tháng.', 13490000, 12, 'products/iphone-13.jpg'],
            [1, 'Laptop Dell Inspiron 14', 'Intel Core i5-1334U, RAM 16GB, SSD 512GB, màn hình 14 inch FHD+. Thiết kế mỏng nhẹ 1.4kg cho sinh viên và nhân viên văn phòng.', 15990000, 8, 'products/dell-inspiron-14.jpg'],
            [1, 'MacBook Air M2 13 inch', 'Chip Apple M2, RAM 8GB, SSD 256GB, màn hình Liquid Retina 13.6 inch. Máy mỏng nhẹ, pin dùng cả ngày.', 24990000, 5, 'products/macbook-air-m2.jpg'],
            [2, 'Tai nghe Bluetooth Sony WH-CH520', 'Chống ồn thụ động, pin 50 giờ, Bluetooth 5.2, micro đàm thoại rõ ràng, trọng lượng chỉ 147g.', 990000, 40, 'products/tai-nghe-sony-ch520.jpg'],
            [2, 'Sạc dự phòng Anker 10000mAh', 'Công suất 22.5W, 2 cổng ra USB-C và USB-A, sạc 2 thiết bị cùng lúc, trọng lượng 210g.', 450000, 60, 'products/sac-du-phong-anker.jpg'],
            [2, 'Chuột không dây Logitech M331', 'Kết nối USB Receiver 2.4GHz, cảm biến 1000 DPI, pin 24 tháng, thiết kế công thái học.', 350000, 3, 'products/chuot-logitech-m331.jpg'],
            [2, 'Đồng hồ thông minh Xiaomi Watch 2', 'Theo dõi sức khỏe, nhịp tim, SpO2, hơn 100 chế độ luyện tập, pin 65 giờ.', 1990000, 0, 'products/xiaomi-watch-2.jpg'],
        ];

        $products = collect($productData)->map(fn (array $row) => Product::create([
            'category_id' => $categories[$row[0]]->id,
            'name' => $row[1],
            'description' => $row[2],
            'price' => $row[3],
            'quantity' => $row[4],
            'image' => $row[5],
            'status' => true,
        ]));

        $orders = [
            [
                'user' => $customer,
                'status' => Order::STATUS_COMPLETED,
                'payment' => Order::PAYMENT_COD,
                'days_ago' => 6,
                'note' => 'Giao giờ hành chính',
                'lines' => [[1, 1]],
            ],
            [
                'user' => $customer2,
                'status' => Order::STATUS_SHIPPING,
                'payment' => Order::PAYMENT_BANK,
                'days_ago' => 2,
                'note' => 'Gọi trước khi giao',
                'lines' => [[0, 1], [5, 2]],
            ],
            [
                'user' => $customer,
                'status' => Order::STATUS_CONFIRMED,
                'payment' => Order::PAYMENT_COD,
                'days_ago' => 1,
                'note' => null,
                'lines' => [[3, 1]],
            ],
            [
                'user' => $customer2,
                'status' => Order::STATUS_PENDING,
                'payment' => Order::PAYMENT_COD,
                'days_ago' => 0,
                'note' => 'Giao buổi tối',
                'lines' => [[4, 1], [6, 2]],
            ],
            [
                'user' => $customer,
                'status' => Order::STATUS_CANCELLED,
                'payment' => Order::PAYMENT_COD,
                'days_ago' => 4,
                'note' => 'Đổi ý',
                'lines' => [[2, 1]],
            ],
        ];

        foreach ($orders as $data) {
            $subtotal = 0.0;
            $lines = [];

            foreach ($data['lines'] as [$index, $qty]) {
                $product = $products[$index];
                $subtotal += (float) $product->price * $qty;
                $lines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => (float) $product->price,
                    'qty' => $qty,
                    'subtotal' => (float) $product->price * $qty,
                ];
            }

            $shippingFee = Order::shippingFeeFor($subtotal);

            $order = Order::create([
                'user_id' => $data['user']->id,
                'customer_name' => $data['user']->name,
                'phone' => $data['user']->phone,
                'address' => $data['user']->address,
                'note' => $data['note'] ?? '',
                'shipping_fee' => $shippingFee,
                'payment_method' => $data['payment'],
                'total' => $subtotal + $shippingFee,
                'status' => $data['status'],
            ]);

            $order->items()->createMany($lines);

            $createdAt = now()->subDays($data['days_ago'])->setTime(9, 30);
            $order->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();
        }
    }
}
