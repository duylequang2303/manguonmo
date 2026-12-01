@extends('layouts.admin')

@section('content')
    <div class="section-head">
        <h2 class="section-title h4 mb-0">Quản lý loại sản phẩm</h2>
        <a class="btn btn-brand" href="{{ route('admin.categories.create') }}"><i class="bi bi-plus-lg"></i> Thêm loại</a>
    </div>

    <div class="table-wrap">
        <table class="table align-middle">
            <thead>
            <tr><th>ID</th><th>Tên loại</th><th>Slug</th><th>Sản phẩm</th><th>Trạng thái</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td><strong>{{ $category->name }}</strong></td>
                    <td class="text-muted">{{ $category->slug }}</td>
                    <td>{{ $category->products_count }}</td>
                    <td>
                        @if ($category->status)
                            <span class="status status-completed">Hiển thị</span>
                        @else
                            <span class="status status-cancelled">Đã ẩn</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-brand" href="{{ route('admin.categories.edit', $category) }}"><i class="bi bi-pencil-square"></i> Sửa</a>
                        @if ($category->products_count > 0)
                            <button class="btn btn-sm btn-outline-secondary btn-icon" type="button" disabled title="Còn {{ $category->products_count }} sản phẩm, không thể xóa">
                                <i class="bi bi-trash3"></i>
                            </button>
                        @else
                            <form method="post" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Xóa loại sản phẩm này?" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger btn-icon" type="submit" aria-label="Xóa"><i class="bi bi-trash3"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Chưa có loại sản phẩm nào.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($categories->hasPages())
        <nav class="mt-4">{{ $categories->links() }}</nav>
    @endif
@endsection
