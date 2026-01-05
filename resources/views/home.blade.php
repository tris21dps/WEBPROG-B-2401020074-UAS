@extends('layouts.app')

@section('content')
    <h2 class="mb-3">Berita Terbaru</h2>

    <!-- Slider Berita Utama -->
    <div id="highlightCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach ($news as $key => $item)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <img src="{{ asset('images/'.$item->image) }}" class="d-block w-100" alt="{{ $item->title }}">
                    <div class="carousel-caption bg-dark bg-opacity-50">
                        <h5>{{ $item->title }}</h5>
                        <a href="/berita/{{ $item->slug }}" class="btn btn-sm btn-light">Baca Selengkapnya</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Daftar Berita -->
    <div class="row">
        @foreach ($news as $item)
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="{{ asset('images/'.$item->image) }}" class="card-img-top" alt="{{ $item->title }}">
                    <div class="card-body">
                        <h5 class="card-title">{{ $item->title }}</h5>
                        <p class="card-text text-muted small">
                            {{ ucfirst($item->category) }} | {{ $item->date }}
                        </p>
                        <a href="/berita/{{ $item->slug }}" class="btn btn-primary btn-sm">
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection