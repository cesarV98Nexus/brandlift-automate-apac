<?php

namespace App\Enums;

/**
 * Destination where a study's creatives are delivered.
 */
enum BrandliftPlatform: string
{
    case Zip = 'zip';
    case Cm360 = 'cm360';
    case Dv360 = 'dv360';

    public function label(): string
    {
        return match ($this) {
            self::Zip => 'ZIPs',
            self::Cm360 => 'CM360',
            self::Dv360 => 'DV360',
        };
    }

    public function isEnabled(): bool
    {
        return (bool) config("brandlift.platforms.{$this->value}.enabled", false);
    }

    /**
     * @return array<int, self>
     */
    public static function enabledCases(): array
    {
        return array_values(array_filter(self::cases(), fn (self $platform): bool => $platform->isEnabled()));
    }
}
