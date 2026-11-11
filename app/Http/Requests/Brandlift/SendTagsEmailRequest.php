<?php

namespace App\Http\Requests\Brandlift;

use Illuminate\Contracts\Validation\ValidationRule;

class SendTagsEmailRequest extends BrandliftJsonRequest
{
    protected function failureMessage(): string
    {
        return 'Por favor indica los correos electrónicos destinatarios.';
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
