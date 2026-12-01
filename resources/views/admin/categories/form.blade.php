@extends('layouts.admin')

@section('content')
    <div class="card panel">
        <div class="card-body p-4">
            <h2 class="section-title h4 mb-3">{{ $category ? 'Sửa loại sản phẩm' : 'Thêm loại sản phẩm' }}</h2>
            <form class="form" method="post" action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="name">Tên loại</label>
                    <input class="form-control" id="name" type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="status">Trạng thái</label>
                    <select class="form-select" id="status" name="status">
                        <option value="1" @selected((int) old('status', $category->status ?? 1) === 1)>Hiển thị</option>
                        <option value="0" @selected((int) old('status', $category->status ?? 1) === 0)>Ẩn</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-brand" type="submit"><i class="bi bi-check-lg"></i> Lưu</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.categories.index') }}">Hủy</a>
                </div>
            </form>
        </div>
    </div>
@endsection
