<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hot Wheels Toys | Katalog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Hot Wheels Toys</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="#"><i class="bi bi-search"></i></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#"><i class="bi bi-person"></i></a>
        </li>
        @auth
          @unless(auth()->user()->isAdmin())
            <li class="nav-item">
              <button class="nav-link" data-bs-toggle="modal" data-bs-target="#wishlistModal">
                <i class="bi bi-cart"></i> Wishlist <span id="wishlist-count" class="badge bg-danger">0</span>
              </button>
            </li>
          @endunless
        @endauth
        <li class="nav-item">
          <span class="nav-link text-light">Halo, {{ Session::get('username') }}</span>
        </li>
        <li class="nav-item">
          <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="nav-link" style="background: none; border: none;"><i class="bi bi-box-arrow-right"></i> Logout</button>
          </form>
        </li>
        <li class="nav-item">
          <button class="nav-link" id="btn-theme"><i class="bi bi-moon-fill"></i> Mode Gelap</button>
        </li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero-section py-5">
  <div class="container position-relative z-2">
    <div class="row justify-content-center">
      <div class="col-md-8 text-center text-white">
        <h2 class="display-6 fw-semibold mb-4">What are you looking for?</h2>
        <div class="input-group mb-3">
          <input type="text" class="form-control form-control-lg" placeholder="Search Hot Wheels...">
          <button class="btn btn-primary" type="button"><i class="bi bi-search"></i> Search</button>
        </div>
      </div>
    </div>
    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
      <span class="badge-category badge-hero">Premium</span>
      <span class="badge-category badge-hero">Cars</span>
      <span class="badge-category badge-hero">New Arrivals</span>
      <span class="badge-category badge-hero">City</span>
      <span class="badge-category badge-hero">Collector</span>
      <span class="badge-category badge-hero">Trade</span>
    </div>
  </div>
</section>

<section class="py-3">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button>
      </div>
      <div class="dropdown">
        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
          Recommended
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="#">Terbaru</a></li>
          <li><a class="dropdown-item" href="#">Terlaris</a></li>
          <li><a class="dropdown-item" href="#">Harga Tertinggi</a></li>
          <li><a class="dropdown-item" href="#">Harga Terendah</a></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="py-3">
  <div class="container">
    <div class="row g-3 text-center">
      <div class="col-md-4">
        <div class="border rounded p-3 bg-light summary-card">
          <h6 class="mb-1">Total Produk</h6>
          <span class="fs-4 fw-bold" id="total-produk">0</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="border rounded p-3 bg-light summary-card">
          <h6 class="mb-1">Total Stok</h6>
          <span class="fs-4 fw-bold" id="total-stok">0</span>
        </div>
      </div>
      <div class="col-md-4">
        <div class="border rounded p-3 bg-light summary-card">
          <h6 class="mb-1">Kategori</h6>
          <span class="fs-4 fw-bold" id="total-kategori">0</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-3">
  <div class="container">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button>
      </div>
      <div>
        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#productModal">
          <i class="bi bi-plus-lg"></i> Produk
        </button>
      </div>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4 g-lg-5" id="container-barang">
      @foreach($products as $product)
        <div class="col-sm-6 col-lg-4">
          <div class="card h-100 shadow-lg border-0 produk-card" data-category="{{ $product->category->name }}">
            <div class="image-container">
              <img src="{{ asset($product->image) }}" class="card-img-top product-image" alt="{{ $product->title }}">
            </div>
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="card-title fw-semibold mb-0">{{ $product->title }}</h5>
                <span class="badge bg-secondary">{{ $product->brand->name }}</span>
              </div>
              <p class="card-text fw-bold text-primary fs-5">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
              <p class="card-text stok-text">Stok: {{ $product->stock }}</p>
              <div class="d-flex gap-2 mt-auto">
                <button class="btn btn-dark flex-fill btn-detail py-2">Beli</button>
                @auth
                  @unless(auth()->user()->isAdmin())
                    <button class="btn btn-outline-danger flex-fill btn-wishlist py-2"><i class="bi bi-heart"></i> Wishlist</button>
                  @endunless
                @endauth
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- Modal Produk Baru -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="productModalLabel">Tambah Produk Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('products.store') }}" method="POST" id="productForm">
          @csrf
          <div class="mb-3">
            <label for="title" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
            @error('title')<div class="text-danger mt-1">{{ $message }}</div>@enderror
          </div>
          <div class="row g-3">
            <div class="col-6">
              <label for="price" class="form-label">Harga</label>
              <input type="number" class="form-control" id="price" name="price" value="{{ old('price') }}" required>
              @error('price')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-6">
              <label for="stock" class="form-label">Stok</label>
              <input type="number" class="form-control" id="stock" name="stock" value="{{ old('stock') }}" required>
              @error('stock')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>
          </div>
          <div class="row g-3 mt-3">
            <div class="col-6">
              <label for="category_id" class="form-label">Kategori</label>
              <select class="form-select" id="category_id" name="category_id" required>
                <option value="">Pilih kategori</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
              </select>
              @error('category_id')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-6">
              <label for="brand_id" class="form-label">Brand</label>
              <select class="form-select" id="brand_id" name="brand_id" required>
                <option value="">Pilih brand</option>
                @foreach($brands as $brand)
                  <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                @endforeach
              </select>
              @error('brand_id')<div class="text-danger mt-1">{{ $message }}</div>@enderror
            </div>
          </div>
          <div class="mb-3 mt-3">
            <label for="image" class="form-label">Path Gambar</label>
            <input type="text" class="form-control" id="image" name="image" value="{{ old('image') }}" placeholder="assets/1.png">
            <small class="text-muted">Gunakan path gambar di folder public/assets</small>
            @error('image')<div class="text-danger mt-1">{{ $message }}</div>@enderror
          </div>
          <div class="text-end">
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@auth
  @unless(auth()->user()->isAdmin())
    <!-- Modal Wishlist -->
    <div class="modal fade" id="wishlistModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Wishlist</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body" id="wishlist-items">
            <!-- Wishlist items will be populated by JS -->
          </div>
        </div>
      </div>
    </div>
  @endunless
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/script.js') }}"></script>
@if($errors->any())
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var productModal = new bootstrap.Modal(document.getElementById('productModal'));
    productModal.show();
  });
</script>
@endif
</body>
</html>