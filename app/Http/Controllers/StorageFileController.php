<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Phục vụ ảnh/file trong storage/app/public qua URL /storage/...
 *
 * Trên shared hosting (InfinityFree, XAMPP không bật symlink) thư mục public/storage
 * có thể không tồn tại vì `php artisan storage:link` không chạy được, khi đó request
 * /storage/products/anh.jpg sẽ rơi vào route này thay vì trả 404.
 */
class StorageFileController extends Controller
{
    public function show(string $path): StreamedResponse
    {
        $path = ltrim(rawurldecode($path), '/');

        abort_if($path === '' || str_contains($path, '..'), 404);

        $disk = Storage::disk('public');

        abort_unless($disk->exists($path), 404);

        return $disk->response($path);
    }
}
