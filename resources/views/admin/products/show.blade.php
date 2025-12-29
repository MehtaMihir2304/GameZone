@extends('admin.layout')

@section('content')
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-box-seam"></i> Product Details</h2>
            <a class="btn btn-secondary" href="{{ route('admin.products.index') }}">
                <i class="bi bi-arrow-left-circle"></i> Back
            </a>
        </div>

        <div class="card shadow rounded">
            <div class="card-body">
                <h4 class="card-title text-primary">
                    <i class="bi bi-tag"></i> {{ $product->name }}
                </h4>
                <hr>
                <p class="card-text">
                    <strong><i class="bi bi-info-circle"></i> Details:</strong><br>
                    {{ $product->detail }}
                </p>
                <p class="card-text mt-3">
                    <strong><i class="bi bi-currency-rupee"></i> Price:</strong><br>
                    ₹{{ number_format($product->price, 2) }}
                </p>

                @if($product->image)
                    <p class="card-text mt-3">
                        <strong><i class="bi bi-image"></i> Product Images:</strong><br>
                    <div class="row">
                        @foreach (explode(',', $product->image) as $img)
                            <div class="col-md-3 mb-2">
                                <img src="{{ asset('images/' . $img) }}" class="img-thumbnail" style="max-height: 150px;">
                            </div>
                        @endforeach
                    </div>
                    </p>
                @endif


                {{-- Size --}}
                <p class="card-text mt-3">
                    <strong><i class="bi bi-arrows-fullscreen"></i> Size:</strong><br>
                    @if(!empty($product->size_names))
                        {{ implode(', ', $product->size_names) }}
                    @else
                        <em>No size specified</em>
                    @endif
                </p>

                {{-- Category --}}
                <p class="card-text mt-3">
                    <strong><i class="bi bi-diagram-3"></i> Category:</strong><br>
                    @if(!empty($product->category_names))
                        {{ implode(', ', $product->category_names) }}
                    @else
                        <em>No category specified</em>
                    @endif
                </p>

                {{-- Color --}}
                <p class="card-text mt-3">
                    <strong><i class="bi bi-palette"></i> Color:</strong><br>
                    @if(!empty($product->color_names))
                        {{ implode(', ', $product->color_names) }}
                    @else
                        <em>No color specified</em>
                    @endif
                </p>

            </div>
        </div>

    </div>

    {{-- Image Preview Modal --}}
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Full Size" class="img-fluid rounded"
                        style="max-height: 500px; width: auto;">
                </div>
            </div>
        </div>
    </div>

    {{-- JS for modal image preview --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const img = document.querySelector('.image-clickable');
            const modalImage = document.getElementById('modalImage');

            if (img) {
                img.addEventListener('click', () => {
                    const imageUrl = img.getAttribute('data-image');
                    modalImage.src = imageUrl;
                });
            }
        });
    </script>
@endsection