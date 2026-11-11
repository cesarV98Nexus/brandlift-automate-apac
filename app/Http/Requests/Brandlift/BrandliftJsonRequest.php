<?php

namespace App\Http\Requests\Brandlift;

use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class BrandliftJsonRequest extends FormRequest
{
    public function authorize(): bool|Response
    {
        return true;
    }

    /**
     * Message shown to the user (frontend toasts) when validation fails.
     */
    abstract protected function failureMessage(): string;

    /**
     * Keep the `{success, message, errors}` 422 shape the frontend already consumes.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => $this->failureMessage(),
            'errors' => $validator->errors(),
        ], 422));
    }
}
