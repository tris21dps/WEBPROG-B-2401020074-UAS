@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Kategori : {{ $category }}</h2>

    <div class="row">
        @forelse ($news as $item)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="{{ asset('images/'.$item['image']) }}" class="card-img-top" alt="{{ $item['title'] }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $item['title'] }}</h5>
                        <p class="card-text text-muted small">{{ $item['date'] }} | {{ $item['author'] }}</p>
                        <a href="/berita/{{ $item['slug'] }}" class="btn btn-outline-primary btn-sm">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        @empty
            <p>Tidak ada berita untuk kategori ini.</p>
        @endforelse
    </div>
@endsection
