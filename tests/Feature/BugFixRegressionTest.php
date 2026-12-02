<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BugFixRegressionTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(array $attributes = []): Product
    {
        $category = Category::create([
            'name' => 'Phụ kiện',
            'slug' => 'phu-kien',
            'status' => true,
        ]);

        return Product::create($attributes + [
            'category_id' => $category->id,
            'name' => 'Sạc dự phòng Anker 10000mAh',
            'description' => 'Mô tả thử nghiệm.',
            'price' => 450000,
            'quantity' => 10,
            'image' => 'products/sac-du-phong-anker.jpg',
            'status' => true,
        ]);
    }

    private function makeOrder(User $user, array $attributes = []): Order
    {
        return Order::create($attributes + [
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'phone' => $user->phone ?: '0900000000',
            'address' => $user->address ?: 'Hà Nội',
            'note' => '',
            'shipping_fee' => 0,
            'payment_method' => Order::PAYMENT_COD,
            'total' => 450000,
            'status' => Order::STATUS_PENDING,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Lỗi 1: tìm đơn trong admin bằng mã hiển thị (DH00007)
    |--------------------------------------------------------------------------
    */

    public function test_admin_finds_order_by_display_code(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $first = $this->makeOrder($customer);
        $second = $this->makeOrder($customer);
        $third = $this->makeOrder($customer);

        $this->assertSame('DH00001', $first->code);
        $this->assertSame('DH00002', $second->code);

        // Mã hiển thị đầy đủ.
        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['q' => $second->code]))
            ->assertOk()
            ->assertSee($second->code)
            ->assertDontSee($first->code)
            ->assertDontSee($third->code);

        // Viết thường, không đủ số 0, chỉ số, đều phải tìm ra cùng một đơn.
        foreach (['dh2', 'DH00002', '00002', '2'] as $keyword) {
            $this->actingAs($admin)
                ->get(route('admin.orders.index', ['q' => $keyword]))
                ->assertOk()
                ->assertSee($second->code)
                ->assertDontSee($first->code);
        }
    }

    public function test_admin_order_search_by_code_keeps_name_and_phone_search(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $an = User::factory()->create([
            'name' => 'Nguyễn Văn An',
            'phone' => '0911111111',
            'role' => User::ROLE_CUSTOMER,
        ]);
        $minhAnh = User::factory()->create([
            'name' => 'Trần Minh Anh',
            'phone' => '0987654321',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $orderOfAn = $this->makeOrder($an);
        $orderOfMinhAnh = $this->makeOrder($minhAnh);

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['q' => '0911111111']))
            ->assertOk()
            ->assertSee($orderOfAn->code)
            ->assertDontSee($orderOfMinhAnh->code);

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['q' => 'Minh Anh']))
            ->assertOk()
            ->assertSee($orderOfMinhAnh->code)
            ->assertDontSee($orderOfAn->code);
    }

    public function test_admin_order_search_with_unknown_code_shows_empty_state(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $this->makeOrder($customer);

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['q' => 'DH09999']))
            ->assertOk()
            ->assertSee('Không có đơn hàng nào phù hợp.');
    }

    /*
    |--------------------------------------------------------------------------
    | Lỗi 2: route /storage phục vụ ảnh khi không có symlink public/storage
    |--------------------------------------------------------------------------
    */

    public function test_framework_signed_storage_route_is_disabled(): void
    {
        // Route storage.local của framework trả 403 với request không có chữ ký,
        // nên nó phải tắt để nhường chỗ cho StorageFileController.
        $this->assertFalse((bool) config('filesystems.disks.local.serve'));
        $this->assertSame(url('/storage/products/iphone-13.jpg'), route('storage.show', ['path' => 'products/iphone-13.jpg']));
    }

    public function test_storage_route_serves_product_image_without_symlink(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/anh-test.jpg', 'noi-dung-anh-gia-lap');

        $link = public_path('storage');
        $backup = public_path('storage.test-backup');

        if (is_link($link) || file_exists($link)) {
            rename($link, $backup);
        }

        try {
            $this->assertFalse(file_exists($link), 'Symlink public/storage phải được gỡ để mô phỏng cài mới.');

            $response = $this->get('/storage/products/anh-test.jpg');

            $response->assertOk();
            $response->assertHeader('content-type', 'image/jpeg');
            $this->assertSame('noi-dung-anh-gia-lap', $response->streamedContent());
        } finally {
            if (file_exists($backup) || is_link($backup)) {
                rename($backup, $link);
            }
        }
    }

    public function test_storage_route_serves_the_real_seeded_profile_photo(): void
    {
        $this->assertFileExists(storage_path('app/public/products/iphone-13.jpg'));

        $response = $this->get('/storage/products/iphone-13.jpg');

        $response->assertOk();
        $this->assertSame(
            Storage::disk('public')->get('products/iphone-13.jpg'),
            $response->streamedContent()
        );
    }

    public function test_storage_route_rejects_missing_files_and_traversal(): void
    {
        $this->get('/storage/products/khong-ton-tai.jpg')->assertNotFound();
        $this->get('/storage/products/..%2F..%2F.env')->assertNotFound();
    }

    /*
    |--------------------------------------------------------------------------
    | Lỗi 3: giỏ hàng giữ nguyên sau khi đăng xuất
    |--------------------------------------------------------------------------
    */

    public function test_cart_survives_logout(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $product = $this->makeProduct();

        $this->actingAs($customer)
            ->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 2])
            ->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))->assertOk()->assertSee($product->name);

        $this->post(route('logout'))->assertRedirect(route('home'));

        $this->assertGuest();

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('900.000 đ');
    }

    public function test_cart_survives_login_and_logout_cycle(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $product = $this->makeProduct();

        // Thêm giỏ khi chưa đăng nhập.
        $this->post(route('cart.add'), ['product_id' => $product->id, 'qty' => 1])
            ->assertRedirect(route('cart.index'));

        // Đăng nhập rồi đăng xuất: giỏ vẫn còn.
        $this->post(route('login'), [
            'email' => $customer->email,
            'password' => 'password',
        ])->assertRedirect();

        $this->assertAuthenticated();

        $this->post(route('logout'))->assertRedirect(route('home'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee($product->name);
    }
}
