@extends('layouts.admin')

@section('content')
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mb-3">Kembali</a>
    <h2>Pesanan {{ $order->order_number }}</h2>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    <div class="card mb-4 p-3">
        <p><strong>Pelanggan:</strong> {{ $order->customer_name }} ({{ $order->customer_email }})</p>
        <p><strong>Telepon:</strong> {{ $order->phone }}</p>
        <p><strong>Alamat:</strong> {{ $order->shipping_address }}</p>
        @if ($order->notes)<p><strong>Catatan:</strong> {{ $order->notes }}</p>@endif
        <p><strong>Total:</strong> Rp {{ number_format((float) $order->total, 0, ',', '.') }}</p>
    </div>
    <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="mb-4 d-flex gap-2">
        @csrf
        @method('PUT')
        <select name="status" class="form-select" aria-label="Status pesanan">
            @foreach (\App\Models\Order::STATUSES as $status)
                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Perbarui status</button>
    </form>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead><tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
