@extends('layouts.app')
@section('title', 'Sửa tài khoản - Admin')

@section('content')
<h1 class="page-title mb-6">Sửa tài khoản</h1>
@include('partials.admin-tabs')
@include('partials.errors')

<form method="POST" action="{{ route('admin.users.update', $user) }}" class="card max-w-xl space-y-4 p-6">
    @csrf
    @method('PUT')

    <div>
        <label class="label" for="name">Họ tên</label>
        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="input">
    </div>
    <div>
        <label class="label" for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="input">
    </div>
    <div>
        <label class="label" for="role">Vai trò</label>
        <select id="role" name="role" class="input">
            <option value="user" @selected(old('role', $user->role) === 'user')>Người dùng</option>
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
        </select>
    </div>
    <div>
        <label class="label" for="password">Mật khẩu</label>
        <input id="password" type="password" name="password" autocomplete="new-password" class="input">
        <p class="hint">Để trống nếu không đổi mật khẩu.</p>
    </div>
    <div>
        <label class="label" for="password_confirmation">Nhập lại mật khẩu</label>
        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="input">
    </div>

    <div class="flex gap-3">
        <button class="btn btn-primary">Lưu</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Hủy</a>
    </div>
</form>
@endsection
