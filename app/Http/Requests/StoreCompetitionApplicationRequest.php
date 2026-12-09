<?php

namespace App\Http\Requests;

use App\Models\CompetitionApplication;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreCompetitionApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'idea' => ['nullable', 'string', 'max:2000'],
            'team_name' => ['required', 'string', 'max:80'],
            'members' => ['required', 'array', 'list', 'min:'.config('competition.min_members'), 'max:'.config('competition.max_members')],
            'members.*' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255'],
            'school' => ['nullable', 'string', 'max:150'],
            'within_age' => ['accepted'],
            'agreed' => ['accepted'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! CompetitionApplication::isOpen()) {
                    $validator->errors()->add('closed', 'Пријавувањето е завршено.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'idea.max' => 'Идејата може да содржи најмногу 2000 знаци.',
            'team_name.required' => 'Дајте му име на тимот.',
            'team_name.max' => 'Името на тимот може да содржи најмногу 80 знаци.',
            'members.required' => 'Тимот треба да има најмалку 3 члена.',
            'members.list' => 'Тимот треба да има најмалку 3 члена.',
            'members.min' => 'Тимот треба да има најмалку 3 члена.',
            'members.max' => 'Тимот може да има најмногу 5 члена.',
            'members.*.required' => 'Напиши име и презиме.',
            'members.*.max' => 'Името може да содржи најмногу 100 знаци.',
            'phone.required' => 'Остави телефонски број за да те добиеме.',
            'phone.max' => 'Телефонскиот број е предолг.',
            'email.required' => 'Остави е-пошта за да ти ги пратиме деталите.',
            'email.email' => 'Провери ја е-поштата.',
            'email.max' => 'Е-поштата е предолга.',
            'school.max' => 'Името на училиштето е предолго.',
            'within_age.accepted' => 'Натпреварот е за млади до 24 години.',
            'agreed.accepted' => 'Мора да се согласите со Условите на користење и Политиката за приватност.',
        ];
    }
}
