@extends('admin.layouts.app')

@section('content')
<h2 class="mb-4">Dashboard</h2>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card card-dark p-3">
            <h6>Welcome</h6>
            <p class="mb-0">{{ Auth::user()->name }}</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-dark p-3">
            <h6>Total Articles</h6>
            <h3>{{ $total_news }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-dark p-3">
            <h6>Categories</h6>
            <h3>{{ $total_category }}</h3>
        </div>
    </div>
</div>
@endsection
