<?php

namespace App\Repositories\Interfaces;

use App\Models\Post;
use Illuminate\Pagination\LengthAwarePaginator;

interface PostRepositoryInterface
{
    public function getAllPaginated(array $filters, int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?Post;

    public function create(array $data): Post;

    public function update(int $id, array $data): Post;

    public function updateStatus(int $id, int $status, array $extra = []): Post;

    public function softDelete(int $id, int $deletedBy): bool;
}
