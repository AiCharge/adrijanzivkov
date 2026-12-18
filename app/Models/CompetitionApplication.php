<?php

namespace App\Models;

use App\Enums\CompetitionApplicationStatus;
use App\Enums\CompetitionCallStatus;
use Carbon\CarbonInterface;
use Database\Factories\CompetitionApplicationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Date;

class CompetitionApplication extends Model
{
    /** @use HasFactory<CompetitionApplicationFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => CompetitionApplicationStatus::New->value,
        'call_status' => CompetitionCallStatus::NotCalled->value,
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

    /**
     * The members as confirmed on the call. The members column keeps the names exactly as the team sent them.
     *
     * @return HasMany<CompetitionParticipant, $this>
     */
    public function participants(): HasMany
    {
        return $this->hasMany(CompetitionParticipant::class)->orderBy('position');
    }

    protected function casts(): array
    {
        return [
            'members' => 'array',
            'status' => CompetitionApplicationStatus::class,
            'call_status' => CompetitionCallStatus::class,
            'called_at' => 'datetime',
            'brings_laptop' => 'boolean',
        ];
    }
}
