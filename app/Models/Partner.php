<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Partner extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'aadhaar_number',
        'company_name',
        'address',
        'city',
        'state',
        'pincode',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public $timestamps = false;
    const CREATED_AT = 'created_at';

    public function customers()
    {
        return $this->hasMany(Customer::class, 'created_by_partner_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'partner_id');
    }
}