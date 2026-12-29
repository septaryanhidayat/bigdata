<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PostComment extends Model
{
    protected $fillable = [
        'post_slug',
        'post_title',
        'post_type',
        'unit_code',
        'parent_id',
        'author_name',
        'author_email',
        'author_role',
        'body',
        'is_approved',
        'is_admin_reply',
        'ip_hash',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'is_admin_reply' => 'boolean',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('created_at', 'asc');
    }
}
