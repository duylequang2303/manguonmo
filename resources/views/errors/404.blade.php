@extends('layouts.app')

@section('content')
    <div class="card text-center">
        <div class="card-body p-5">
            <div class="display-1 fw-bold text-brand">404</div>
            <h1 class="h4 mb-2">Không tìm thấy trang</h1>
            <p class="text-muted">Trang bạn truy cập không tồn tại hoặc đã bị di chuyển.</p>
            <a class="btn btn-brand" href="{{ route('home') }}"><i class="bi bi-house"></i> Về trang chủ</a>
        </div>
    </div>
@endsection
