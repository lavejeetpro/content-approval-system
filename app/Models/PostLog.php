<?php

namespace App\Models;

use App\Enums\LogAction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'post_id',
        'actor_id',
        'action',
        'remarks',
        'created_at',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'action'     => LogAction::class,
            'created_at' => 'datetime',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
