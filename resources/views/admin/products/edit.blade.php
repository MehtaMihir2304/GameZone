@extends('admin.layout')

@section('content')
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-pencil-square"></i> Edit Product</h2>
            <a class="btn btn-secondary" href="{{ route('admin.products.index') }}">
                <i class="bi bi-arrow-left-circle"></i> Back
            </a>
        </div>

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong><i class="bi bi-exclamation-triangle-fill"></i> Whoops!</strong> There were some problems with your
                input.
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm rounded">
            <div class="card-body">
                <form action="{{ route('admin.products.update', $product->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div class="mb-3">
                        <label class="form-label"><strong>Name:</strong></label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control"
                            placeholder="Enter product name" required>
                    </div>

                    {{-- Detail --}}
                    <div class="mb-3">
                        <label class="form-label"><strong>Detail:</strong></label>
                        <textarea class="form-control" name="detail" rows="5" placeholder="Enter product details"
                            required>{{ old('detail', $product->detail) }}</textarea>
                    </div>

                    {{-- Price --}}
                    <div class="mb-3">
                        <label class="form-label"><strong>Price:</strong></label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control"
                            step="0.01" min="0" placeholder="Enter product price" required>
                    </div>

                    {{-- Product Images --}}
                    <div class="mb-3">
                        <label for="imageInput" class="form-label"><strong>Product Images:</strong></label>

                        <div id="imageInputsContainer"></div>

                        <button type="button" id="addImageBtn" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-plus-circle"></i> Add Product Images
                        </button>

                        {{-- Existing Images with Remove Button --}}
                        @if ($product->image)
                            <div class="mt-3">
                                <strong>Current Image(s):</strong>
                                <div class="row g-3" id="existingImagesContainer">
                                    @foreach (explode(',', $product->image) as $img)
                                        @php $trimmed = trim($img); @endphp
                                        <div class="col-md-3 position-relative" id="existing-{{ $loop->index }}">
                                            <img src="{{ asset('images/' . $trimmed) }}" class="img-thumbnail"
                                                style="height: 150px; object-fit: cover;">

                                            <button type="button"
                                                class="btn btn-danger btn-sm position-absolute top-0 end-0 m-1 rounded-circle"
                                                style="width: 28px; height: 28px; padding: 0;"
                                                onclick="removeExistingImage('{{ $loop->index }}', '{{ $trimmed }}')">
                                                &times;
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                        @endif

                            <input type="hidden" name="remove_images" id="removeImagesField">


                            {{-- Preview Newly Selected Images --}}
                            <div class="mb-3 text-center">
                                <div id="imagePreviewContainer" class="row g-3 mt-2"></div>
                            </div>



                            {{-- Size --}}
                            <div class="mb-3">
                                <label for="size" class="form-label"><strong>Size:</strong></label>
                                @php
                                    $sizesInput = old('size', $product->size ?? '');
                                    $selectedSizes = is_array($sizesInput) ? $sizesInput : explode(',', $sizesInput);
                                @endphp

                                <select name="size[]" id="size" class="selectpicker form-control" multiple
                                    data-live-search="true" title="Select Sizes" required>
                                    @foreach ($sizes as $size)
                                        <option value="{{ $size->id }}" {{ in_array($size->id, $selectedSizes) ? 'selected' : '' }}>
                                            {{ $size->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Category --}}
                            <div class="mb-3">
                                <label for="category" class="form-label"><strong>Category:</strong></label>
                                <select name="category" id="category" class="form-select" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" {{ (string) old('category', $product->category) === (string) $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            {{-- Color --}}
                            <div class="mb-3">
                                <label for="color" class="form-label"><strong>Color:</strong></label>
                                @php
                                    $colorsInput = old('color', $product->color ?? '');
                                    $selectedColors = is_array($colorsInput) ? $colorsInput : explode(',', $colorsInput);
                                @endphp

                                <select name="color[]" id="color" class="selectpicker form-control" multiple
                                    data-live-search="true" title="Select Colors" required>
                                    @foreach ($colors as $color)
                                        <option value="{{ $color->id }}" {{ in_array($color->id, $selectedColors) ? 'selected' : '' }}>
                                            {{ $color->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Status --}}
                            <div class="mb-3">
                                <label for="status" class="form-label"><strong>Status:</strong></label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="">-- Select Status --</option>
                                    <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>
                                        Inactive</option>
                                </select>
                            </div>


                            {{-- Submit --}}
                            <div class="text-center">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i> Update Product
                                </button>
                            </div>
                </form>
            </div>
        </div>

    </div>

    {{-- Image Preview Script --}}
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

                removeBtn.onclick = function () {
                    document.getElementById(inputId)?.remove(); // remove hidden input
                    col.remove(); // remove preview
                };

                col.appendChild(removeBtn);
                col.appendChild(img);

                document.getElementById('imagePreviewContainer').appendChild(col);
            };
            reader.readAsDataURL(file);
        }

        // Init add button
        document.getElementById('addImageBtn').addEventListener('click', addImageInput);
            let removeImages = [];

        function removeExistingImage(index, filename) {
            const element = document.getElementById('existing-' + index);
            if (element) {
                element.remove();
                removeImages.push(filename);
                document.getElementById('removeImagesField').value = removeImages.join(',');
            }
        }
    </script>
@endsection