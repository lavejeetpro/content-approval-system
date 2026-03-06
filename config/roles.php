<?php

use App\Enums\UserRole;

return [
    'author'  => UserRole::AUTHOR->value,
    'manager' => UserRole::MANAGER->value,
    'admin'   => UserRole::ADMIN->value,
];
