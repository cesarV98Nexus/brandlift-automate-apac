<?php

namespace App\Http\Requests\Brandlift;

use App\Models\BrandliftStudy;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Gate;

class StoreStudyTagsRequest extends BrandliftJsonRequest
{
    public function authorize(): bool|Response
    {
        $study = BrandliftStudy::find($this->input('study_id'));

        // A missing study is reported by the `exists` validation rule.
        return $study ? Gate::inspect('update', $study) : true;
    }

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
