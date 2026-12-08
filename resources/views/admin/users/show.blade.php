@extends('layouts.admin')

@section('content')
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mb-3">Kembali</a>
    <h2>Pengguna: {{ $user->name }}</h2>
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="card mb-4 grid gap-3 p-4">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="form-label">Nama</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" class="form-control">
        </div>
        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" class="form-control">
        </div>
        <div>
            <label for="role" class="form-label">Peran</label>
            <select id="role" name="role" class="form-select">
                <option value="customer" @selected(old('role', $user->role) === 'customer')>Customer</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            </select>
        </div>
        <button class="btn btn-primary w-fit">Simpan perubahan</button>
    </form>
    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Hapus pengguna</button>
    </form>
@endsection
