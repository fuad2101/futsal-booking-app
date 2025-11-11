<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'field_id',
        'user_id',
        'booking_time',
        'status',
    ];

    public function field()
    {
        return $this->belongsTo(Field::class);
    }
}
