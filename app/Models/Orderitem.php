<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orderitem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'vendor_id',
        'title',
        'price',
        'quantity',
        'grand_total',
        'total',
        'status',
        'commission_rate',
        'commission_amount',
        'vendor_earning',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id')->select('id', 'title', 'product_image');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id', 'id');
    }

    protected static function booted()
    {
        static::updated(function ($item) {
            $order = $item->order;
            $order->refreshStatus();
        });
    }



}
