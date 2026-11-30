
@extends('layouts.app')

@section('title', 'Edit Customer | IT0049 POS')

@section('content')

<div class="card">

    <h1>Edit Customer</h1>
    <p>Update the customer's information.</p>

    <form
        action="{{ url('/customers/edit/' . $customer->id) }}"
        method="POST"
    >

        @csrf

        <label>Full Name</label>

        <input
            type="text"
            name="full_name"
            value="{{ old('full_name', $customer->full_name) }}"
            required
        >

        @error('full_name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            value="{{ old('email', $customer->email) }}"
            required
        >

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Phone Number</label>

        <input
            type="text"
            name="phone"
            value="{{ old('phone', $customer->phone) }}"
            maxlength="20"
            required
        >

        @error('phone')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-success">
            Update Customer
        </button>

        <a href="{{ url('/customers') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
