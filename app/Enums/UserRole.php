<?php

namespace App\Enums;

enum UserRole: int
{
    case AUTHOR  = 1;
    case MANAGER = 2;
    case ADMIN   = 3;

    public function label(): string
    {
        return match($this) {
            UserRole::AUTHOR  => 'author',
            UserRole::MANAGER => 'manager',
            UserRole::ADMIN   => 'admin',
        };
    }

    public static function fromName(string $name): self
    {
        foreach (self::cases() as $case) {
            if (strtolower($case->name) === strtolower($name)) {
                return $case;
            }
        }

        throw new \ValueError("'{$name}' is not a valid UserRole name.");
    }
}
