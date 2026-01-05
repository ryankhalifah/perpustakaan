@extends('layouts.app')

@section('content')
<h3>Detail Buku</h3>

<div class="card mb-3" style="max-width: 600px;">
    <div class="row g-0">
        <div class="col-md-4">
            @if($book->cover)
            <img src="{{ asset('storage/'.$book->cover) }}" alt="cover" class="img-fluid rounded-start">
            @else
            <img src="https://via.placeholder.com/150x200?text=No+Cover" alt="no-cover" class="img-fluid rounded-start">
            @endif
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title">{{ $book->title }}</h5>
                <p class="card-text"><strong>Penulis:</strong> {{ $book->author }}</p>
                <p class="card-text"><strong>Penerbit:</strong> {{ $book->publisher ?? '-' }}
                    <
