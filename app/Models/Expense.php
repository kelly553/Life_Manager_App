<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory, HasUuid;

    // 1. Mandatory for UUIDs
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'user_id', 
        'category_id', 
        'amount', 
        'logged_at', 
        'note',
    ];

    protected $casts = [
        'amount' => 'decimal:2', 
        'logged_at' => 'datetime', 
    ];

    /**
     * RELATIONSHIPS
     */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}