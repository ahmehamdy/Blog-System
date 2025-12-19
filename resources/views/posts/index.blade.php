@extends('layouts.app')

@section('content')
    <h1>All Posts</h1>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <ul class="posts-list">
        @foreach($posts as $post)
            <li>
                <a href="{{ route('posts.show', $post->id) }}">
                    {{ $post->title }}
                </a>
            </li>
        @endforeach
    </ul>
@endsection
