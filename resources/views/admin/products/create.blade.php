@extends('admin.layout')

@section('content')
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-plus-circle"></i> Add New Product</h2>
            <a href="{{ route('admin.products.index') }}" class="btn btn-primary">
                <i class="bi bi-arrow-left-circle"></i> Back
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="bi bi-exclamation-triangle-fill"></i> Whoops!</strong> Please fix the following errors:
                <ul class="mt-2 mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm rounded">
            <div class="card-body">
                <form id="productForm" action="{{ route('admin.products.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label"><strong>Name:</strong></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <!-- Detail -->
                    <div class="mb-3">
                        <label class="form-label"><strong>Detail:</strong></label>
                        <textarea name="detail" class="form-control" rows="5" required></textarea>
                    </div>

                    <!-- Price -->
                    <div class="mb-3">
                        <label class="form-label"><strong>Price:</strong></label>
                        <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                    </div>

                    <!-- Add Image Button -->
                    <div class="mb-3">
                        <label class="form-label"><strong>Product Images:</strong></label><br>
                        <div id="imageInputsContainer"></div>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addImageInput()">
                            <i class="bi bi-plus-circle"></i> Add Product Image
                        </button>
                    </div>

                    <!-- Image Preview -->
                    <div class="mb-3 text-center">
                        <div id="imagePreviewContainer" class="row g-3 mt-3"></div>
                    </div>

                    <!-- Size, Category, Color, Status (same as before) -->
                    <div class="mb-3">
                        <label class="form-label"><strong>Size:</strong></label>
                        <select name="size[]" class="selectpicker form-control" multiple data-live-search="true" required>
                            @foreach ($sizes as $size)
                                <option value="{{ $size->id }}">{{ $size->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Category:</strong></label>
                        <select name="category" class="form-select" required>
                            <option value="">-- Select Category --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Color:</strong></label>
                        <select name="color[]" class="selectpicker form-control" multiple data-live-search="true" required>
                            @foreach ($colors as $color)
                                <option value="{{ $color->id }}">{{ $color->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>Status:</strong></label>
                        <select name="status" class="form-select" required>
                            <option value="">-- Select Status --</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <!-- Submit -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-save"></i> Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- JS for Image Input and Preview --}}
    <script>
        let imageCounter = 0;

        function addImageInput() {
            const container = document.getElementById('imageInputsContainer');
            const inputId = `imageInput_${imageCounter++}`;
            const input = document.createElement('input');

            input.type = 'file';
            input.name = 'images[]';
            input.accept = 'image/*';
            input.className = 'form-control mb-2';
            input.style.display = 'none';
            input.id = inputId;

            input.addEventListener('change', function () {
                if (this.files.length > 0) {
                    previewImage(this.files[0], inputId);
                }
            });

            container.appendChild(input);
            input.click(); // open file selector
        }

        function previewImage(file, inputId) {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                const col = document.createElement('div');
                col.className = 'col-md-3 position-relative';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail';
                img.style.maxHeight = '150px';
                img.style.objectFit = 'cover';

                // ❌ Remove Button
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.innerHTML = '&times;';
                removeBtn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0 m-1 rounded-circle';
                removeBtn.style.width = '28px';
                removeBtn.style.height = '28px';
                removeBtn.style.padding = '0';
                removeBtn.title = 'Remove this image';

                // On click remove preview + input
                removeBtn.onclick = function () {
                    document.getElementById(inputId)?.remove(); // remove file input
                    col.remove(); // remove preview
                };

                col.appendChild(removeBtn);
                col.appendChild(img);

                document.getElementById('imagePreviewContainer').appendChild(col);
            };
            reader.readAsDataURL(file);
        }
    </script>

@endsection