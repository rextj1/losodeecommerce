<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'stock_quantity' => ['sometimes', 'integer', 'min:0'],
            'stock_adjustment' => ['sometimes', 'integer'],
            'status' => ['sometimes', 'string', Rule::in(['active', 'inactive'])],
        ];
    }

    /**
     * Get the "after" validation callables for the request.
     *
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $updatableFields = ['name', 'description', 'price', 'stock_quantity', 'stock_adjustment', 'status'];
                $hasAtLeastOneField = collect($updatableFields)->contains(fn (string $field): bool => $this->exists($field));

                if (! $hasAtLeastOneField) {
                    $validator->errors()->add('payload', 'At least one updatable field is required.');
                }

                if ($this->exists('stock_quantity') && $this->exists('stock_adjustment')) {
                    $validator->errors()->add('stock_adjustment', 'Use stock_quantity or stock_adjustment, not both.');
                }
            },
        ];
    }
}
