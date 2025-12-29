@extends('customer.layout')

@section('content')

<!-- Orbitron Font -->
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
        background-size: 400% 400%;
        animation: shiftBackground 15s ease infinite;
        font-family: 'Rajdhani', sans-serif;
        color: #ffffff;
    }

    @keyframes shiftBackground {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    h2 {
        font-weight: bold;
        color: #00ffe0;
        text-shadow: 0 0 10px #00ffe0;
    }

    .card {
        background: rgba(0, 0, 0, 0.8);
        border: 2px solid #00ffe0;
        border-radius: 1rem;
        box-shadow: 0 0 20px rgba(0, 255, 224, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: scale(1.03);
        box-shadow: 0 0 25px #00ffe0;
    }

    .card-title {
        color: #00ffe0;
        font-weight: bold;
    }

    .card-text,
    .badge,
    .form-label {
        color: #ccc;
    }

    .badge {
        background-color: #3333ff;
        padding: 0.4rem 0.6rem;
        font-size: 0.8rem;
        border-radius: 0.5rem;
    }

    .btn-warning {
        background: linear-gradient(to right, #ff00cc, #3333ff);
        color: #fff;
        font-weight: bold;
        border: none;
        border-radius: 50px;
        box-shadow: 0 0 10px #ff00cc;
    }

    .btn-warning:hover {
        box-shadow: 0 0 25px #ff00cc, 0 0 30px #3333ff;
        transform: scale(1.05);
    }

    .custom-select-sm {
        font-size: 0.9rem;
        background-color: #1f1f2e;
        color: #ffffff;
        border: 1px solid #00ffe0;
        border-radius: 0.5rem;
        transition: all 0.3s ease;
    }

    .custom-select-sm:focus {
        background-color: #0f0f1f;
        box-shadow: 0 0 10px #00ffe0;
    }

    .carousel-inner {
        border-bottom: 2px solid #00ffe0;
        border-radius: 10px 10px 0 0;
    }

    .product-image {
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-image:hover {
        transform: scale(1.05);
        box-shadow: 0 0 15px #00ffe0;
    }

    .alert-success {
        background-color: rgba(0, 255, 128, 0.2);
        border: 1px solid #00ffa5;
        color: #ccffe5;
    }

    .btn-close {
        filter: invert(1);
    }

    .modal-content {
        background-color: transparent;
        border: none;
        box-shadow: none;
    }

    #modalImage {
        border-radius: 1rem;
        border: 3px solid #00ffe0;
        box-shadow: 0 0 20px #00ffe0;
    }
</style>

<div class="container mt-5">
    <h2 class="text-center mb-5"><i class="bi bi-controller me-2"></i>GameZone Products</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-4 mb-4 d-flex">
                <div class="card h-100 w-100">
                    @php
                        $images = explode(',', $product->image);
                        $carouselId = 'carousel-' . $product->id;
                    @endphp

                    @if(count($images))
                        <div id="{{ $carouselId }}" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner" style="height: 200px; overflow: hidden;">
                                @foreach ($images as $index => $img)
                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                        <img src="{{ asset('images/' . $img) }}" class="d-block w-100 product-image"
                                            style="height: 100%; object-fit: cover;" alt="Product Image">
                                    </div>
                                @endforeach
                            </div>

                            @if(count($images) > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#{{ $carouselId }}" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#{{ $carouselId }}" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>
                            @endif
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ Str::limit($product->detail, 100) }}</p>
                        <p><strong>Price:</strong> ₹{{ number_format($product->price, 2) }}</p>

                        <p><strong>Category:</strong>
                            @foreach(explode(',', $product->category) as $categoryId)
                                <span class="badge">{{ \App\Models\Category::find($categoryId)?->name ?? 'N/A' }}</span>
                            @endforeach
                        </p>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                            @csrf

                            <div class="mb-2">
                                <label class="form-label"><i class="bi bi-arrows-angle-expand"></i> Choose Size</label>
                                <select name="selected_size" class="form-select custom-select-sm" required>
                                    <option value="" disabled selected>Select Size</option>
                                    @foreach(explode(',', $product->size) as $sizeId)
                                        @php $size = \App\Models\Size::find($sizeId); @endphp
                                        @if($size)
                                            <option value="{{ $size->id }}">{{ $size->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-palette-fill"></i> Choose Color</label>
                                <select name="selected_color" class="form-select custom-select-sm" required>
                                    <option value="" disabled selected>Select Color</option>
                                    @foreach(explode(',', $product->color) as $colorId)
                                        @php $color = \App\Models\Color::find($colorId); @endphp
                                        @if($color)
                                            <option value="{{ $color->id }}">{{ $color->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-warning w-100">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $products->links() }}
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <img id="modalImage" src="" class="w-100 rounded shadow" style="max-height: 90vh; object-fit: contain;" alt="Zoomed Image">
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.carousel-item img').forEach(image => {
        image.addEventListener('click', function () {
            const modalImage = document.getElementById('modalImage');
            modalImage.src = this.src;
            const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            imageModal.show();
        });
    });
</script>

@endsection
