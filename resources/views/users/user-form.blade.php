@extends('layouts.layout')

@section('content')

<div class="container py-4">

    {{-- Page Header --}}
    <div class="mb-4">

        @if(isset($user))
        <h2>Edit User</h2>
        <p class="text-muted">Update user information</p>
        @else
        <h2>Add User</h2>
        <p class="text-muted">Register a new user</p>
        @endif

    </div>

    {{-- User Form --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            @if(isset($user))
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @method('PUT')
                @else
                <form action="{{ route('users.store') }}" method="POST">
                    @endif

                    @csrf

                    {{-- Name --}}
                    <div class="mb-3">

                        <label for="name" class="form-label">Name</label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name ?? '') }}"
                            placeholder="Enter name">

                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Email --}}
                    <div class="mb-3">

                        <label for="email" class="form-label">Email</label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email ?? '') }}"
                            placeholder="Enter email">

                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Status --}}
                    <div class="mb-4">

                        <label for="status_id" class="form-label">Status</label>

                        <select
                            name="status_id"
                            id="status_id"
                            class="form-select @error('status_id') is-invalid @enderror">

                            <option value="">Select Status</option>

                            @foreach($statuses as $status)
                            <option
                                value="{{ $status->id }}"
                                {{ old('status_id', $user->status_id ?? '') == $status->id ? 'selected' : '' }}>
                                {{ $status->name }}
                            </option>
                            @endforeach

                        </select>

                        @error('status_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex gap-2">

                        <button type="submit" class="btn btn-pink">
                            {{ isset($user) ? 'Save Changes' : 'Save User' }}
                        </button>

                        <a href="{{ route('users.index') }}" class="btn btn-soft-pink">
                            Cancel
                        </a>

                    </div>

                </form>

        </div>

    </div>

</div>

@endsection