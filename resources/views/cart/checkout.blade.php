@extends('layouts.app')

@section('title', 'Checkout Pembayaran')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Checkout Pembayaran</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cart.checkout') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @foreach ($item_ids as $id)
            <input type="hidden" name="item_ids[]" value="{{ $id }}">
        @endforeach

        {{-- Metode Pembayaran --}}
        <div class="mb-3">
            <label for="payment_method" class="form-label">Metode Pembayaran</label>
            <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" onchange="togglePaymentFields()" required>
                <option value="">-- Pilih Metode --</option>
                <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Transfer Bank</option>
                <option value="e-wallet" {{ old('payment_method') == 'e-wallet' ? 'selected' : '' }}>E-Wallet</option>
            </select>
            @error('payment_method')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Bank --}}
        <div class="mb-3" id="bank_field" style="display: none;">
            <label for="bank_name" class="form-label">Nama Bank</label>
            <select name="bank_name" class="form-select @error('bank_name') is-invalid @enderror">
                <option value="">-- Pilih Bank --</option>
                @foreach (['BCA', 'BNI', 'BRI', 'Mandiri', 'BSI'] as $bank)
                    <option value="{{ $bank }}" {{ old('bank_name') == $bank ? 'selected' : '' }}>{{ $bank }}</option>
                @endforeach
            </select>
            @error('bank_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- E-Wallet --}}
        <div class="mb-3" id="wallet_field" style="display: none;">
            <label for="wallet_type" class="form-label">Jenis E-Wallet</label>
            <select name="wallet_type" class="form-select @error('wallet_type') is-invalid @enderror">
                <option value="">-- Pilih E-Wallet --</option>
                @foreach (['OVO', 'DANA', 'GoPay', 'ShopeePay', 'SeaBank'] as $wallet)
                    <option value="{{ $wallet }}" {{ old('wallet_type') == $wallet ? 'selected' : '' }}>{{ $wallet }}</option>
                @endforeach
            </select>
            @error('wallet_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Alamat dari Map --}}
        <div class="mb-3">
            <label class="form-label">Alamat dari Peta</label>
            <input type="text" id="alamat_lengkap_display" class="form-control" readonly>
        </div>

        {{-- Catatan Alamat (Opsional) --}}
        <div class="mb-3">
            <label for="address" class="form-label">Catatan Alamat Tambahan (Opsional)</label>
            <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" rows="2">{{ old('address') }}</textarea>
            <small class="text-muted">Contoh: "Rumah pagar hijau, dekat masjid".</small>
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Map --}}
        <div class="mb-3">
            <label for="map" class="form-label">Tentukan Lokasi Anda</label>
            <div id="map" style="height: 350px;"></div>
        </div>

        {{-- Hidden --}}
        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">

        {{-- Upload Bukti Pembayaran --}}
        <div class="mb-3">
            <label for="payment_proof" class="form-label">Upload Bukti Pembayaran</label>
            <input type="file" name="payment_proof" class="form-control @error('payment_proof') is-invalid @enderror" accept="image/*" required>
            @error('payment_proof')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Kirim & Selesaikan Checkout</button>
    </form>
</div>
@endsection

@section('scripts')
{{-- Leaflet --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    function togglePaymentFields() {
        const method = document.getElementById('payment_method').value;
        document.getElementById('bank_field').style.display = method === 'bank' ? 'block' : 'none';
        document.getElementById('wallet_field').style.display = method === 'e-wallet' ? 'block' : 'none';
    }

    document.addEventListener('DOMContentLoaded', function () {
        togglePaymentFields();

        const displayAddressInput = document.getElementById('alamat_lengkap_display');
        const addressTextarea = document.getElementById('address');

        // Init map
        const map = L.map('map').setView([-7.250445, 112.768845], 13); // Surabaya
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker;

        function setAddress(lat, lng) {
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;

            fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                .then(res => res.json())
                .then(data => {
                    const address = data.display_name || '';
                    displayAddressInput.value = address;
                    addressTextarea.value = address;
                });
        }

        // Auto detect location
        if ("geolocation" in navigator) {
            navigator.geolocation.getCurrentPosition(function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                map.setView([lat, lng], 15);

                if (marker) map.removeLayer(marker);
                marker = L.marker([lat, lng]).addTo(map);

                setAddress(lat, lng);
            });
        }

        // Click map
        map.on('click', function (e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;

            if (marker) map.removeLayer(marker);
            marker = L.marker([lat, lng]).addTo(map);

            setAddress(lat, lng);
        });
    });
</script>
@endsection
