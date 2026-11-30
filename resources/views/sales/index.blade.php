
@extends('layouts.app')

@section('content')

<div class="container">

    <h1>Sales History</h1>

    <p>View all recorded sales transactions.</p>

    <a href="{{ url('/sales/create') }}" class="btn btn-primary">
        + Record New Sale
    </a>

    @if(session('success'))
        <div class="alert alert-success" style="margin-top: 15px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" style="margin-top: 15px;">
            {{ session('error') }}
        </div>
    @endif

    <table style="width: 100%; margin-top: 20px;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Products</th>
                <th>Customer</th>
                <th>Staff</th>
                <th>Total Amount</th>
                <th>Payment Method</th>
                <th>Date Recorded</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->id }}</td>

                    <td>
                        @forelse($sale->items as $item)
                            <div>
                                {{ $item->product->name ?? 'Product unavailable' }}
                                <br>
                                <small>
                                    {{ $item->quantity }}
                                    × ₱{{ number_format((float) $item->unit_price, 2) }}
                                </small>
                            </div>
                        @empty
                            No sale items
                        @endforelse
                    </td>

                    <td>
                        {{ $sale->customer->full_name ?? 'Walk-in Customer' }}
                    </td>

                    <td>
                        {{ $sale->seller->full_name ?? 'Unknown Staff' }}
                    </td>

                    <td>
                        ₱{{ number_format((float) $sale->total_amount, 2) }}
                    </td>

                    <td>
                        {{ $sale->payment_method }}
                    </td>

                    <td>
                        {{ $sale->created_at
                            ? \Carbon\Carbon::parse($sale->created_at)->format('M d, Y h:i A')
                            : 'N/A' }}
                    </td>

                    <td>
                        <form
                            action="{{ url('/sales/' . $sale->id) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this sale? The product stock will be restored.');"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">
                        No sales records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
