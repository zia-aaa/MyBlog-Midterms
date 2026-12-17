@extends('layouts.layout')

@section('content')

<div class="container py-4">

    {{-- Page Header --}}
    <div class="mb-4">
        <h2>Trash</h2>
        <p class="text-muted">
            Deleted users and blogs. You can restore them or permanently delete them.
        </p>
    </div>

    {{-- for deleted users --}}
    <div class="mb-5">

        <h4 class="mb-3">Deleted Users</h4>

        <div class="card border-0 shadow-sm">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Deleted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($users as $user)

                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->deleted_at->diffForHumans() }}</td>

                            <td>
                                <div class="d-flex gap-2">

                                    {{-- for restore user --}}
                                    <form action="{{ route('trash.users.restore', $user->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-pink">
                                            Restore
                                        </button>
                                    </form>

                                    {{-- for permanently deleting user --}}
                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmationModal"
                                        data-delete-url="{{ route('trash.users.force-delete', $user->id) }}"
                                        data-delete-title="Delete User Forever"
                                        data-delete-message="This will permanently delete this user and their blogs and comments. This action cannot be undone."
                                        data-delete-button="Delete forever">
                                        Delete forever
                                    </button>

                                </div>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No deleted users.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

    {{-- for deleted blogs --}}
    <div>

        <h4 class="mb-3">Deleted Blogs</h4>

        <div class="card border-0 shadow-sm">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Deleted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($blogs as $blog)

                        <tr>
                            <td>{{ $blog->title }}</td>
                            <td>{{ $blog->user->name ?? 'Unknown' }}</td>
                            <td>{{ $blog->deleted_at->diffForHumans() }}</td>

                            <td>
                                <div class="d-flex gap-2">

                                    {{-- for restoring blog --}}
                                    <form action="{{ route('trash.blogs.restore', $blog->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-pink">
                                            Restore
                                        </button>
                                    </form>

                                    {{-- for permanently deleting blog --}}
                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmationModal"
                                        data-delete-url="{{ route('trash.blogs.force-delete', $blog->id) }}"
                                        data-delete-title="Delete Blog Forever"
                                        data-delete-message="This will permanently delete this blog and its comments. This action cannot be undone."
                                        data-delete-button="Delete forever">
                                        Delete forever
                                    </button>

                                </div>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No deleted blogs.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

    </div>

</div>

{{-- reusable delete confirmation modal --}}
@include('partials.delete-confirmation')

@endsection