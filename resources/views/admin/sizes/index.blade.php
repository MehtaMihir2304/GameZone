@extends('admin.layout')

@section('content')
    <div class="container">
        <h2>Sizes</h2>
        <form method="GET" action="{{ route('admin.sizes.index') }}" class="mb-3 d-flex" role="search">
            <input type="text" name="search" class="form-control me-2" placeholder="Search size..."
                value="{{ request()->search }}">
            <button type="submit" class="btn btn-primary me-2">Search</button>
            <a href="{{ route('admin.sizes.index') }}" class="btn btn-secondary">Reset</a>
        </form>


        {{-- <a href="{{ route('admin.sizes.create') }}" class="btn btn-success mb-3">Add Size</a> --}}
        {{-- <a href="{{ route('admin.products.index') }}" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left-circle"></i> Back to Products
        </a> --}}

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Size Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            @foreach ($sizes as $size)
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>{{ $size->name }}</td>
                    <td>
                        @if ($size->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @elseif ($size->status === 'inactive')
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.sizes.edit', $size->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.sizes.destroy', $size->id) }}" method="POST" style="display:inline-block">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete this size?')" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>

        <div class="mt-3">
            {{ $sizes->links() }}
        </div>
    </div>
@endsection