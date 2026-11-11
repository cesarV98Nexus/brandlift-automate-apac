<?php

namespace App\Http\Requests\Brandlift;

use Illuminate\Contracts\Validation\ValidationRule;

class StoreStudyTagsRequest extends BrandliftJsonRequest
{
    protected function failureMessage(): string
    {
        return 'Datos inválidos';
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'study_id' => 'required|exists:brandlift_studies,id',
            'tags' => 'required|array',
            'tags.*.status' => 'required|string',
            'tags.*.question_number' => 'nullable|integer',
            'tags.*.creative_name' => 'nullable|string',
            'tags.*.tag_type' => 'nullable|string',
            'tags.*.placement_id' => 'nullable|string',
            'tags.*.tag_script' => 'nullable|string',
            'tags.*.error' => 'nullable|string',
        ];
    }
}
