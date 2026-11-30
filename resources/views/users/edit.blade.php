
@extends('layouts.app')

@section('content')

<h1>Edit User Account</h1>

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/users/edit/{{ $user->id }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="form-group">
        <label>Username</label>
        <input
            type="text"
            name="username"
            value="{{ old('username', $user->username) }}"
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
            value="{{ old('full_name', $user->full_name) }}"
            required
            minlength="2"
            maxlength="100"
        >
    </div>

    <div class="form-group">
        <label>Current Avatar</label>

        @if($user->avatar)
            <div>
                <img
                    src="{{ asset('uploads/avatars/' . $user->avatar) }}"
                    alt="Current Avatar"
                    style="width:100px;height:100px;object-fit:cover;border-radius:50%;"
                >
            </div>
        @else
            <p>No avatar uploaded.</p>
        @endif
    </div>

    <div class="form-group">
        <label>Change Avatar (optional)</label>
        <input
            type="file"
            name="avatar"
            accept=".jpg,.jpeg,.png"
        >
    </div>

    <button type="submit" class="btn btn-success">
        Update User
    </button>

    <a href="/users" class="btn btn-secondary">
        Cancel
    </a>
</form>

@endsection
