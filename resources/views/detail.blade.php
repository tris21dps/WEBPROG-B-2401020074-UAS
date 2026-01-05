@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h2>{{ $article['title'] }}</h2>
        <p class="text-muted small">
            {{ ucfirst($article['category']) }} | {{ $article['date'] }} | Oleh {{ $article['author'] }}
        </p>
        <img src="{{ asset('images/'.$article['image']) }}" class="img-fluid mb-3" alt="{{ $article['title'] }}">
        <p>{{ $article['content'] }}</p>
        <a href="javascript:history.back()" class="btn btn-secondary mt-3">← Kembali</a>
    </div>
@endsection
