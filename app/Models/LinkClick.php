<?php

namespace App\Models;

use App\Models\Link;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable('clicked_at', 'link_id', 'visitor_hash')]
class LinkClick extends Model
{
    /** @use HasFactory<\Database\Factories\LinkClickFactory> */
    use HasFactory;

    public function link(): BelongsTo
    {
        return $this->belongsTo(Link::class);
    }

}
