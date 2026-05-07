<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'alternate_phone',
        'address',
        'city',
        'state',
        'pincode',
        'created_by_partner_id',
    ];

    public function partner()
    {
        return $this->belongsTo(Partner::class, 'created_by_partner_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }
}