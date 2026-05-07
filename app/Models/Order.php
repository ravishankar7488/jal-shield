<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'partner_id',
        'customer_id',
        'product_type',
        'amount',
        'status',
        'payment_status',
    ];

    public $timestamps = false;
    const CREATED_AT = 'created_at';

    public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function installation()
    {
        return $this->hasOne(Installation::class, 'order_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'order_id');
    }

    public function warranty()
    {
        return $this->hasOne(Warranty::class, 'order_id');
    }
}