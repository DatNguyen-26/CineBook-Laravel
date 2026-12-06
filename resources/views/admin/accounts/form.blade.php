@extends('layouts.site')
@section('title', $account->exists ? 'Sửa tài khoản Admin' : 'Thêm tài khoản Admin')
@section('content')
<h4 class="mb-3">{{ $account->exists ? 'Sửa tài khoản Admin' : 'Thêm tài khoản Admin' }}</h4>
<form method="POST" class="card card-body" style="max-width:520px"
      action="{{ $account->exists ? route('admin.accounts.update', $account) : route('admin.accounts.store') }}">
    @csrf
    @if($account->exists) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Họ tên</label>
        <input name="name" class="form-control" value="{{ old('name', $account->name) }}"></div>
    <div class="mb-3"><label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $account->email) }}"></div>
    <div class="mb-3"><label class="form-label">Mật khẩu @if($account->exists)<small class="text-muted">(để trống nếu không đổi)</small>@endif</label>
        <input type="password" name="password" class="form-control"></div>
    <div class="mb-3"><label class="form-label">Nhập lại mật khẩu</label>
        <input type="password" name="password_confirmation" class="form-control"></div>
    <div><button class="btn btn-primary">Lưu</button> <a href="{{ route('admin.accounts.index') }}" class="btn btn-light">Quay lại</a></div>
</form>
@endsection
