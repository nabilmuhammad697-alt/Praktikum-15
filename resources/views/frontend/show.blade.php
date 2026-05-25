@extends('layouts.app')

@section('content')

<div class="container mt-5">

    {{-- Gambar Cover --}}
    <div class="mb-4">
        <img
            src="{{ asset('storage/' . $article->image) }}"
            alt="{{ $article->title }}"
            class="img-fluid rounded w-100"
            style="max-height:500px; object-fit:cover;"
        >
    </div>

    {{-- Judul --}}
    <h1 class="fw-bold mb-3">
        {{ $article->title }}
    </h1>

    {{-- Kategori --}}
    <div class="mb-3">
        <span class="badge bg-primary">
            {{ $article->category->name }}
        </span>
    </div>

    {{-- Tags --}}
    <div class="mb-4">
        @foreach($article->tags as $tag)
            <span class="badge bg-secondary">
                #{{ $tag->name }}
            </span>
        @endforeach
    </div>

    {{-- Isi Artikel --}}
    <div class="mb-5" style="line-height:1.9;">
        {!! nl2br(e($article->content)) !!}
    </div>

    {{-- Profil Penulis --}}
    <div class="card shadow border-0">
        <div class="card-body">

            <h4 class="mb-4">
                Profil Penulis
            </h4>

            <p>
                <strong>Nama Penulis:</strong><br>
                {{ $article->user->name }}
            </p>

            <p>
                <strong>Nomor Telepon:</strong><br>
                {{ $article->user->phone ?? '-' }}
            </p>

            <p>
                <strong>Biografi Penulis:</strong><br>
                {{ $article->user->bio ?? '-' }}
            </p>

        </div>
    </div>

</div>

@endsection
