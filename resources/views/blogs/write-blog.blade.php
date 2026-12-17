@extends('layouts.layout')

@section('content')

<div class="container py-4">

    <h2 class="mb-2">Got Something to Spill?</h2>

    <p class="text-muted mb-4">
        Every secret has a story. Go on, we're listening.
    </p>

    {{-- success message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- blog form --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('blogs.store') }}" method="POST" id="blogForm">

                @csrf

                {{-- author --}}
                <div class="mb-3">
                    <label class="form-label">Author</label>

                    <select name="user_id" class="form-select">
                        <option value="">Select an author</option>

                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('user_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Title --}}
                <div class="mb-3">
                    <label class="form-label">Title</label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        placeholder="Give us a headline worth talking about..."
                        value="{{ old('title') }}"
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
                        placeholder="A little preview of what's to come..."
                    >{{ old('description') }}</textarea>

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
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                    {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}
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

                {{-- rich text body --}}
                <div class="mb-4">
                    <label class="form-label">Body</label>

                    <div id="blogEditor" style="min-height: 250px; background-color: white;">
                        {!! old('body') !!}
                    </div>

                    <input
                        type="hidden"
                        name="body"
                        id="blogBody"
                        value="{{ old('body') }}"
                    >

                    @error('body')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- submit button --}}
                <button type="submit" class="btn btn-pink">
                    Publish the Story
                </button>

                <a href="{{ route('blogs.index') }}"
                   class="btn btn-outline-secondary ms-2">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const editor = new Quill('#blogEditor', {
            theme: 'snow',
            placeholder: "Don't leave out the details. Spill it all...",
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link'],
                    ['clean']
                ]
            }
        });

        const blogForm = document.getElementById('blogForm');
        const blogBody = document.getElementById('blogBody');

        blogForm.addEventListener('submit', function () {
            blogBody.value = editor.root.innerHTML;
        });

    });
</script>

@endsection
