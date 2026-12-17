@extends('layouts.layout')

@section('content')

<div class="container py-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>Users</h2>
            <p class="text-muted">Manage registered users.</p>
        </div>

        <a href="{{ route('users.create') }}" class="btn btn-pink">
            + Add User
        </a>

    </div>

    {{-- Search and Filter --}}
    <form action="{{ route('users.index') }}" method="GET" class="mb-4">

        <div class="row g-2">

            <div class="col-md-6">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Search name or email..."
                    value="{{ request('q') }}">
            </div>

            <div class="col-md-4">
                <select name="status_id" class="form-select">

                    <option value="">All Statuses</option>

                    @foreach($statuses as $status)
                    <option value="{{ $status->id }}"
                        {{ request('status_id') == $status->id ? 'selected' : '' }}>
                        {{ $status->name }}
                    </option>
                    @endforeach

                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-pink w-100">
                    Search
                </button>
            </div>

        </div>

        <a href="{{ route('users.index') }}"
            class="text-decoration-none small">
            Reset filters
        </a>

    </form>

    {{-- Users Table --}}
    <div class="card border-0 shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Blogs</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $user)

                    <tr>

                        <td>{{ $user->name }}</td>

                        <td>{{ $user->email }}</td>

                        {{-- Status Badge --}}
                        <td>

                            @if($user->status)

                            @if($user->status->name == 'Active')

                            <span class="badge rounded-pill px-3 py-2"
                                style="background-color: #F8E8ED; color: #873B57; border: 1px solid #BD6685;">
                                Active
                            </span>

                            @else

                            <span class="badge rounded-pill px-3 py-2"
                                style="background-color: #FFF5F7; color: #784457; border: 1px solid #F0DCE3;">
                                {{ $user->status->name }}
                            </span>

                            @endif

                            @else

                            <span class="badge rounded-pill px-3 py-2"
                                style="background-color: #F0DCE3; color: #493640;">
                                No status
                            </span>

                            @endif

                        </td>

                        {{-- Blog Count --}}
                        <td>{{ $user->blogs_count }}</td>

                        {{-- Action Buttons --}}
                        <td>

                            <a href="{{ route('users.edit', $user->id) }}"
                                class="btn btn-sm btn-outline-pink">
                                Edit
                            </a>

                            <button type="button"
                                class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteConfirmationModal"
                                data-delete-url="{{ route('users.destroy', $user->id) }}"
                                data-delete-title="Delete User"
                                data-delete-message="Are you sure you want to move this user to Trash? You can restore this user later."
                                data-delete-button="Move to Trash">
                                Delete
                            </button>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5"
                            class="text-center text-muted py-4">
                            No users found.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>

</div>

{{-- Reusable Delete Confirmation Modal --}}
@include('partials.delete-confirmation')

@endsection