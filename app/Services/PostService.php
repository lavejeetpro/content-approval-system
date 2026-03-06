<?php

namespace App\Services;

use App\Enums\LogAction;
use App\Enums\PostStatus;
use App\Enums\UserRole;
use App\Exceptions\InvalidStatusTransitionException;
use App\Exceptions\PostNotFoundException;
use App\Models\Post;
use App\Models\User;
use App\Repositories\Interfaces\PostLogRepositoryInterface;
use App\Repositories\Interfaces\PostRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Date;

class PostService
{
    public function __construct(
        private PostRepositoryInterface $posts,
        private PostLogRepositoryInterface $logs,
    ) {}

    public function listPosts(User $user, array $filters = []): LengthAwarePaginator
    {
        if ($user->role === UserRole::AUTHOR) {
            $filters['user_id'] = $user->id;
        }

        return $this->posts->getAllPaginated($filters);
    }

    public function createPost(array $data, User $author): Post
    {
        $post = $this->posts->create([
            'user_id'    => $author->id,
            'title'      => $data['title'],
            'body'       => $data['body'],
            'status'     => PostStatus::PENDING->value,
            'is_deleted' => 0,
            'created_at' => Date::now(),
            'created_by' => $author->id,
            'updated_by' => $author->id,
        ]);

        $this->logs->record($post->id, $author->id, LogAction::CREATED);

        return $post;
    }

    private function resolvePost(int $postId): Post
    {
        $post = $this->posts->findById($postId);

        throw_unless($post, new PostNotFoundException($postId));

        return $post;
    }

    public function updatePost(int $postId, array $data, User $author): Post
    {
        $post = $this->resolvePost($postId);

        throw_if(
            $post->status !== PostStatus::PENDING,
            new InvalidStatusTransitionException('Only pending posts can be edited.')
        );

        return $this->posts->update($postId, [
            'title'      => $data['title'],
            'body'       => $data['body'],
            'updated_by' => $author->id,
        ]);
    }

    public function approvePost(int $postId, User $approver): Post
    {
        $post = $this->resolvePost($postId);

        throw_if(
            $post->status !== PostStatus::PENDING,
            new InvalidStatusTransitionException('Only pending posts can be approved.')
        );

        $updated = $this->posts->updateStatus($postId, PostStatus::APPROVED->value, [
            'approved_by' => $approver->id,
            'updated_by'  => $approver->id,
        ]);

        $this->logs->record($postId, $approver->id, LogAction::APPROVED);

        return $updated;
    }

    public function rejectPost(int $postId, string $reason, User $rejector): Post
    {
        $post = $this->resolvePost($postId);

        throw_if(
            $post->status !== PostStatus::PENDING,
            new InvalidStatusTransitionException('Only pending posts can be rejected.')
        );

        $updated = $this->posts->updateStatus($postId, PostStatus::REJECTED->value, [
            'rejected_reason' => $reason,
            'updated_by'      => $rejector->id,
        ]);

        $this->logs->record($postId, $rejector->id, LogAction::REJECTED, $reason);

        return $updated;
    }

    public function deletePost(int $postId, User $admin): bool
    {
        $this->resolvePost($postId);

        $this->posts->softDelete($postId, $admin->id);

        $this->logs->record($postId, $admin->id, LogAction::DELETED);

        return true;
    }
}
