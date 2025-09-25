<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    use HasFactory;


    protected $fillable = [
        'title',
        'description',
        'deadline',
        'status',
        'user_id',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

  
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

 
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

  
    public function scopePendingOrProcessing($query)
    {
        return $query->whereIn('status', ['Pending', 'Processing']);
    }
}