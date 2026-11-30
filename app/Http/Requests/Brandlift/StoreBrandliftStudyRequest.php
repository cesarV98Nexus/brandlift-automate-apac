<?php

namespace App\Http\Requests\Brandlift;

use App\Enums\BrandliftPlatform;
use App\Models\BrandliftStudy;
use Closure;
use Illuminate\Auth\Access\Response;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreBrandliftStudyRequest extends BrandliftJsonRequest
{
    public function authorize(): bool|Response
    {
        return Gate::inspect('create', [BrandliftStudy::class, $this->input('market')]);
    }

    protected function failureMessage(): string
    {
        return __('Datos inválidos para guardar el brandlift.');
    }

    /**
     * Normalize empty optional fields to null so nullable rules (e.g. end_date) don't fail.
     */
    protected function prepareForValidation(): void
    {
        $normalized = [];

        // Requests from before the platform selector existed always meant CM360.
        if (blank($this->input('platform'))) {
            $normalized['platform'] = BrandliftPlatform::Cm360->value;
        }

        foreach (['end_date', 'investment', 'cm360_site_id', 'cm360_profile_id', 'cm360_advertiser_id', 'campaign_objective'] as $field) {
            if ($this->input($field) === '') {
                $normalized[$field] = null;
            }
        }

        if (is_array($this->input('audiences'))) {
            $normalized['audiences'] = array_map(fn ($a) => is_string($a) ? trim($a) : $a, $this->input('audiences'));
        }

        $this->merge($normalized);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'market' => 'required|string|max:50',
            'platform' => ['required', Rule::enum(BrandliftPlatform::class)->only(BrandliftPlatform::enabledCases())],
            'campaign_name' => 'required|string|max:255',
            'campaign_objective' => 'nullable|string|max:255',
            'question_count' => 'required|integer|min:1',
            'creative_width' => 'required|integer|min:1',
            'creative_height' => 'required|integer|min:1',
            'sheet_id' => 'nullable|string',
            'questions' => 'required|array|min:1|max:2',
            'questions.*.question_number' => 'required|integer|min:1',
            'questions.*.question_text' => 'required|string',
            'questions.*.answers' => 'required|array|min:2',
            'questions.*.creative_html' => 'nullable|string',
            'creatives' => 'nullable|array',
            'creatives.*.question_number' => 'required|integer|min:1',
            'creatives.*.variant_key' => 'required|string|max:255|distinct',
            'creatives.*.html' => 'required|string',
            'client_name' => [
                Rule::when($this->input('platform') === BrandliftPlatform::Zip->value, ['required'], ['nullable']),
                'string',
                'max:255',
            ],
            'audiences' => 'nullable|array',
            'audiences.*' => [
                'required',
                'string',
                'distinct:ignore_case',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $clean = strtolower(str_replace([' ', '_', '-'], '', (string) $value));
                    if (in_array($clean, ['adexposed', 'control'])) {
                        $fail(__("No es necesario agregar ':value' como audiencia, ya que la plataforma las genera automáticamente por defecto.", ['value' => $value]));
                    }
                },
            ],
            'dps_tags' => 'nullable|array',
            'end_date' => 'nullable|date|after_or_equal:today',
            'investment' => 'nullable|string',
            'cm360_site_id' => 'nullable|string',
            'cm360_profile_id' => 'nullable|string',
            'cm360_advertiser_id' => 'nullable|string',
            'theme_colors' => 'nullable',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'platform.required' => __('Selecciona la plataforma de destino del brandlift.'),
            'platform.enum' => __('La plataforma seleccionada no está disponible.'),
            'client_name.required' => __('Ingresa el nombre del cliente'),
            'end_date.after_or_equal' => __('La fecha de finalización no puede ser una fecha pasada.'),
            'audiences.*.required' => __('No se permiten grupos de audiencia con nombres vacíos.'),
            'audiences.*.distinct' => __('No se pueden repetir los nombres de los grupos de audiencia.'),
        ];
    }
}
