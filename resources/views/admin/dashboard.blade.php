
@extends('layouts.admin')

@section('content')

<h2 class="mb-4">Dashboard RumaHome</h2>

<div class="row g-3">

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total Produk</h6>
            <h2>{{ $totalProducts }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total Kategori</h6>
            <h2>{{ $totalCategories }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total Pelanggan</h6>
            <h2>{{ $totalUsers }}</h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm p-3">
            <h6>Total Stok</h6>
            <h2>{{ $totalStock }}</h2>
        </div>
    </div>

</div>

@endsection
