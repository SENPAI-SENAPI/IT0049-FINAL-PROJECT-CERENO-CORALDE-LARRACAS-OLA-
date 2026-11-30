
@extends('layouts.app')

@section('content')

<h1>Create User Account</h1>

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/users/create" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label>Username</label>
        <input
            type="text"
            name="username"
            value="{{ old('username') }}"
            required
            minlength="3"
            maxlength="50"
        >
    </div>

    <div class="form-group">
        <label>Full Name</label>
        <input
            type="text"
            name="full_name"
            value="{{ old('full_name') }}"
            required
            minlength="2"
            maxlength="100"
        >
    </div>

    <div class="form-group">
        <label>Password</label>
        <input
            type="password"
            name="password"
            required
            minlength="8"
        >
    </div>

    <div class="form-group">
        <label>Avatar (JPG, JPEG, or PNG — max 2MB)</label>
        <input
            type="file"
            name="avatar"
            accept=".jpg,.jpeg,.png"
        >
    </div>

    <button type="submit" class="btn btn-success">
        Save User
    </button>

    <a href="/users" class="btn btn-secondary">
        Cancel
    </a>
</form>

@endsection
