<x-app-layout>
    <x-slot name="header">Hot Wheels Toys</x-slot>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <section class="hero-section mb-4">
        <div class="container position-relative z-2">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center text-white">
                    <h2 class="display-6 fw-semibold mb-4">What are you looking for?</h2>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control form-control-lg" placeholder="Search Hot Wheels..." disabled>
                        <button class="btn btn-danger" type="button"><i class="bi bi-search"></i> Search</button>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                @foreach($categories as $category)
                    <span class="badge-category badge-hero">{{ $category->name }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-3">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <h3 class="h5 mb-1">Katalog Produk</h3>
                    <p class="text-muted mb-0">Akses sebagai {{ ucfirst(Auth::user()->role) }}.</p>
                </div>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('products.create') }}" class="btn btn-danger btn-lg">
                        <i class="bi bi-plus-lg"></i> Tambah Produk
                    </a>
                @endif
            </div>

            <div class="row g-3 mb-4 text-center">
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

            @if($products->isEmpty())
                <div class="alert alert-info">Belum ada produk. Silakan tambahkan produk baru.</div>
            @else
                <div class="row g-4" id="container-barang">
                    @foreach($products as $product)
                        <div class="col-sm-6 col-lg-4">
                            <div class="card h-100 shadow-lg border-0 produk-card" data-category="{{ $product->category->name ?? 'Unknown' }}" data-id="{{ $product->id }}" data-price="{{ $product->price }}">
                                <div class="image-container">
                                    <img src="{{ $product->image_url }}" class="card-img-top product-image" alt="{{ $product->title }}">
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title fw-semibold mb-0">{{ $product->title }}</h5>
                                        <span class="badge bg-secondary">{{ $product->brand->name ?? 'N/A' }}</span>
                                    </div>
                                    <p class="card-text fw-bold text-primary fs-5">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <p class="card-text stok-text mb-3">Stok: {{ $product->stock }}</p>
                                    @unless(auth()->user()->isAdmin())
                                        <div class="d-flex gap-2 mt-auto">
                                            <button type="button" class="btn btn-dark flex-fill btn-detail py-2">Beli</button>
                                            <button type="button" class="btn btn-outline-danger flex-fill btn-wishlist py-2"><i class="bi bi-heart"></i> Wishlist</button>
                                        </div>
                                    @else
                                        <div class="d-flex gap-2 mt-auto">
                                            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning flex-fill py-2">Edit</a>
                                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline-flex w-100" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger flex-fill py-2">Hapus</button>
                                            </form>
                                        </div>
                                    @endunless
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
