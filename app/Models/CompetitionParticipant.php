<?php

namespace App\Models;

use App\Enums\TshirtSize;
use Database\Factories\CompetitionParticipantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A member of a competition team, as confirmed on the call: the name for the accreditation, the e-mail for the certificate, the year of birth, whether they come and their t-shirt size. */
class CompetitionParticipant extends Model
{
    /** @use HasFactory<CompetitionParticipantFactory> */
    use HasFactory;

    protected $fillable = [
        'position',
        'submitted_name',
        'name',
        'email',
        'birth_year',
        'is_minor',
        'is_attending',
        'tshirt_size',
    ];

    /**
     * @return BelongsTo<CompetitionApplication, $this>
     */
    public function competitionApplication(): BelongsTo
    {
        return $this->belongsTo(CompetitionApplication::class);
    }

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'birth_year' => 'integer',
            'is_minor' => 'boolean',
            'is_attending' => 'boolean',
            'tshirt_size' => TshirtSize::class,
        ];
    }
}
