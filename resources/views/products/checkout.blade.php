<x-app-layout>
    <x-slot name="header">Checkout</x-slot>

    <div class="container">
        <div id="checkout-message"></div>
        <div id="checkout-items"></div>

        <div class="mt-4 d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
            <div>
                <h5>Total Pembayaran:</h5>
                <span class="fs-4 fw-bold" id="checkout-total">Rp 0</span>
            </div>
            <form id="checkout-form" class="d-flex gap-2">
                <button type="submit" class="btn btn-success">Konfirmasi Pembayaran</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali Belanja</a>
            </form>
        </div>
    </div>
</x-app-layout>
