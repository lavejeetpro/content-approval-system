<?php

namespace App\Http\Requests;

use App\Enums\PostStatus;
use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Post|null $post */
        $post = Post::where('is_deleted', 0)->find($this->route('id'));

        if (! $post) {
            return false;
        }

        return $post->user_id === $this->user()->id
            && $post->status === PostStatus::PENDING;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'body'  => ['required', 'string', 'max:5000'],
        ];
    }
}
