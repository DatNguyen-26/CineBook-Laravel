@extends('layouts.site')
@section('title', 'Đăng nhập')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="text-center mb-4">Đăng nhập</h4>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">Ghi nhớ đăng nhập</label>
                    </div>
                    <button class="btn btn-danger w-100">Đăng nhập</button>
                </form>
                <p class="text-center mt-3 mb-0">
                    Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký tài khoản</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
