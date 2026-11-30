
@extends('layouts.app')

@section('title', 'Edit Product | IT0049 POS')

@section('content')

<div class="card">

    <h1>Edit Product</h1>
    <p>Update the information for this product.</p>

    <form
        action="{{ url('/products/edit/' . $product->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        <label>Product Name</label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $product->name) }}"
            required
        >

        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Price (₱)</label>

        <input
            type="number"
            name="price"
            value="{{ old('price', $product->price) }}"
            step="0.01"
            min="0.01"
            required
        >

        @error('price')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Stock Quantity</label>

        <input
            type="number"
            name="stock_quantity"
            value="{{ old('stock_quantity', $product->stock_quantity) }}"
            min="0"
            required
        >

        @error('stock_quantity')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Current Product Image</label>

        <div style="margin:10px 0 20px;">

            @if($product->image)

                <img
                    src="{{ asset('uploads/products/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="product-image"
                >

            @else

                <p>No image uploaded.</p>

            @endif

        </div>

        <label>Change Product Image</label>

        <input
            type="file"
            name="image"
            accept="image/*"
        >

        @error('image')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-success">
            Update Product
        </button>

        <a href="{{ url('/products') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
