<?php

namespace App\Http\Requests\Brandlift;

use Illuminate\Contracts\Validation\ValidationRule;

class PushToCm360Request extends BrandliftJsonRequest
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
