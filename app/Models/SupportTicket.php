<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicket extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'in_progress', 'resolved'];

    public const CATEGORIES = ['hardware', 'software', 'red', 'otros'];

    public const PRIORITIES = ['baja', 'media', 'alta'];

    protected $fillable = ['title', 'description', 'category', 'priority', 'status'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
