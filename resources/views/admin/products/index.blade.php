@extends('admin.layout')

@section('content')
    <div class="container mt-4">
        <h2><i class="bi bi-box-seam-fill"></i> Product Management</h2>

        <!-- Search Form -->
        <form action="{{ route('admin.products.index') }}" method="GET" class="row gy-2 gx-2 align-items-end mb-4">
            <div class="col-md-6 col-lg-4">
                <label for="search" class="form-label fw-semibold">Search Products</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" class="form-control"
                    placeholder="Name, detail, size, color, category...">
            </div>
            <div class="col-md-6 col-lg-4 text-md-end">
                <button type="submit" class="btn btn-primary me-2">
                    <i class="bi bi-search"></i> Search
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Reset
                </a>
            </div>
        </form>

        <div class="mb-4">
            <div class="row g-3 align-items-center justify-content-between flex-wrap">

                <!-- Import Form -->
                <div class="col-md-auto">
                    <form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data"
                        class="d-flex flex-wrap gap-2 align-items-center">
                        @csrf
                        <input type="file" name="import_file" class="form-control form-control-sm" required>
                        <button class="btn btn-success btn-sm">
                            <i class="bi bi-upload"></i> Import
                        </button>
                    </form>
                </div>

                <!-- Export Button -->
                <div class="col-md-auto text-md-end">
                    <a href="{{ route('admin.products.export') }}" class="btn btn-info btn-sm">
                        <i class="bi bi-download"></i> Export Products
                    </a>
                </div>

            </div>
        </div>



        <!-- Success Message -->
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill"></i> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Products Table -->
        <div class="card shadow-sm rounded">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    @php
                        $currentSort = request('sort');
                        $currentDirection = request('direction') === 'asc' ? 'desc' : 'asc';
                    @endphp

                    <thead class="table-light">
                        <tr>
                            <th>
                                <a href="{{ route('admin.products.index', ['sort' => 'id', 'direction' => ($currentSort === 'id' && request('direction') === 'asc') ? 'desc' : 'asc'] + request()->except(['sort', 'direction', 'page'])) }}"
                                    class="text-decoration-none">
                                    #
                                    @if(request('sort') === 'id')
                                        <i class="bi bi-caret-{{ request('direction') === 'asc' ? 'up' : 'down' }}-fill"></i>
                                    @endif
                                </a>
                            </th>
                            <th>
                                <a href="{{ route('admin.products.index', ['sort' => 'name', 'direction' => ($currentSort === 'name' && request('direction') === 'asc') ? 'desc' : 'asc'] + request()->except(['sort', 'direction', 'page'])) }}"
                                    class="text-decoration-none">
                                    Name
                                    @if(request('sort') === 'name')
                                        <i class="bi bi-caret-{{ request('direction') === 'asc' ? 'up' : 'down' }}-fill"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Details</th>
                            <th>Price</th>
                            <th>Image</th>
                            <th>Size</th>
                            <th>Category</th>
                            <th>Color</th>
                            <th>Status</th>
                            <th style="width: 220px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>{{ ++$i }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->detail }}</td>
                                <td>₹{{ number_format($product->price, 2) }}</td>
                                <td>
                                    @if($product->image)
                                        @foreach(explode(',', $product->image) as $img)
                                            <img src="{{ asset('images/' . $img) }}" alt="{{ $product->name }}" width="60" height="60"
                                                class="rounded mb-1 image-clickable" data-bs-toggle="modal" data-bs-target="#imageModal"
                                                data-image="{{ asset('images/' . $img) }}">
                                        @endforeach
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>

                                <td>
                                    @foreach($product->size_names as $size)
                                        <span class="badge bg-secondary">{{ $size }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($product->category_names as $category)
                                        <span class="badge bg-info text-dark">{{ $category }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @foreach($product->color_names as $color)
                                        <span class="badge bg-warning text-dark">{{ $color }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if ($product->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif ($product->status === 'inactive')
                                        <span class="badge bg-secondary">Inactive</span>
                                    @elseif ($product->status === 'deleted')
                                        <span class="badge bg-danger">Deleted</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.products.show', $product->id) }}"
                                            class="btn btn-primary btn-sm">
                                            <i class="bi bi-eye-fill"></i> Show
                                        </a>
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash-fill"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {!! $products->links() !!}
        </div>
    </div>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-body text-center p-0">
                    <img id="modalImage" src="" alt="Full Size" class="img-fluid rounded"
                        style="max-height: 80vh; width: auto;">
                </div>
            </div>
        </div>
    </div>

    <!-- JS to handle image preview -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll('.image-clickable').forEach(img => {
                img.addEventListener('click', () => {
                    document.getElementById('modalImage').src = img.dataset.image;
                });
            });
        });
    </script>
@endsection