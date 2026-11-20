<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ebook extends Model
{
    protected $fillable = ['title', 'description', 'category', 'cover_url', 'ebook_url'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
