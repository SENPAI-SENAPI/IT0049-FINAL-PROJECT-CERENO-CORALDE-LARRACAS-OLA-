
@extends('layouts.app')

@section('title', 'Customer Accounts | IT0049 POS')

@section('content')

<div class="card">

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px;">

        <div>
            <h1>Customer Accounts</h1>
            <p>View and manage your registered customers.</p>
        </div>

        <a href="{{ url('/customers/create') }}" class="btn btn-primary">
            + Add New Customer
        </a>

    </div>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($customers as $customer)

                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->full_name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->phone }}</td>

                        <td>
                            {{ $customer->created_at
                                ? $customer->created_at->format('M d, Y')
                                : 'N/A' }}
                        </td>

                        <td>
                            <div class="actions">

                                <a
                                    href="{{ url('/customers/edit/' . $customer->id) }}"
                                    class="btn btn-warning"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ url('/customers/delete/' . $customer->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this customer?')"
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
                        <td colspan="6" style="text-align:center;">
                            No customer records found.
                            Click Add New Customer to register one.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

@endsection
