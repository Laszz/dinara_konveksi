@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Keranjang Belanja</h2>

    @if ($items->isEmpty())
        <div class="alert alert-info">Keranjangmu kosong.</div>
    @else
        <div class="table-responsive mb-4">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Warna</th>
                        <th>Ukuran</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach ($items as $item)
                        @php
                            $harga = $item->product->price ?? 0;
                            $subtotal = $harga * $item->jumlah;
                            $total += $subtotal;
                            $variantImage = $item->variant && $item->variant->image
                                ? asset('storage/' . $item->variant->image)
                                : asset('images/products/default.jpg');
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $variantImage }}" alt="" width="70" class="me-2 rounded">
                                    <div>
                                        <strong>{{ $item->product->name ?? 'Produk tidak ditemukan' }}</strong><br>
                                        <small>Varian: {{ $item->variant->color ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->variant->color ?? '-' }}</td>
                            <td>{{ $item->ukuran }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td>Rp{{ number_format($harga, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($subtotal, 0, ',', '.') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <form action="{{ route('cart.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus item ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">🗑</button>
                                    </form>

                                    <form action="{{ route('cart.checkout.item', $item->id) }}" method="POST" enctype="multipart/form-data" class="form-bayar-satuan">
                                        @csrf
                                        <input type="hidden" name="payment_method" class="payment_method">
                                        <input type="hidden" name="bank_name" class="bank_name">
                                        <input type="hidden" name="wallet_type" class="wallet_type">
                                        <input type="hidden" name="address" class="address_hidden">
                                        <input type="hidden" name="latitude" class="latitude_hidden">
                                        <input type="hidden" name="longitude" class="longitude_hidden">
                                        <input type="file" name="payment_proof" class="payment_proof d-none" accept="image/*">
                                        <button type="submit" class="btn btn-sm btn-primary">Bayar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="5" class="text-end"><strong>Total:</strong></td>
                        <td colspan="2"><strong>Rp{{ number_format($total, 0, ',', '.') }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="card p-4 shadow-sm">
            <h5 class="mb-3">Checkout Semua Item</h5>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Metode Pembayaran --}}
            <div class="mb-3">
                <label for="payment_method" class="form-label">Metode Pembayaran</label>
                <select id="payment_method" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="bank">Transfer Bank</option>
                    <option value="e-wallet">E-Wallet</option>
                </select>
            </div>

            <div class="mb-3 d-none" id="bank_field">
                <label for="bank_name" class="form-label">Nama Bank</label>
                <select id="bank_name" class="form-select">
                    <option value="">-- Pilih Bank --</option>
                    <option value="BCA">BCA</option>
                    <option value="BNI">BNI</option>
                    <option value="BRI">BRI</option>
                    <option value="BSI">BSI</option>
                </select>
                <small class="text-muted">No Rekening: <strong>1234567890</strong> a.n. <strong>PT Dinara Konveksi</strong></small>
            </div>

            <div class="mb-3 d-none" id="wallet_field">
                <label for="wallet_type" class="form-label">Jenis E-Wallet</label>
                <select id="wallet_type" class="form-select">
                    <option value="">-- Pilih E-Wallet --</option>
                    <option value="DANA">DANA</option>
                    <option value="OVO">OVO</option>
                    <option value="Gopay">Gopay</option>
                    <option value="ShopeePay">ShopeePay</option>
                </select>
                <small class="text-muted">No E-Wallet: <strong>085228683441</strong> a.n. <strong>Dinara Konveksi</strong></small>
            </div>

            <div class="mb-3">
                <label for="payment_proof_main" class="form-label">Upload Bukti Pembayaran</label>
                <input type="file" id="payment_proof_main" class="form-control" accept="image/*" required>
            </div>

            <form action="{{ route('cart.checkout') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @foreach ($items as $item)
                    <input type="hidden" name="item_ids[]" value="{{ $item->id }}">
                @endforeach

                {{-- Map --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Tentukan Lokasi Pengiriman</label>
                    <div id="map" style="height: 300px;"></div>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Alamat</label>
                    <input type="text" name="address" id="address" class="form-control" required placeholder="Tulis atau pilih alamat di peta">
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">
                </div>

                <input type="hidden" name="payment_method" class="payment_method_hidden">
                <input type="hidden" name="bank_name" class="bank_name_hidden">
                <input type="hidden" name="wallet_type" class="wallet_type_hidden">
                <input type="file" name="payment_proof" class="payment_proof_hidden d-none" accept="image/*">

                <button type="submit" class="btn btn-success w-100 mt-2" id="btn-checkout-all">Checkout Semua</button>
            </form>
        </div>
    @endif
</div>
@endsection

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const map = L.map('map').setView([-6.914744, 107.609810], 13);
    const marker = L.marker([-6.914744, 107.609810], { draggable: true }).addTo(map);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    function getAddress(lat, lon) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}`)
            .then(response => response.json())
            .then(data => {
                const address = data.display_name || '';
                document.getElementById('address').value = address;
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lon;

                document.querySelectorAll('.address_hidden').forEach(el => el.value = address);
                document.querySelectorAll('.latitude_hidden').forEach(el => el.value = lat);
                document.querySelectorAll('.longitude_hidden').forEach(el => el.value = lon);
            });
    }

    marker.on('moveend', function (e) {
        const { lat, lng } = e.target.getLatLng();
        getAddress(lat, lng);
    });

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function (pos) {
            const { latitude, longitude } = pos.coords;
            map.setView([latitude, longitude], 16);
            marker.setLatLng([latitude, longitude]);
            getAddress(latitude, longitude);
        });
    }

    const addressInput = document.getElementById('address');
    let debounceTimeout;

    addressInput?.addEventListener('input', function () {
        const query = this.value.trim();
        clearTimeout(debounceTimeout);
        if (query.length < 5) return;

        debounceTimeout = setTimeout(() => {
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(results => {
                    if (results.length > 0) {
                        const lat = parseFloat(results[0].lat);
                        const lon = parseFloat(results[0].lon);
                        map.setView([lat, lon], 16);
                        marker.setLatLng([lat, lon]);
                        getAddress(lat, lon);
                    }
                });
        }, 800);
    });

    const methodSelect = document.getElementById('payment_method');
    const bankField = document.getElementById('bank_field');
    const walletField = document.getElementById('wallet_field');
    const bankInput = document.getElementById('bank_name');
    const walletInput = document.getElementById('wallet_type');
    const proofMain = document.getElementById('payment_proof_main');

    methodSelect.addEventListener('change', function () {
        bankField.classList.toggle('d-none', this.value !== 'bank');
        walletField.classList.toggle('d-none', this.value !== 'e-wallet');
    });

    document.querySelectorAll('.form-bayar-satuan').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const method = methodSelect.value;
            const bank = bankInput.value;
            const wallet = walletInput.value;
            const proofFile = proofMain.files[0];
            const address = addressInput?.value?.trim();
            const latitude = document.getElementById('latitude').value;
            const longitude = document.getElementById('longitude').value;

            if (!method || !proofFile || (method === 'bank' && !bank) || (method === 'e-wallet' && !wallet) || !address) {
                alert('Lengkapi metode pembayaran, alamat, dan bukti terlebih dahulu.');
                return;
            }

            form.querySelector('.payment_method').value = method;
            form.querySelector('.bank_name').value = bank;
            form.querySelector('.wallet_type').value = wallet;
            form.querySelector('.address_hidden').value = address;
            form.querySelector('.latitude_hidden').value = latitude;
            form.querySelector('.longitude_hidden').value = longitude;

            const proofInput = form.querySelector('.payment_proof');
            const dt = new DataTransfer();
            dt.items.add(proofFile);
            proofInput.files = dt.files;

            form.submit();
        });
    });

    document.getElementById('btn-checkout-all')?.addEventListener('click', function (e) {
        const method = methodSelect.value;
        const bank = bankInput.value;
        const wallet = walletInput.value;
        const proofFile = proofMain.files[0];
        const address = addressInput?.value?.trim();

        if (!method || !proofFile || (method === 'bank' && !bank) || (method === 'e-wallet' && !wallet) || !address) {
            alert('Lengkapi metode pembayaran, alamat, dan bukti terlebih dahulu.');
            e.preventDefault();
            return;
        }

        document.querySelector('.payment_method_hidden').value = method;
        document.querySelector('.bank_name_hidden').value = bank;
        document.querySelector('.wallet_type_hidden').value = wallet;

        const hiddenProof = document.querySelector('.payment_proof_hidden');
        const dt = new DataTransfer();
        dt.items.add(proofFile);
        hiddenProof.files = dt.files;
    });
});
</script>
@endpush
