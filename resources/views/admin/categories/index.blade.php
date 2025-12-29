@extends('admin.layout')

@section('content')
    <div class="container">
        <h2>Categories</h2>
        <form method="GET" action="{{ route('admin.categories.index') }}" class="mb-3 d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Search Category..."
                value="{{ request()->search }}">
            <button type="submit" class="btn btn-primary me-2">Search</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Reset</a>
        </form>


        {{-- <a href="{{ route('admin.categories.create') }}" class="btn btn-success mb-3">Add Category</a>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left-circle"></i> Back to Products
        </a> --}}

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            @foreach ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>
                        @if ($category->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @elseif ($category->status === 'inactive')
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                            style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete this category?')" class="btn btn-danger btn-sm">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>

        <div class="mt-3">
            {{ $categories->links() }}
        </div>
    </div>
@endsection