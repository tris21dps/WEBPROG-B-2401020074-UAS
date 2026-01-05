@extends('admin.layouts.app')

@section('content')
<h2 class="mb-4">Create Article News</h2>

<div class="card card-dark p-4">
    
@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

    <form action="{{ route('admin.article.store') }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" 
                    name="title"
                    class="form-control bg-dark text-white border-0"
                    value="{{ old('title') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Thumbnail</label>
            <input type="file" 
                    name="image"
                    class="form-control bg-dark text-white border-0">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select bg-dark text-white border-0">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->category }}">
                            {{ ucfirst($cat->category) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Featured</label>
                <select name="featured" class="form-select bg-dark text-white border-0">
                    <option value="No">No</option>
                    <option value="Yes">Yes</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content"
                rows="6"
                class="form-control bg-dark text-white border-0">{{ old('content') }}</textarea>
        </div>

        <button type="submit" class="btn btn-warning">Create</button>
        <a href="{{ route('admin.article.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
