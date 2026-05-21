<x-app-layout>
    <x-slot name="header">Wishlist</x-slot>

    <div class="container">
        <div class="mb-3">
            <p class="text-muted">Semua item wishlist tersimpan di browser sampai Anda membersihkannya.</p>
        </div>
        <div id="wishlist-items"></div>
        <div class="mt-3">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali Belanja</a>
            <a href="{{ route('products.checkout') }}" class="btn btn-success ms-2">Lanjut ke Checkout</a>
        </div>
    </div>
</x-app-layout>
