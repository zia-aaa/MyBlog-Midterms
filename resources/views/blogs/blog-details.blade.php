@extends('layouts.layout')

@section('content')

<div class="container py-4">

    {{-- back button --}}
    <a href="{{ route('blogs.index') }}"
        class="text-decoration-none mb-4 d-inline-block"
        style="color: #873B57;">
        &larr; Back to Blogs
    </a>

    {{-- blog details --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            {{-- category --}}
            <p class="text-muted mb-2">
                {{ $blog->category->name ?? 'Uncategorized' }}
            </p>

            {{-- title --}}
            <h1 style="color: #784457;">
                {{ $blog->title }}
            </h1>

            {{-- author & date --}}
            <p class="text-muted">
                By {{ $blog->user->name ?? 'Unknown' }}

                |

                {{ $blog->created_at
                    ? $blog->created_at->format('F j, Y')
                    : '' }}
            </p>

            <hr>

            {{-- description --}}
            <p class="lead">
                {{ $blog->description }}
            </p>

            {{-- tags --}}
            <div class="mb-4">

                @forelse($blog->tags as $tag)

                    <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}"
                        class="badge rounded-pill px-3 py-2 me-1 text-decoration-none"
                        style="background-color: #F8E8ED; color: #873B57;">
                        {{ $tag->name }}
                    </a>

                @empty

                    <span class="text-muted small">No tags</span>

                @endforelse

            </div>

            {{-- Full Blog Body --}}
            <div class="blog-content">
                {!! $blog->body !!}
            </div>

        </div>
    </div>

    {{-- comment section --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h3 style="color: #784457;">
                Comments ({{ $blog->comments->count() }})
            </h3>

            <p class="text-muted">
                Join the conversation. What do you think?
            </p>

            {{-- Add Comment Form --}}
            <form action="{{ route('blogs.comments.store', $blog->id) }}"
                method="POST"
                class="mb-4">

                @csrf

                {{-- comment as: --}}
                <div class="mb-3">

                    <label for="user_id" class="form-label fw-semibold">
                        Comment As
                    </label>

                    <select name="user_id"
                        id="user_id"
                        class="form-select"
                        required>

                        <option value="">Select your name</option>

                        @foreach($users as $user)

                            <option value="{{ $user->id }}"
                                {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>

                        @endforeach

                    </select>

                    @error('user_id')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- text area ng comment --}}
                <div class="mb-3">

                    <label for="body" class="form-label fw-semibold">
                        Your Comment
                    </label>

                    <textarea name="body"
                        id="body"
                        class="form-control"
                        rows="4"
                        maxlength="1000"
                        placeholder="Write your thoughts here..."
                        required>{{ old('body') }}</textarea>

                    @error('body')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Maximum of 1,000 characters.
                    </small>

                </div>

                {{-- for post comment button --}}
                <button type="submit"
                    class="btn text-white px-4"
                    style="background-color: #BD6685;">
                    Post Comment
                </button>

            </form>

            <hr>

            {{-- display the existing comments --}}
            @forelse($blog->comments as $comment)

                <div class="border-bottom py-3">

                    {{-- Comment Details and Delete Button --}}
                    <div class="d-flex justify-content-between align-items-start">

                        <div>

                            <strong style="color: #784457;">
                                {{ $comment->user->name ?? 'Unknown User' }}
                            </strong>

                            <p class="text-muted small mb-2">
                                {{ $comment->created_at
                                    ? $comment->created_at->diffForHumans()
                                    : '' }}
                            </p>

                        </div>

                        {{-- delete the comment button --}}
                        <button type="button"
                            class="btn btn-sm btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteConfirmationModal"
                            data-delete-url="{{ route('comments.destroy', $comment->id) }}"
                            data-delete-title="Delete Comment"
                            data-delete-message="Are you sure you want to delete this comment? This action cannot be undone."
                            data-delete-button="Delete">
                            Delete
                        </button>

                    </div>

                    {{-- comment text --}}
                    <p class="mb-0">
                        {{ $comment->body }}
                    </p>

                </div>

            @empty

                <p class="text-muted">
                    No comments yet. Be the first to share your thoughts!
                </p>

            @endforelse

        </div>
    </div>

</div>

{{-- reusable delete confirmation modal --}}
@include('partials.delete-confirmation')

@endsection
