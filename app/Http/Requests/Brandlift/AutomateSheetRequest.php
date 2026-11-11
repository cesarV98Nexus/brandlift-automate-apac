<?php

namespace App\Http\Requests\Brandlift;

use Illuminate\Contracts\Validation\ValidationRule;

class AutomateSheetRequest extends BrandliftJsonRequest
{
    protected function failureMessage(): string
    {
        return 'Faltan datos de mercado o campaña.';
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'market' => 'required|string|max:50',
            'campaign_name' => 'required|string|max:255',
            'client_name' => 'nullable|string|max:255',
        ];
    }
}
