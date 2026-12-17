@extends('layouts.layout')

@section('content')

<div class="container py-4">

    {{-- page header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>You Heard It Here First</h2>
            <p class="text-muted">
                Spotted: The latest whispers, stories, and everything worth talking about.
            </p>
        </div>

        <a href="{{ route('blogs.create') }}" class="btn btn-pink">
            + Write a Blog
        </a>

    </div>

    {{-- filters for serch, author, & categories --}}
    <form action="{{ route('blogs.index') }}" method="GET" class="mb-3">

        @if(request('tag'))
        <input type="hidden" name="tag" value="{{ request('tag') }}">
        @endif

        <div class="row g-2">

            {{-- search --}}
            <div class="col-md-4">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Search blog titles..."
                    value="{{ request('q') }}">
            </div>

            {{-- author filter --}}
            <div class="col-md-3">
                <select name="author" class="form-select">
                    <option value="">All Authors</option>

                    @foreach($authors as $author)
                    <option value="{{ $author->id }}"
                        {{ request('author') == $author->id ? 'selected' : '' }}>
                        {{ $author->name }}
                    </option>
                    @endforeach

                </select>
            </div>

            {{-- category --}}
            <div class="col-md-3">
                <select name="category" class="form-select">

                    <option value="">All Categories</option>

                    <option value="none"
                        {{ request('category') === 'none' ? 'selected' : '' }}>
                        No Category
                    </option>

                    @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach

                </select>
            </div>

            {{-- buttons --}}
            <div class="col-md-2">
                <button type="submit" class="btn btn-pink">
                    Filter
                </button>

                <a href="{{ route('blogs.index') }}"
                    class="btn btn-outline-secondary">
                    Clear
                </a>
            </div>

        </div>

    </form>

    {{-- blog table --}}
    <div class="card border-0 shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Tags</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($blogs as $blog)

                    <tr>

                        {{-- Title --}}
                        <td>{{ $blog->title }}</td>

                        {{-- Description --}}
                        <td>{{ $blog->description }}</td>

                        {{-- Author --}}
                        <td>{{ $blog->user->name ?? 'Unknown' }}</td>


                        {{-- Category --}}
                        <td>
                            @if($blog->category)
                            <span class="badge rounded-pill"
                                style="background-color: #F8E8ED; color: #873B57;">
                                {{ $blog->category->name }}
                            </span>
                            @else
                            <span class="text-muted small">
                                No Category
                            </span>
                            @endif
                        </td>

                        {{-- Tags --}}
                        <td>
                            @forelse($blog->tags as $tag)

                            <span class="badge rounded-pill mb-1"
                                style="background-color: #F8E8ED; color: #873B57;">
                                {{ $tag->name }}
                            </span>

                            @empty

                            <span class="text-muted small">
                                No tags
                            </span>

                            @endforelse
                        </td>

                        {{-- Created Date --}}
                        <td>
                            {{ $blog->created_at ? $blog->created_at->format('M j, Y') : '' }}
                        </td>

                        {{-- Action Buttons --}}
                        <td>

                            <a href="{{ route('blogs.show', $blog->id) }}"
                                class="btn btn-sm btn-outline-pink mb-1">
                                View
                            </a>

                            <a href="{{ route('blogs.edit', $blog->id) }}"
                                class="btn btn-sm btn-outline-pink mb-1">
                                Edit
                            </a>

                            <button type="button"
                                class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteConfirmationModal"
                                data-delete-url="{{ route('blogs.destroy', $blog->id) }}"
                                data-delete-title="Delete Blog"
                                data-delete-message="Are you sure you want to move this blog to Trash? You can restore this blog later."
                                data-delete-button="Move to Trash">
                                Delete
                            </button>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            @if(request('q') || request('author') || request('category')) No blogs found matching your filters.
                            @else
                            No stories yet. How terribly quiet.
                            @endif
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>
</div>
{{-- pagination --}}
<div class="d-flex justify-content-center mt-4">
    {{ $blogs->links('pagination::bootstrap-5') }}
</div>

{{-- reusable delete confirmation modal --}}
@include('partials.delete-confirmation')

@endsection