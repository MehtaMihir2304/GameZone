<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">

<!-- Sidebar Styling -->
<style>
    .nav-pills {
        font-family: 'Rajdhani', sans-serif;
        font-size: 1.05rem;
    }

    .nav-link {
        color: #f8f9fa;
        background-color: transparent;
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 6px;
        transition: all 0.2s ease-in-out;
    }

    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
        transform: scale(1.02);
    }

    .nav-link i {
        margin-right: 8px;
        font-size: 1.1rem;
    }

    .nav-link.active {
        background: linear-gradient(135deg, #00c6ff, #0072ff);
        color: white;
        box-shadow: 0 0 10px rgba(0, 114, 255, 0.6);
        font-weight: bold;
    }

    .nav .collapse .nav-link {
        padding-left: 2.5rem;
        font-size: 0.95rem;
    }

    .nav .collapse .nav-link i {
        font-size: 1rem;
    }

    .nav-item .collapse {
        padding-left: 0.3rem;
    }
</style>

<ul class="nav nav-pills flex-column w-100">

    <li>
        <a href="{{ route('admin.dashboard') }}"
            class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
    </li>

    <!-- Products -->
    <li class="nav-item">
        <a class="nav-link dropdown-toggle {{ request()->is('admin/products*') ? 'active' : '' }}"
            data-bs-toggle="collapse" href="#productsSubmenu"
            aria-expanded="{{ request()->is('admin/products*') ? 'true' : 'false' }}">
            <i class="bi bi-box-seam"></i> Products
        </a>
        <div class="collapse {{ request()->is('admin/products*') ? 'show' : '' }}" id="productsSubmenu">
            <ul class="nav flex-column ms-3">
                <li><a href="{{ route('admin.products.index') }}"
                        class="nav-link {{ request()->is('admin/products') ? 'active' : '' }}"><i
                            class="bi bi-list-ul"></i> All Products</a></li>
                <li><a href="{{ route('admin.products.create') }}"
                        class="nav-link {{ request()->is('admin/products/create') ? 'active' : '' }}"><i
                            class="bi bi-plus-circle"></i> Add Product</a></li>
            </ul>
        </div>
    </li>

    <!-- Sizes -->
    <li class="nav-item">
        <a class="nav-link dropdown-toggle {{ request()->is('admin/sizes*') ? 'active' : '' }}"
            data-bs-toggle="collapse" href="#sizesSubmenu"
            aria-expanded="{{ request()->is('admin/sizes*') ? 'true' : 'false' }}">
            <i class="bi bi-aspect-ratio"></i> Sizes
        </a>
        <div class="collapse {{ request()->is('admin/sizes*') ? 'show' : '' }}" id="sizesSubmenu">
            <ul class="nav flex-column ms-3">
                <li><a href="{{ route('admin.sizes.index') }}"
                        class="nav-link {{ request()->is('admin/sizes') ? 'active' : '' }}"><i
                            class="bi bi-list-ul"></i> All Sizes</a></li>
                <li><a href="{{ route('admin.sizes.create') }}"
                        class="nav-link {{ request()->is('admin/sizes/create') ? 'active' : '' }}"><i
                            class="bi bi-plus-circle"></i> Add Size</a></li>
            </ul>
        </div>
    </li>

    <!-- Categories -->
    <li class="nav-item">
        <a class="nav-link dropdown-toggle {{ request()->is('admin/categories*') ? 'active' : '' }}"
            data-bs-toggle="collapse" href="#categoriesSubmenu"
            aria-expanded="{{ request()->is('admin/categories*') ? 'true' : 'false' }}">
            <i class="bi bi-tags-fill"></i> Categories
        </a>
        <div class="collapse {{ request()->is('admin/categories*') ? 'show' : '' }}" id="categoriesSubmenu">
            <ul class="nav flex-column ms-3">
                <li><a href="{{ route('admin.categories.index') }}"
                        class="nav-link {{ request()->is('admin/categories') ? 'active' : '' }}"><i
                            class="bi bi-list-ul"></i> All Categories</a></li>
                <li><a href="{{ route('admin.categories.create') }}"
                        class="nav-link {{ request()->is('admin/categories/create') ? 'active' : '' }}"><i
                            class="bi bi-plus-circle"></i> Add Category</a></li>
            </ul>
        </div>
    </li>

    <!-- Colors -->
    <li class="nav-item">
        <a class="nav-link dropdown-toggle {{ request()->is('admin/colors*') ? 'active' : '' }}"
            data-bs-toggle="collapse" href="#colorsSubmenu"
            aria-expanded="{{ request()->is('admin/colors*') ? 'true' : 'false' }}">
            <i class="bi bi-palette-fill"></i> Colors
        </a>
        <div class="collapse {{ request()->is('admin/colors*') ? 'show' : '' }}" id="colorsSubmenu">
            <ul class="nav flex-column ms-3">
                <li><a href="{{ route('admin.colors.index') }}"
                        class="nav-link {{ request()->is('admin/colors') ? 'active' : '' }}"><i
                            class="bi bi-list-ul"></i> All Colors</a></li>
                <li><a href="{{ route('admin.colors.create') }}"
                        class="nav-link {{ request()->is('admin/colors/create') ? 'active' : '' }}"><i
                            class="bi bi-plus-circle"></i> Add Color</a></li>
            </ul>
        </div>
    </li>

    <!-- Orders -->
    <li>
        <a href="{{ url('admin/orders') }}"
            class="nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
            <i class="bi bi-receipt-cutoff"></i> Customer Orders
        </a>
    </li>

    <!-- User Info -->
    <li class="nav-item">
        <a class="nav-link dropdown-toggle {{ request()->is('admin/usersinfo*') ? 'active' : '' }}"
            data-bs-toggle="collapse" href="#userinfoSubmenu"
            aria-expanded="{{ request()->is('admin/usersinfo*') ? 'true' : 'false' }}">
            <i class="bi bi-person-lines-fill"></i> User Information
        </a>
        <div class="collapse {{ request()->is('admin/usersinfo*') ? 'show' : '' }}" id="userinfoSubmenu">
            <ul class="nav flex-column ms-3">
                <li><a href="{{ route('admin.usersinfo.index') }}"
                        class="nav-link {{ request()->is('admin/usersinfo') ? 'active' : '' }}"><i
                            class="bi bi-list-ul"></i> View Users Info</a></li>
                <li><a href="{{ route('admin.usersinfo.create') }}"
                        class="nav-link {{ request()->is('admin/usersinfo/create') ? 'active' : '' }}"><i
                            class="bi bi-plus-circle"></i> Add User Info</a></li>
            </ul>
        </div>
    </li>
</ul>
