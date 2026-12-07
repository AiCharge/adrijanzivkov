<?php

namespace App\Enums;

/**
 * What a supporter can cover, the same options as in the supporter presentation.
 */
enum SupporterOfferInterest: string
{
    case Packages = 'packages';
    case Prize = 'prize';
    case Food = 'food';
    case Water = 'water';
    case Plaques = 'plaques';
    case Gifts = 'gifts';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Packages => 'Пакетчиња за деца',
            self::Prize => 'Награда за победниците',
            self::Food => 'Храна за учесниците',
            self::Water => 'Вода за учесниците',
            self::Plaques => 'Плакети за победниците',
            self::Gifts => 'Подароци за учесниците',
            self::Other => 'Нешто друго, во стока или услуга',
        };
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(fn (self $interest): array => [
            'value' => $interest->value,
            'label' => $interest->label(),
        ], self::cases());
    }
}
