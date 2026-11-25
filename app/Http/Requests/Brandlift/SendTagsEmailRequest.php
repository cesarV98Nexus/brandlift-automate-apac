<?php

namespace App\Http\Requests\Brandlift;

use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Gate;

class SendTagsEmailRequest extends BrandliftJsonRequest
{
    public function authorize(): bool|Response
    {
        return Gate::inspect('update', $this->route('study'));
    }

    protected function failureMessage(): string
    {
        return __('Por favor indica los correos electrónicos destinatarios.');
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'emails' => 'required',
            'message' => 'nullable|string|max:3000',
        ];
    }
}
