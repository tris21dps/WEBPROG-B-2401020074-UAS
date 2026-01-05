@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Category</h2>
    <a href="{{ route('admin.category.create') }}" class="btn btn-warning">
        New Category
    </a>
</div>

<div class="card card-dark p-3">
<table class="table table-dark table-hover align-middle mb-0">
    <thead>
        <tr>
            <th>Name</th>
            <th width="120">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $cat)
        <tr>
            <td>{{ $cat->name }}</td>
            <td>
                <a href="{{ route('admin.category.edit',$cat->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>

                <form action="{{ route('admin.category.delete',$cat->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection