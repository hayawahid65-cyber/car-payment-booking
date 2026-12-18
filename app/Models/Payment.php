<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'amount',
        'method',
        'status',
        'reference',
    ];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}
