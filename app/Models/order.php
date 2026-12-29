<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_no', 'tracking_id', 'user_id', 'type', 'status', 'shipping_fee', 'total',
        'recipient_name', 'address', 'city', 'zip', 'country', 'phone',
    ];

    protected $casts = [
        'shipping_fee' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public static function generateTrackingId(): string
    {
        do {
            $id = 'TRK-'.now()->format('ymd').'-'.strtoupper(\Illuminate\Support\Str::random(8));
        } while (static::where('tracking_id', $id)->exists());

        return $id;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}