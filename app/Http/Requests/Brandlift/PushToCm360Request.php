<?php

namespace App\Http\Requests\Brandlift;

use App\Models\BrandliftStudy;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Gate;

class PushToCm360Request extends BrandliftJsonRequest
{
    public function authorize(): bool|Response
    {
        $study = BrandliftStudy::find($this->input('study_id'));

        return $study
            ? Gate::inspect('update', $study)
            : Gate::inspect('create', [BrandliftStudy::class, $this->input('market')]);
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
            'profile_id' => 'required|string',
            'advertiser_id' => 'required|string',
            'site_id' => 'required|string',
            'market' => 'required|string|max:50',
            'client_name' => 'nullable|string|max:255',
            'campaign_name' => 'required|string|max:255',
            'creative_name' => 'nullable|string|max:255',
            'backup_image' => 'nullable|string',
            'creatives' => 'required|array|min:1|max:10',
            'creatives.*.question_number' => 'required|integer|min:1',
            'creatives.*.html' => 'required|string',
            'creatives.*.width' => 'required|integer|min:1',
            'creatives.*.height' => 'required|integer|min:1',
            'creatives.*.variant_key' => 'nullable|string|max:255',
            'study_id' => 'nullable|integer|exists:brandlift_studies,id',
        ];
    }
}
