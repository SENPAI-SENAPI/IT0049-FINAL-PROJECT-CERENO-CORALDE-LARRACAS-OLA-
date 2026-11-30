
@extends('layouts.app')

@section('title', 'Products | IT0049 POS')

@section('content')

<div class="card">

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">

        <div>
            <h1>Product Management</h1>
            <p>Manage your products, prices, and available stocks.</p>
        </div>

        <a href="{{ url('/products/create') }}" class="btn btn-primary">
            + Add New Product
        </a>

    </div>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Stock Quantity</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr>
                        <td>{{ $product->id }}</td>

                        <td>
                            @if($product->image)
                                <img
                                    src="{{ asset('uploads/products/' . $product->image) }}"
                                    class="product-image"
                                    alt="{{ $product->name }}"
                                >
                            @else
                                No Image
                            @endif
                        </td>

                        <td>{{ $product->name }}</td>

                        <td>₱{{ number_format($product->price, 2) }}</td>

                        <td>{{ $product->stock_quantity }}</td>

                        <td>
                            {{ $product->created_at
                                ? $product->created_at->format('M d, Y')
                                : 'N/A' }}
                        </td>

                        <td>
                            <div class="actions">

                                <a
                                    href="{{ url('/products/edit/' . $product->id) }}"
                                    class="btn btn-warning"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ url('/products/delete/' . $product->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this product?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" style="text-align:center;">
                            No products found. Click Add New Product to get started.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

@endsection
