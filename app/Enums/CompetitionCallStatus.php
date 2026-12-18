<?php

namespace App\Enums;

/** Where the call to a team stands, so whoever calls sees who is left. */
enum CompetitionCallStatus: string
{
    case NotCalled = 'not_called';
    case NoAnswer = 'no_answer';
    case MessageSent = 'message_sent';
    case Confirmed = 'confirmed';
    case Declined = 'declined';

    public function label(): string
    {
        return match ($this) {
            self::NotCalled => 'Не е јавено',
            self::NoAnswer => 'Не се јавуваат',
            self::MessageSent => 'Пратена порака',
            self::Confirmed => 'Потврдено',
            self::Declined => 'Не доаѓаат',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::NotCalled => 'neutral',
            self::NoAnswer, self::MessageSent => 'info',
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
