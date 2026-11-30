
@extends('layouts.app')

@section('title', 'Add Product | IT0049 POS')

@section('content')

<div class="card">

    <h1>Add New Product</h1>
    <p>Enter the product details below.</p>

    <form
        action="{{ url('/products/create') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        <label>Product Name</label>

        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="Enter product name"
            required
        >

        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Price (₱)</label>

        <input
            type="number"
            name="price"
            value="{{ old('price') }}"
            step="0.01"
            min="0.01"
            placeholder="Enter product price"
            required
        >

        @error('price')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Stock Quantity</label>

        <input
            type="number"
            name="stock_quantity"
            value="{{ old('stock_quantity', 0) }}"
            min="0"
            placeholder="Enter stock quantity"
            required
        >

        @error('stock_quantity')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Product Image</label>

        <input
            type="file"
            name="image"
            accept="image/*"
        >

        @error('image')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-success">
            Save Product
        </button>

        <a href="{{ url('/products') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
