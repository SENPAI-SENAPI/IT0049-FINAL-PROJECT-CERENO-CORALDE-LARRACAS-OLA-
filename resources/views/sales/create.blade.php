
@extends('layouts.app')

@section('content')

<div class="container">

    <h1>Record a Sale</h1>

    <p>Select a product, customer, staff member, quantity, and payment method.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/sales/create') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="product_id">Select Product</label>

            <select name="product_id" id="product_id" required>
                <option value="">-- Select Product --</option>

                @foreach($products as $product)
                    <option
                        value="{{ $product->id }}"
                        data-price="{{ $product->price }}"
                        data-stock="{{ $product->stock_quantity }}"
                        {{ old('product_id') == $product->id ? 'selected' : '' }}
                    >
                        {{ $product->name }}
                        - ₱{{ number_format((float) $product->price, 2) }}
                        (Stock: {{ $product->stock_quantity }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="customer_id">Select Customer (Optional)</label>

            <select name="customer_id" id="customer_id">
                <option value="">Walk-in Customer</option>

                @foreach($customers as $customer)
                    <option
                        value="{{ $customer->id }}"
                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}
                    >
                        {{ $customer->full_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="user_id">Select Staff</label>

            <select name="user_id" id="user_id" required>
                <option value="">-- Select Staff --</option>

                @foreach($users as $user)
                    <option
                        value="{{ $user->id }}"
                        {{ old('user_id') == $user->id ? 'selected' : '' }}
                    >
                        {{ $user->full_name }} ({{ $user->username }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity</label>

            <input
                type="number"
                name="quantity"
                id="quantity"
                min="1"
                value="{{ old('quantity', 1) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="payment_method">Payment Method</label>

            <select name="payment_method" id="payment_method" required>
                <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                <option value="GCash" {{ old('payment_method') == 'GCash' ? 'selected' : '' }}>GCash</option>
                <option value="Credit Card" {{ old('payment_method') == 'Credit Card' ? 'selected' : '' }}>Credit Card</option>
                <option value="Debit Card" {{ old('payment_method') == 'Debit Card' ? 'selected' : '' }}>Debit Card</option>
            </select>
        </div>

        <div class="form-group">
            <label>Available Stock</label>
            <input type="text" id="available_stock" value="Select a product" readonly>
        </div>

        <div class="form-group">
            <label>Estimated Total Amount</label>
            <input type="text" id="total_price" value="₱0.00" readonly>
        </div>

        <button type="submit" class="btn btn-success">
            Record Sale
        </button>

        <a href="{{ url('/sales') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

<script>
    const productSelect = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantity');
    const stockDisplay = document.getElementById('available_stock');
    const totalDisplay = document.getElementById('total_price');

    function calculateTotal() {
        const selectedOption =
            productSelect.options[productSelect.selectedIndex];

        const price = parseFloat(selectedOption.dataset.price || 0);
        const stock = parseInt(selectedOption.dataset.stock || 0);
        const quantity = parseInt(quantityInput.value || 0);

        stockDisplay.value = productSelect.value
            ? stock
            : 'Select a product';

        const total = price * quantity;

        totalDisplay.value = '₱' + total.toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    productSelect.addEventListener('change', calculateTotal);
    quantityInput.addEventListener('input', calculateTotal);

    calculateTotal();
</script>

@endsection
