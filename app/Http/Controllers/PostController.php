<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidStatusTransitionException;
use App\Exceptions\PostNotFoundException;
use App\Http\Requests\RejectPostRequest;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Http\Responses\ApiResponse;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class PostController extends Controller
{
    public function __construct(private PostService $postService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            $paginator = $this->postService->listPosts($request->user(), $request->only(['status']));

            return ApiResponse::paginated(
                PostResource::collection($paginator),
                'Posts retrieved successfully.',
            );
        } catch (Throwable $e) {
            return ApiResponse::serverError(message: 'Failed to retrieve posts.', detail: $e->getMessage());
        }
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        try {
            $post = $this->postService->createPost($request->validated(), $request->user());

            return ApiResponse::created(
                new PostResource($post),
                'Post created successfully.',
            );
        } catch (Throwable $e) {
            return ApiResponse::serverError(message: 'Failed to create post.', detail: $e->getMessage());
        }
    }

    public function update(UpdatePostRequest $request, int $id): JsonResponse
    {
        try {
            $post = $this->postService->updatePost($id, $request->validated(), $request->user());

            return ApiResponse::success(new PostResource($post), 'Post updated successfully.');
        } catch (PostNotFoundException $e) {
            return ApiResponse::notFound($e->getMessage());
        } catch (InvalidStatusTransitionException $e) {
            return ApiResponse::unprocessable($e->getMessage());
        } catch (Throwable $e) {
            return ApiResponse::serverError(message: 'Failed to update post.', detail: $e->getMessage());
        }
    }

    public function approve(Request $request, int $id): JsonResponse
    {
        try {
            $post = $this->postService->approvePost($id, $request->user());

            return ApiResponse::success(new PostResource($post), 'Post approved successfully.');
        } catch (PostNotFoundException $e) {
            return ApiResponse::notFound($e->getMessage());
        } catch (InvalidStatusTransitionException $e) {
            return ApiResponse::unprocessable($e->getMessage());
        } catch (Throwable $e) {
            return ApiResponse::serverError(message: 'Failed to approve post.', detail: $e->getMessage());
        }
    }

    public function reject(RejectPostRequest $request, int $id): JsonResponse
    {
        try {
            $post = $this->postService->rejectPost($id, $request->validated('rejected_reason'), $request->user());

            return ApiResponse::success(new PostResource($post), 'Post rejected successfully.');
        } catch (PostNotFoundException $e) {
            return ApiResponse::notFound($e->getMessage());
        } catch (InvalidStatusTransitionException $e) {
            return ApiResponse::unprocessable($e->getMessage());
        } catch (Throwable $e) {
            return ApiResponse::serverError(message: 'Failed to reject post.', detail: $e->getMessage());
        }
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        try {
            $this->postService->deletePost($id, $request->user());

            return ApiResponse::success(message: 'Post deleted successfully.');
        } catch (PostNotFoundException $e) {
            return ApiResponse::notFound($e->getMessage());
        } catch (Throwable $e) {
            return ApiResponse::serverError(message: 'Failed to delete post.', detail: $e->getMessage());
        }
    }
}
