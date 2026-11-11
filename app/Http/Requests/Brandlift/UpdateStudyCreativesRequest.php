<?php

namespace App\Http\Requests\Brandlift;

use App\Models\BrandliftStudy;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Gate;

class UpdateStudyCreativesRequest extends BrandliftJsonRequest
{
    public function authorize(): bool|Response
    {
        $study = BrandliftStudy::find($this->input('study_id'));

        // A missing study is reported by the `exists` validation rule.
        return $study ? Gate::inspect('update', $study) : true;
    }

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
