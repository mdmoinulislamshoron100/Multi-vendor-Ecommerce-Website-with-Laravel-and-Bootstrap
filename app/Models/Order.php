<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'billing_id',
        'order_no',
        'status',
        'payment_status',
        'payment_mode',
        'grand_total',
        'shipping_charge',
        'total',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function billing()
    {
        return $this->belongsTo(Billing::class, 'billing_id', 'id');
    }

    public function orderitems(){
        return $this->hasMany(Orderitem::class, 'order_id', 'id');
    }

    public function refreshStatus()
    {
        $statuses = $this->orderitems()->pluck('status');

        if ($statuses->every(fn($status) => $status === 'completed')) {
            $this->update(['status' => 'completed']);
        }
    }



}
