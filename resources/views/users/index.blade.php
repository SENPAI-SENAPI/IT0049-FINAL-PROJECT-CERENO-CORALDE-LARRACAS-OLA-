
@extends('layouts.app')

@section('content')

<div class="page-header">
    <h1>User Accounts</h1>

    <a href="/users/create" class="btn btn-primary">
        + Create User
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Avatar</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>
                        @if($user->avatar)
                            <img
                                src="{{ asset('uploads/avatars/' . $user->avatar) }}"
                                alt="User Avatar"
                                style="width:45px;height:45px;object-fit:cover;border-radius:50%;"
                            >
                        @else
                            No avatar
                        @endif
                    </td>

                    <td>{{ $user->username }}</td>
                    <td>{{ $user->full_name }}</td>
                    <td>{{ $user->created_at }}</td>

                    <td>
                        <div class="actions">
                            <a href="/users/edit/{{ $user->id }}"
                               class="btn btn-warning">
                                Edit
                            </a>

                            <form action="/users/delete/{{ $user->id }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this user?')">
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
                    <td colspan="5">No user accounts found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
