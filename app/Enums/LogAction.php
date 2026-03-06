<?php

namespace App\Enums;

enum LogAction: int
{
    case CREATED  = 1;
    case APPROVED = 2;
    case REJECTED = 3;
    case DELETED  = 4;

    public function label(): string
    {
        return match($this) {
            LogAction::CREATED  => 'created',
            LogAction::APPROVED => 'approved',
            LogAction::REJECTED => 'rejected',
            LogAction::DELETED  => 'deleted',
        };
    }
}
