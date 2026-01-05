@extends('admin.layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Article News</h2>
    <a href="{{ route('admin.article.create') }}" class="btn btn-warning">
        New article news
    </a>
</div>

<div class="card card-dark p-3">
    <table class="table table-dark table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Featured</th>
                <th width="100">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($news as $item)
            <tr>
                <td>{{ $item->title }}</td>
                <td>{{ ucfirst($item->category) }}</td>
                <td>
                    @if($item->featured ?? false)
                        <span class="badge bg-success">featured</span>
                    @else
                        <span class="badge bg-secondary">-</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.article.edit', $item->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>

                    <form action="{{ route('admin.article.delete', $item->id) }}" method="POST" class="d-inline">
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
