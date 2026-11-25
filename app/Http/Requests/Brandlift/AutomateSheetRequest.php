<?php

namespace App\Http\Requests\Brandlift;

use App\Models\BrandliftStudy;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Gate;

class AutomateSheetRequest extends BrandliftJsonRequest
{
    public function authorize(): bool|Response
    {
        return Gate::inspect('create', [BrandliftStudy::class, $this->input('market')]);
    }

    protected function failureMessage(): string
    {
        return __('Faltan datos de mercado o campaña.');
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
