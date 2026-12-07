<?php

namespace App\Enums;

enum SupporterOfferStatus: string
{
    case New = 'new';
    case Talking = 'talking';
    case Confirmed = 'confirmed';
    case Declined = 'declined';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Ново',
            self::Talking => 'Во разговор',
            self::Confirmed => 'Потврдено',
            self::Declined => 'Откажано',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::New => 'info',
            self::Talking => 'neutral',
            self::Confirmed => 'success',
            self::Declined => 'danger',
        };
    }

    /**
     * @return list<array{value: string, label: string, color: string}>
     */
    public static function options(): array
    {
        return array_map(fn (self $status): array => [
            'value' => $status->value,
            'label' => $status->label(),
            'color' => $status->color(),
        ], self::cases());
    }
}
