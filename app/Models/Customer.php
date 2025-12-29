<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable; // Optional: if you use auth guard for customers
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;


class Customer extends Model
{
    use Notifiable;

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'password',
        'fcm_token',
    ];

    protected $hidden = [
        'password',
    ];

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }


    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute($value)
    {
        return Carbon::parse($value)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s');
    }
}
