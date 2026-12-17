@extends('layouts.layout')

@section('content')

<div class="container py-4">

    <h2 class="mb-2">Time for a Rewrite?</h2>

    <p class="text-muted mb-4">
        Every story deserves a second look. Make your changes below.
    </p>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('blogs.update', $blog->id) }}" method="POST">

                @csrf
                @method('PUT')

                {{-- author --}}
                <div class="mb-3">
                    <label class="form-label">Author</label>

                    <select name="user_id" class="form-select">

                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                {{ old('user_id', $blog->user_id) == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('user_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- title --}}
                <div class="mb-3">
                    <label class="form-label">Title</label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title', $blog->title) }}"
                    >

                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="2"
                    >{{ old('description', $blog->description) }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- category --}}
                <div class="mb-3">
                    <label class="form-label">Category</label>

                    <select name="category_id" class="form-select">

                        <option value="">Select a category</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $blog->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('category_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- tags --}}
                <div class="mb-3">
                    <label class="form-label">Tags</label>

                    <p class="text-muted small">
                        Select one or more tags for your story.
                    </p>

                    <div class="d-flex flex-wrap gap-3">

                        @foreach($tags as $tag)

                            <div class="form-check">

                                <input
                                    type="checkbox"
                                    name="tags[]"
                                    value="{{ $tag->id }}"
                                    class="form-check-input"
                                    id="tag{{ $tag->id }}"
                                    {{ in_array($tag->id, old('tags', $selectedTags)) ? 'checked' : '' }}
                                >

                                <label
                                    class="form-check-label"
                                    for="tag{{ $tag->id }}"
                                >
                                    {{ $tag->name }}
                                </label>

                            </div>

                        @endforeach

                    </div>

                    @error('tags')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror

                    @error('tags.*')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- body --}}
                <div class="mb-4">
                    <label class="form-label">Body</label>

                    <textarea
                        name="body"
                        class="form-control"
                        rows="8"
                    >{{ old('body', $blog->body) }}</textarea>

                    @error('body')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- buttons --}}
                <button type="submit" class="btn btn-pink">
                    Save Changes
                </button>

                <a href="{{ route('blogs.index') }}"
                   class="btn btn-outline-secondary ms-2">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
