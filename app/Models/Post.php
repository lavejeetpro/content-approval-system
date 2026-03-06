<?php

namespace App\Models;

use App\Enums\PostStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'title',
        'body',
        'status',
        'approved_by',
        'rejected_reason',
        'is_deleted',
        'created_at',
        'modified_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'status'     => PostStatus::class,
            'is_deleted' => 'boolean',
            'created_at' => 'datetime',
            'modified_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(PostLog::class, 'post_id');
    }
}
