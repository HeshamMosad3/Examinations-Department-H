<?php

namespace App\Http\Requests\Website;

use App\Support\ContactInput;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** «اطلب عرض سعر لجهتك» (partials/course-corp-modal) */
class StoreQuoteRequest extends FormRequest
{
    public const METHODS = ['حضوري', 'أونلاين'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => ContactInput::phone($this->input('phone')),
            'count' => ContactInput::digits($this->input('count')),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'job' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'field' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^5\d{8}$/'],
            'count' => ['required', 'integer', 'min:1', 'max:100000'],
            'course' => ['required', 'string', Rule::in(array_column(require resource_path('data/courses.php'), 'slug'))],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'method' => ['required', Rule::in(self::METHODS)],
            'city' => ['nullable', 'string', 'max:60', 'required_if:method,حضوري'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
