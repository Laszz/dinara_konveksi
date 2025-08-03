<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\User;
use App\Models\ProductVariant;

class Order extends Model
{
    protected $fillable = [
    'user_id',
    'product_id',
    'variant_id',
    'warna',
    'ukuran',
    'jumlah',
    'total_harga',
    'status',
    'image',
    'payment_method',
    'bank_name',
    'wallet_type',
    'payment_proof',
    'address',
    'latitude',
    'longitude',
];

    // Aktifkan custom accessor status_badge
    protected $appends = ['status_badge'];
    protected $casts = ['status_badge' => 'string'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    // Accessor untuk status badge di view
    public function getStatusBadgeAttribute()
    {
        $class = match ($this->status) {
            'Menunggu Konfirmasi' => 'bg-warning text-dark',
            'Sudah Dibayar'        => 'bg-success',
            'Diproses'             => 'bg-primary',
            'Dikirim'              => 'bg-info text-dark',
            'Selesai'              => 'bg-secondary',
            'Dibatalkan'           => 'bg-danger',
            default                => 'bg-light text-dark',
        };

        return "<span class=\"badge rounded-pill {$class}\">{$this->status}</span>";
    }
}
