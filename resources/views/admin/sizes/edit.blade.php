@extends('admin.layout')

@section('content')
<div class="container">
    <h2>Edit Size</h2>

    <a href="{{ route('admin.sizes.index') }}" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left-circle"></i> Back to List
    </a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops!</strong> Please fix the following errors:
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.sizes.update', $size->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Size Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $size->name) }}">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="active" {{ old('status', $size->status) == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status', $size->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-warning">
            <i class="bi bi-pencil-square"></i> Update
        </button>
    </form>
</div>
@endsection
