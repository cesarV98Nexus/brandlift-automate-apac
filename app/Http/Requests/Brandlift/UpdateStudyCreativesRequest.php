<?php

namespace App\Http\Requests\Brandlift;

use Illuminate\Contracts\Validation\ValidationRule;

class UpdateStudyCreativesRequest extends BrandliftJsonRequest
{
    protected function failureMessage(): string
    {
        return 'Datos de entrada inválidos';
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'study_id' => 'required|integer|exists:brandlift_studies,id',
            'creatives' => 'required|array|min:1',
            'creatives.*.question_number' => 'required|integer|min:1',
            'creatives.*.html' => 'required|string',
            'creatives.*.variant_key' => 'nullable|string|max:255',
            'questions' => 'nullable|array',
        ];
    }
}
