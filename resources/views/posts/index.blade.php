@extends('layouts.app')

@section('content')

<h1 class="mb-4">Data Posts</h1>

<a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">
    Tambah Post
</a>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th width="50">No</th>
            <th>Title</th>
            <th>Content</th>
            <th width="200">Action</th>
        </tr>
    </thead>

    <tbody>

    @forelse($posts as $post)

        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $post->title }}</td>

            <td>{{ $post->content }}</td>

            <td>
                <a href="{{ route('posts.edit', $post->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('posts.destroy', $post->id) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin hapus data?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>

    @empty

        <tr>
            <td colspan="4" class="text-center">
                Data kosong
            </td>
        </tr>

    @endforelse

    </tbody>
</table>

@endsection