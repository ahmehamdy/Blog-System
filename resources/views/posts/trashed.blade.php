@extends('layouts.app')

@section('content')
<h2>Trash</h2>

@if($posts->count())
    <table>
        <tr>
            <th>Title</th>
            <th>Actions</th>
        </tr>

        @foreach($posts as $post)
        <tr>
            <td>{{ $post->title }}</td>
            <td>
                <!-- Restore -->
                <form action="{{ route('posts.restore', $post->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Restore</button>
                </form>

                <!-- Delete forever -->
                <form action="{{ route('posts.forceDelete', $post->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete Forever</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@else
    <p>No deleted posts.</p>
@endif
@endsection
