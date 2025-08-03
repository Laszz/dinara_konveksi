@extends('layouts.app')

@section('title', 'Checkout Pembayaran')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Checkout Pembayaran</h2>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('cart.checkout') }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        @csrf

        {{-- ======================== PETA (Baru Ditambahkan) ======================== --}}
        <div class="mb-3">
            <label for="map" class="form-label">Pilih Lokasi di Peta</label>
            <div id="map" style="height: 400px;"></div>
        </div>

        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">

        <div class="mb-3">
            <label for="alamat_lengkap" class="form-label">Alamat dari Peta (Otomatis)</label>
            <input type="text" name="alamat_lengkap" id="alamat_lengkap" class="form-control" readonly>
        </div>
        {{-- ======================================================================= --}}

        {{-- Input Alamat Manual (bisa opsional atau tambahan) --}}
        <div class="mb-3">
            <label for="address" class="form-label">Alamat Tambahan / Patokan</label>
            <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="3">{{ old('address') }}</textarea>
            @error('address')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Metode Pembayaran --}}
        <div class="mb-3">
            <label for="payment_method" class="form-label">Metode Pembayaran</label>
            <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required onchange="togglePaymentFields()">
                <option value="">-- Pilih Metode --</option>
                <option value="bank" {{ old('payment_method') === 'bank' ? 'selected' : '' }}>Transfer Bank</option>
                <option value="e-wallet" {{ old('payment_method') === 'e-wallet' ? 'selected' : '' }}>E-Wallet</option>
            </select>
            @error('payment_method')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Bank --}}
        <div id="bank_field" class="mb-3 {{ old('payment_method') === 'bank' ? '' : 'd-none' }}">
            <label for="bank_name" class="form-label">Pilih Bank</label>
            <select name="bank_name" id="bank_name" class="form-select @error('bank_name') is-invalid @enderror">
                <option value="">-- Pilih Bank --</option>
                @foreach (['BCA', 'BRI', 'Mandiri', 'BSI'] as $bank)
                    <option value="{{ $bank }}" {{ old('bank_name') === $bank ? 'selected' : '' }}>{{ $bank }}</option>
                @endforeach
            </select>
            @error('bank_name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- E-Wallet --}}
        <div id="wallet_field" class="mb-3 {{ old('payment_method') === 'e-wallet' ? '' : 'd-none' }}">
            <label for="wallet_type" class="form-label">Pilih E-Wallet</label>
            <select name="wallet_type" id="wallet_type" class="form-select @error('wallet_type') is-invalid @enderror">
                <option value="">-- Pilih E-Wallet --</option>
                @foreach (['DANA', 'OVO', 'GoPay', 'ShopeePay', 'SeaBank'] as $wallet)
                    <option value="{{ $wallet }}" {{ old('wallet_type') === $wallet ? 'selected' : '' }}>{{ $wallet }}</option>
                @endforeach
            </select>
            @error('wallet_type')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Bukti Pembayaran --}}
        <div class="mb-3">
            <label for="payment_proof" class="form-label">Upload Bukti Pembayaran</label>
            <input type="file" name="payment_proof" id="payment_proof" class="form-control @error('payment_proof') is-invalid @enderror" required>
            @error('payment_proof')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Kirim dan Proses Pesanan</button>
    </form>
</div>
@endsection

@section('scripts')
<!-- Leaflet JS & CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    function togglePaymentFields() {
        const method = document.getElementById('payment_method').value;
        document.getElementById('bank_field').classList.toggle('d-none', method !== 'bank');
        document.getElementById('wallet_field').classList.toggle('d-none', method !== 'e-wallet');
    }

    document.addEventListener('DOMContentLoaded', function () {
        togglePaymentFields();

        // ======================== Inisialisasi MAP ========================
        const map = L.map('map').setView([-7.797068, 110.370529], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        let marker;

        map.on('click', function (e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            // Set / Pindahkan marker
            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                marker = L.marker(e.latlng).addTo(map);
            }

            // Ambil alamat pakai reverse geocoding
            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('alamat_lengkap').value = data.display_name;
                });
        });
        // ================================================================
    });
</script>
@endsection
