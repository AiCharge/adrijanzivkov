<?php

namespace App\Http\Requests;

use App\Enums\SupporterOfferInterest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSupporterOfferRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:150'],
            'contact_person' => ['nullable', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'interests' => ['present', 'array', 'list'],
            'interests.*' => ['distinct', Rule::enum(SupporterOfferInterest::class)],
            'message' => ['nullable', 'string', 'max:2000'],
            'agreed' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Напишете го името на фирмата или Вашето име.',
            'name.max' => 'Името може да содржи најмногу 150 знаци.',
            'contact_person.max' => 'Името може да содржи најмногу 100 знаци.',
            'phone.required' => 'Оставете телефонски број за да Ве добиеме.',
            'phone.max' => 'Телефонскиот број е предолг.',
            'email.email' => 'Проверете ја е-поштата.',
            'email.max' => 'Е-поштата е предолга.',
            'interests' => 'Изберете од понудените можности.',
            'interests.*.distinct' => 'Изберете од понудените можности.',
            'interests.*.enum' => 'Изберете од понудените можности.',
            'message.max' => 'Пораката може да содржи најмногу 2000 знаци.',
            'agreed.accepted' => 'Мора да се согласите со Условите на користење и Политиката за приватност.',
        ];
    }
}
