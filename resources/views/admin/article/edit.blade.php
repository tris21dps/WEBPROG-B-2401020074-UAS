@extends('admin.layouts.app')

@section('content')
<h2 class="mb-4">Edit Article News</h2>

<div class="card card-dark p-4">
<form action="{{ route('admin.article.update', $article->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control bg-dark text-white border-0"
           value="{{ $article->title }}">
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control bg-dark text-white border-0"
               value="{{ $article->category }}">
    </div>


    <div class="col-md-6 mb-3">
        <label class="form-label">Featured</label>
        <select name="featured" class="form-select bg-dark text-white border-0">
            <option {{ $article->featured ? 'selected':'' }}>Yes</option>
            <option {{ !$article->featured ? 'selected':'' }}>No</option>
        </select>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Image</label>
    <input type="file" name="image" class="form-control bg-dark text-white border-0">
    <small>Current: {{ $article->image }}</small>
</div>

<div class="mb-3">
    <label class="form-label">Content</label>
    <textarea rows="6" name="content" class="form-control bg-dark text-white border-0">{{ $article->content }}</textarea>
</div>

<button class="btn btn-warning">Update</button>
<a href="{{ route('admin.article.index') }}" class="btn btn-secondary">Cancel</a>

</form>
</div>
@endsection