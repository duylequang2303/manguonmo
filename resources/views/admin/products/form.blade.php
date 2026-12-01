@extends('layouts.admin')

@section('content')
    <div class="card" style="max-width:720px;">
        <div class="card-body p-4">
            <h2 class="section-title h4 mb-3">{{ $product ? 'Sửa sản phẩm' : 'Thêm sản phẩm' }}</h2>
            <form class="form" method="post" enctype="multipart/form-data" action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label required" for="name">Tên sản phẩm</label>
                    <input class="form-control" id="name" type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label required" for="category_id">Loại sản phẩm</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">-- Chọn loại --</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((int) old('category_id', $product->category_id ?? 0) === $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label required" for="price">Giá (VNĐ)</label>
                        <input class="form-control" id="price" type="number" name="price" min="1000" step="1000" value="{{ old('price', $product->price ?? '') }}" required>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label" for="quantity">Số lượng trong kho</label>
                        <input class="form-control" id="quantity" type="number" name="quantity" min="0" value="{{ old('quantity', $product->quantity ?? 0) }}">
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label mb-0" for="description">Mô tả</label>
                        <button class="btn btn-outline-secondary btn-sm" type="button" id="ai-description" data-url="{{ route('admin.products.description') }}" data-token="{{ csrf_token() }}">
                            <i class="bi bi-stars"></i> Gợi ý mô tả bằng AI
                        </button>
                    </div>
                    <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
                    <div class="form-text" id="ai-description-status" role="status"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="image">Hình ảnh (JPG, PNG, WEBP - tối đa 2MB)</label>
                    <input class="form-control" id="image" type="file" name="image" accept="image/*">
                    @if (! empty($product?->image))
                        <div class="d-flex align-items-center gap-2 mt-2">
                            <img class="table-thumb" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                            <span class="form-text mt-0">{{ $product->image }}</span>
                        </div>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label" for="status">Trạng thái</label>
                    <select class="form-select" id="status" name="status">
                        <option value="1" @selected((int) old('status', $product->status ?? 1) === 1)>Hiển thị (đang bán)</option>
                        <option value="0" @selected((int) old('status', $product->status ?? 1) === 0)>Ẩn (ngừng bán)</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-brand" type="submit"><i class="bi bi-check-lg"></i> Lưu</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.products.index') }}">Hủy</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const button = document.getElementById('ai-description');
            const status = document.getElementById('ai-description-status');
            if (!button || !status) {
                return;
            }

            button.addEventListener('click', async function () {
                const name = document.getElementById('name').value.trim();
                const category = document.getElementById('category_id');
                const description = document.getElementById('description');

                status.className = 'form-text';
                if (!name) {
                    status.classList.add('text-danger');
                    status.textContent = 'Vui lòng nhập tên sản phẩm trước khi gợi ý mô tả.';
                    return;
                }

                button.disabled = true;
                status.textContent = 'Đang nhờ AI viết mô tả...';

                try {
                    const response = await fetch(button.dataset.url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': button.dataset.token,
                        },
                        body: JSON.stringify({
                            name: name,
                            category: category.options[category.selectedIndex] ? category.options[category.selectedIndex].text : '',
                        }),
                    });
                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Không gọi được AI.');
                    }

                    description.value = data.description;
                    status.textContent = 'Đã điền mô tả, bạn có thể sửa lại trước khi lưu.';
                } catch (error) {
                    status.classList.add('text-danger');
                    status.textContent = error.message;
                } finally {
                    button.disabled = false;
                }
            });
        })();
    </script>
@endsection
