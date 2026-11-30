
@extends('layouts.app')

@section('title', 'Add Customer | IT0049 POS')

@section('content')

<div class="card">

    <h1>Add New Customer</h1>
    <p>Enter the customer's information below.</p>

    <form action="{{ url('/customers/create') }}" method="POST">

        @csrf

        <label>Full Name</label>

        <input
            type="text"
            name="full_name"
            value="{{ old('full_name') }}"
            placeholder="Enter customer's full name"
            required
        >

        @error('full_name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Enter email address"
            required
        >

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Phone Number</label>

        <input
            type="text"
            name="phone"
            value="{{ old('phone') }}"
            placeholder="Enter phone number"
            maxlength="20"
            required
        >

        @error('phone')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-success">
            Save Customer
        </button>

        <a href="{{ url('/customers') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
