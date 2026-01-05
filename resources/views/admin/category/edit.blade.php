@extends('admin.layouts.app')

@section('content')
<h2 class="mb-4">Edit Category</h2>

<div class="card card-dark p-4">
<form action="{{ route('admin.category.update',$category->id) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
    <label class="form-label">Category Name</label>
    <input type="text" name="name" class="form-control bg-dark text-white border-0"
           value="{{ $category->name }}">
</div>

<button class="btn btn-warning">Update</button>
<a href="{{ route('admin.category.index') }}" class="btn btn-secondary">Cancel</a>

</form>
</div>
@endsection