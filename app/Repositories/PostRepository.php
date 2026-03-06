<?php

namespace App\Repositories;

use App\Models\Post;
use App\Repositories\Interfaces\PostRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class PostRepository implements PostRepositoryInterface
{
    public function getAllPaginated(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return Post::with(['author', 'approver'])
            ->where('is_deleted', 0)
            ->when(isset($filters['user_id']), fn ($q) => $q->where('user_id', $filters['user_id']))
            ->when(isset($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function findById(int $id): ?Post
    {
        return Post::with(['author', 'approver'])
            ->where('is_deleted', 0)
            ->find($id);
    }

    public function create(array $data): Post
    {
        return Post::create($data);
    }

    public function update(int $id, array $data): Post
    {
        $post = $this->findById($id);
        $post->update($data);

        return $post->fresh(['author', 'approver']);
    }

    public function updateStatus(int $id, int $status, array $extra = []): Post
    {
        $post = $this->findById($id);
        $post->update(array_merge(['status' => $status], $extra));

        return $post->fresh(['author', 'approver']);
    }

    public function softDelete(int $id, int $deletedBy): bool
    {
        $post = $this->findById($id);
        $post->update([
            'is_deleted' => 1,
            'updated_by' => $deletedBy,
        ]);

        return true;
    }
}
