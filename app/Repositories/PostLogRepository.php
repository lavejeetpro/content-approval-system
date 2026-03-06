<?php

namespace App\Repositories;

use App\Enums\LogAction;
use App\Models\PostLog;
use App\Repositories\Interfaces\PostLogRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Date;

class PostLogRepository implements PostLogRepositoryInterface
{
    public function record(int $postId, int $actorId, LogAction $action, ?string $remarks = null): PostLog
    {
        return PostLog::create([
            'post_id'    => $postId,
            'actor_id'   => $actorId,
            'action'     => $action->value,
            'remarks'    => $remarks,
            'created_at' => Date::now(),
            'created_by' => $actorId,
            'updated_by' => $actorId,
        ]);
    }

    public function getByPost(int $postId, int $perPage = 15): LengthAwarePaginator
    {
        return PostLog::with('actor')
            ->where('post_id', $postId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
