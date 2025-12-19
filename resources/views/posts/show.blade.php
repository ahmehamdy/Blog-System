@extends('layouts.app')

@section('content')
    <h1>{{ $post->title }}</h1>
    <p>
        Written by: {{ $post->user->name }}
    </p>

    <p>{{ $post->content }}</p>

    <br>

    <a class="btn" href="{{ route('posts.index') }}">Back</a>
    @auth

    <a class="btn" href="{{ route('posts.edit', $post->id) }}">Edit</a>
    
    <form action="{{ route('posts.destroy',$post) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
    @endauth
@endsection
