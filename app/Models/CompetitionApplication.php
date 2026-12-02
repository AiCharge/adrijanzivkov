<?php

namespace App\Models;

use App\Enums\CompetitionApplicationStatus;
use Carbon\CarbonInterface;
use Database\Factories\CompetitionApplicationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;

class CompetitionApplication extends Model
{
    /** @use HasFactory<CompetitionApplicationFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => CompetitionApplicationStatus::New->value,
    ];

    public static function closesAt(): CarbonInterface
    {
        return Date::parse(config('competition.applications_close_at'), config('competition.timezone'));
    }

    public static function hasEnded(): bool
    {
        return Date::now()->greaterThan(Date::parse(config('competition.ends_at'), config('competition.timezone')));
    }

    public static function isOpen(): bool
    {
        return Date::now()->lessThanOrEqualTo(self::closesAt());
    }

    protected function casts(): array
    {
        return [
            'members' => 'array',
            'has_minors' => 'boolean',
            'status' => CompetitionApplicationStatus::class,
        ];
    }
}
