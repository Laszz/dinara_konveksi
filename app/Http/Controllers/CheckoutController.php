<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'item_ids'        => 'required|array',
            'item_ids.*'      => 'exists:cart_items,id',
            'payment_method'  => 'required|in:bank,e-wallet',
            'bank_name'       => 'nullable|required_if:payment_method,bank',
            'wallet_type'     => 'nullable|required_if:payment_method,e-wallet',
            'payment_proof'   => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'address'         => 'required|string|max:255',
            'latitude'        => 'required|numeric',
            'longitude'       => 'required|numeric',
        ]);

        $user = Auth::user();

        $items = CartItem::with(['product', 'variant'])
                    ->whereIn('id', $request->item_ids)
                    ->where('user_id', $user->id)
                    ->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'Item tidak ditemukan.');
        }

        $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

        foreach ($items as $item) {
            $variant = $item->variant;
            $product = $item->product;

            if (!$variant || !$product) continue;

            if ($variant->stock < $item->jumlah) {
                return back()->with('error', "Stok tidak mencukupi untuk varian {$variant->color}.");
            }

            Order::create([
                'user_id'        => $user->id,
                'product_id'     => $product->id,
                'variant_id'     => $variant->id,
                'jumlah'         => $item->jumlah,
                'warna'          => $variant->color, // ambil dari relasi variant
                'ukuran'         => $item->ukuran,
                'total_harga'    => $item->jumlah * $product->price,
                'status'         => 'Menunggu Konfirmasi',
                'payment_method' => $request->payment_method,
                'bank_name'      => $request->payment_method === 'bank' ? $request->bank_name : null,
                'wallet_type'    => $request->payment_method === 'e-wallet' ? $request->wallet_type : null,
                'payment_proof'  => $proofPath,
                'address'        => $request->address,
                'latitude'       => $request->latitude,
                'longitude'      => $request->longitude,
                'user_notified'  => false,
            ]);

            $variant->decrement('stock', $item->jumlah);
            $item->delete();
        }

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat. Menunggu konfirmasi admin.');
    }
}
