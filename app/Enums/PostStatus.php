<?php

namespace App\Enums;

enum PostStatus: int
{
    case PENDING  = 1;
    case APPROVED = 2;
    case REJECTED = 3;

    public function label(): string
    {
        return match($this) {
            PostStatus::PENDING  => 'pending',
            PostStatus::APPROVED => 'approved',
            PostStatus::REJECTED => 'rejected',
        };
    }
}
