@extends('layouts.app')

@section('content')
    <h1>Edit Post</h1>

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}">

            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label>Content</label>
            <textarea name="content">{{ old('content', $post->content) }}</textarea>

            @error('content')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Update</button>
        <a href="{{ route('posts.index') }}">Cancel</a>
    </form>
@endsection
