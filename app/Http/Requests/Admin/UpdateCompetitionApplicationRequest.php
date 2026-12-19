<?php

namespace App\Http\Requests\Admin;

use App\Enums\CompetitionApplicationStatus;
use App\Enums\CompetitionCallStatus;
use App\Enums\TshirtSize;
use App\Models\CompetitionApplication;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCompetitionApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The call fields are optional, so a save of only the status and notes keeps the members as they are.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var CompetitionApplication $application */
        $application = $this->route('competition_application');

        return [
            'status' => ['required', Rule::enum(CompetitionApplicationStatus::class)],
            'notes' => ['nullable', 'string', 'max:10000'],
            'call_status' => ['sometimes', 'required', Rule::enum(CompetitionCallStatus::class)],
            'email' => ['sometimes', 'nullable', 'email', 'max:255'],
            'brings_laptop' => ['sometimes', 'nullable', 'boolean'],
            'participants' => ['sometimes', 'array', 'max:'.config('competition.max_members')],
            'participants.*.id' => [
                'nullable',
                'integer',
                Rule::exists('competition_participants', 'id')->where('competition_application_id', $application->id),
            ],
            'participants.*.name' => ['required', 'string', 'max:100'],
            'participants.*.email' => ['nullable', 'email', 'max:255'],
            'participants.*.birth_year' => ['nullable', 'integer', 'between:1990,2020'],
            'participants.*.is_minor' => ['nullable', 'boolean'],
            'participants.*.is_attending' => ['nullable', 'boolean'],
            'participants.*.tshirt_size' => ['nullable', Rule::enum(TshirtSize::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Статусот е задолжителен.',
            'status.enum' => 'Избраниот статус не е валиден.',
            'notes.max' => 'Белешките може да содржат најмногу 10000 знаци.',
            'call_status.required' => 'Изберете како заврши повикот.',
            'call_status.enum' => 'Избраниот статус на повикот не е валиден.',
            'email.email' => 'Проверете ја е-поштата.',
            'email.max' => 'Е-поштата е предолга.',
            'participants.max' => 'Тимот може да има најмногу '.config('competition.max_members').' члена.',
            'participants.*.id.exists' => 'Овој член не е од овој тим.',
            'participants.*.name.required' => 'Напишете име и презиме.',
            'participants.*.name.max' => 'Името може да содржи најмногу 100 знаци.',
            'participants.*.email.email' => 'Проверете ја е-поштата.',
            'participants.*.email.max' => 'Е-поштата е предолга.',
            'participants.*.birth_year.integer' => 'Годиштето е број, на пример 2008.',
            'participants.*.birth_year.between' => 'Годиштето треба да е меѓу 1990 и 2020.',
            'participants.*.tshirt_size.enum' => 'Изберете големина од листата.',
        ];
    }
}
