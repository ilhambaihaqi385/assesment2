@extends('layouts.master')

@section('konten')
<div class="card">
    <div class="card-header">Edit Data Produk</div>
    <div class="card-body">
        <form action="/product/{{ $data->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name_product" class="form-control @error('name_product') is-invalid @enderror" value="{{ old('name_product', $data->name_product) }}">
                @error('name_product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Stok Produk</label>
                <input type="number" name="stock_product" class="form-control @error('stock_product') is-invalid @enderror" value="{{ old('stock_product', $data->stock_product) }}">
                @error('stock_product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Harga Produk</label>
                <input type="number" name="price_product" class="form-control @error('price_product') is-invalid @enderror" value="{{ old('price_product', $data->price_product) }}">
                @error('price_product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi Produk</label>
                <textarea name="desc_product" class="form-control @error('desc_product') is-invalid @enderror" rows="3">{{ old('desc_product', $data->desc_product) }}</textarea>
                @error('desc_product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update Data</button>
            <a href="/product" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection