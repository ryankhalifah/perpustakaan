@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex" method="GET" action="{{ route('books.index') }}">
        <input name="q" class="form-control me-2" value="{{ $q ?? '' }}" placeholder="Cari judul / penulis">
        <button class="btn btn-outline-primary">Cari</button>
    </form>
    <a href="{{ route('books.create') }}" class="btn btn-primary">Tambah Buku</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Cover</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
        <tr>
            <td>{{ $loop->iteration + ($books->currentPage()-1)*$books->perPage() }}</td>
            <td>
                @if($book->cover)
                <img src="{{ asset('storage/'.$book->cover) }}" alt="cover" style="width:60px;height:auto;">
                @else
                -
                @endif
            </td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->year }}</td>
            <td>
                <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-info">Lihat</a>
                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus buku?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $books->withQueryString()->links() }}
@endsection
