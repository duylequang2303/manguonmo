@extends('layouts.app')

@section('content')
    <div class="card text-center">
        <div class="card-body p-5">
            <div class="display-1 fw-bold text-danger">403</div>
            <h1 class="h4 mb-2">Không có quyền truy cập</h1>
            <p class="text-muted">Bạn không có quyền truy cập trang này.</p>
            <a class="btn btn-brand" href="{{ route('home') }}"><i class="bi bi-house"></i> Về trang chủ</a>
        </div>
    </div>
@endsection
