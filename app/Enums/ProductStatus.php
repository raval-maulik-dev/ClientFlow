<?php

namespace App\Enums;

enum ProductStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Draft = 'draft';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Inactive => 'Inactive',
            self::Draft => 'Draft',
        };
    }

    /** @return array<string, string> */
    public function badgeClasses(): array
    {
        return match ($this) {
            self::Active => [
                'bg' => 'bg-green-50 dark:bg-green-950/30',
                'text' => 'text-green-700 dark:text-green-400',
                'border' => 'border-green-200 dark:border-green-900',
            ],
            self::Inactive => [
                'bg' => 'bg-red-50 dark:bg-red-950/30',
                'text' => 'text-red-700 dark:text-red-400',
                'border' => 'border-red-200 dark:border-red-900',
            ],
            self::Draft => [
                'bg' => 'bg-subtle',
                'text' => 'text-dim',
                'border' => 'border-line',
            ],
        };
    }
}
