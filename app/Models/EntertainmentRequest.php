<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntertainmentRequest extends Model
{
    use HasFactory;

    protected $table = 'entertainment_requests';

    protected $fillable = [
        'request_no', 'request_date', 'company', 'guest_name', 'no_person',
        'department', 'entertainer', 'time', 'date', 'place', 'items_order',
        'purpose', 'expected_revenue', 'ytd_revenue', 'last_year_revenue',
        'status', 'rejection_reason', 'user_id',
        'acknowledged_at', 'approved_at', 'authorized_at',
    ];

    protected $casts = [
        'acknowledged_at' => 'datetime',
        'approved_at'     => 'datetime',
        'authorized_at'   => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}