<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StreakDay extends Model
{
    use HasFactory, HasUuid;

    // 1. Mandatory for UUID primary keys
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id', 
        'date'
    ];

    protected $casts = [
        // Returns a Carbon instance for date math (e.g., $day->date->isYesterday())
        'date' => 'date', 
    ];

    /**
     * RELATIONSHIPS
     */

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}