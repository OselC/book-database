@extends('layout.master')
@section('title', 'Update Page')

@section('content')
<h1>Update Page</h1>

<!-- /resources/views/post/create.blade.php -->

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Create Post Form -->

<form action="{{ route('update', $book->id) }}" method="POST">
    @csrf
    @method('PATCH')
    <div class="mb3">
        <label for="title_book">Title</label>
        <input type="text" class="form-control" name="title" value="{{ $book->title }}">
    </div>

    <div class="mb3">
        <label for="author_book">Author</label>
        <input type="text" class="form-control" name="author" value="{{ $book->author }}">
    </div>

    <div class="mb3">
        <label for="publisher_book">Publisher</label>
        <input type="text" class="form-control" name="publisher" value="{{ $book->publisher }}">
    </div>

    <div class="mb3">
        <label for="year_book">Year</label>
        <input type="text" class="form-control" name="year" value="{{ $book->year }}">
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>

</form>

@endsection
