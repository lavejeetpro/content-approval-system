<?php

namespace App\Repositories\Interfaces;

use App\Enums\LogAction;
use App\Models\PostLog;
use Illuminate\Pagination\LengthAwarePaginator;

interface PostLogRepositoryInterface
{
    public function record(int $postId, int $actorId, LogAction $action, ?string $remarks = null): PostLog;

    public function getByPost(int $postId, int $perPage = 15): LengthAwarePaginator;
}
