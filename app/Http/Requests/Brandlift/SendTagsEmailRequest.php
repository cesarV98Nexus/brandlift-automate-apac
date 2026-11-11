<?php

namespace App\Http\Requests\Brandlift;

use App\Models\BrandliftStudy;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Gate;

class SendTagsEmailRequest extends BrandliftJsonRequest
{
    public function authorize(): bool|Response
    {
        $study = BrandliftStudy::findByLiquidId((string) $this->route('id'));

        // A missing study is reported as 404 by the controller.
        return $study ? Gate::inspect('update', $study) : true;
    }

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
