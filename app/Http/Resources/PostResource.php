<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'title'           => $this->title,
            'body'            => $this->body,
            'status'          => $this->status->label(),
            'is_deleted'      => (bool) $this->is_deleted,
            'rejected_reason' => $this->rejected_reason,
            'author'          => $this->whenLoaded('author', fn () => [
                'id'   => $this->author->id,
                'name' => $this->author->name,
            ]),
            'approver'        => $this->whenLoaded('approver', fn () => $this->approver ? [
                'id'   => $this->approver->id,
                'name' => $this->approver->name,
            ] : null),
            'created_at'      => $this->created_at?->toIso8601String(),
            'modified_at'     => $this->modified_at?->toIso8601String(),
        ];
    }
}
