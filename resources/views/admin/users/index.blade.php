@extends('layouts.admin')

@section('content')
    <h2 class="mb-4">Manajemen Pengguna</h2>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ ucfirst($user->role) }}</td>
                        <td><a href="{{ route('admin.users.show', $user) }}" class="btn btn-primary btn-sm">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
@endsection
