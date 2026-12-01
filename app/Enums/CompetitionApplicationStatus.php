<?php

namespace App\Enums;

enum CompetitionApplicationStatus: string
{
    case New = 'new';
    case Accepted = 'accepted';
    case Reserve = 'reserve';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Ново',
            self::Accepted => 'Прифатено',
            self::Reserve => 'Резерва',
            self::Rejected => 'Одбиено',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::New => 'info',
            self::Accepted => 'success',
            self::Reserve => 'neutral',
            self::Rejected => 'danger',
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
