<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutorialSet extends Model
{
    protected $fillable = ['title', 'description', 'category', 'material_url'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
