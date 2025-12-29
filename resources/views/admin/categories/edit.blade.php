@extends('admin.layout')



@section('content')
    <div class="container">
        <h2>Edit Category</h2>

        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left-circle"></i> Back to List
        </a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Oops!</strong> Please fix the following errors:<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}">
            </div>
            <div class="mb-3">
                <label for="status" class="form-label fw-semibold">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="active" {{ (old('status', $category->status ?? '') == 'active') ? 'selected' : '' }}>Active
                    </option>
                    <option value="inactive" {{ (old('status', $category->status ?? '') == 'inactive') ? 'selected' : '' }}>
                        Inactive</option>
                    <option value="deleted" {{ (old('status', $category->status ?? '') == 'deleted') ? 'selected' : '' }}>
                        Deleted</option>
                </select>
            </div>

            <button type="submit" class="btn btn-warning">
                <i class="bi bi-pencil-square"></i> Update
            </button>
        </form>
    </div>
@endsection