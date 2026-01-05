@extends('layouts.app')

@section('content')
<h3>Edit Buku</h3>

<form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}">
        @error('title') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}">
        @error('author') <div class="text-danger">{{ $message }}</div> @enderror
