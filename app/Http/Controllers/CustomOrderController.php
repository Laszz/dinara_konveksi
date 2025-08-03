<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\CustomOrder;

class CustomOrderController extends Controller
{
    public function create()
    {
        return view('custom-order.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'product_type' => 'required',
            'size_detail' => 'nullable|string',
            'description' => 'nullable|string',
            'design_file' => [
                'required',
                'file',
                'max:5120', // maksimal 5MB
                function ($attribute, $value, $fail) {
                    if (strtolower($value->getClientOriginalExtension()) !== 'cdr') {
                        $fail('File desain harus berformat .cdr (CorelDRAW).');
                    }
                }
            ],
            'quantity' => 'required|integer|min:24',
            'contact' => 'required',
        ]);

        $filePath = $request->file('design_file')?->store('custom-orders', 'public');

        CustomOrder::create([
            'name' => $request->name,
            'product_type' => $request->product_type,
            'size_detail' => $request->size_detail,
            'description' => $request->description,
            'design_file' => $filePath,
            'quantity' => $request->quantity,
            'contact' => $request->contact,
        ]);

        return redirect()->route('home.index')->with('success', 'Pesanan custom berhasil dikirim. Kami akan segera menghubungi Anda.');
    }

    public function adminIndex()
    {
        $orders = CustomOrder::latest()->paginate(10);
        return view('admin.custom-orders.index', compact('orders'));
    }

    public function destroy(CustomOrder $order)
    {
        if ($order->design_file && Storage::disk('public')->exists($order->design_file)) {
            Storage::disk('public')->delete($order->design_file);
        }

        $order->delete();

        return redirect()->route('admin.custom-orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
