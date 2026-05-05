<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory, HasUuid;

    // 1. Tell Laravel the ID is a string (UUID)
    protected $keyType = 'string';

    // 2. Disable auto-incrementing (UUIDs aren't 1, 2, 3...)
    public $incrementing = false;

    protected $fillable = [
        'user_id', 
        'name', 
        'icon', 
        'type',
        'is_default', 
        'color', 
        'order',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * RELATIONSHIPS
     */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function expenses()
    {
        // This will now work perfectly because of $keyType = 'string'
        return $this->hasMany(Expense::class);
    }
}