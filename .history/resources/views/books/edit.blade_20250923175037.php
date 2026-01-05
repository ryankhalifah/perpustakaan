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
    </div>

    <div class="mb-3">
        <label>Penerbit</label>
        <input type="text" name="publisher" class="form-control" value="{{ old('publisher', $book->publisher) }}">
    </div>

    <div class="mb-3">
        <label>Tahun</label>
        <input type="number" name="year" class="form-control" value="{{ old('year', $book->year) }}">
    </div>

    <div class="mb-3">
        <label>ISBN</label>
        <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $book->isbn) }}">
    </div>

    <div class="mb-3">
        <label>Cover (gambar)</label>
        <input type="file" name="cover" class="form-control">
        @if($book->cover)
        <div class="mt-2">
            <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover Buku" width="120">
        </div>
        @endif
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control">{{ old('description', $book->description) }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
