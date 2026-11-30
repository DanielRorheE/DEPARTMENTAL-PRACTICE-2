<?php

namespace App\Http\Requests\Equipment;

use App\Models\Equipment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Shared validation rules for creating and updating equipment.
 *
 * Keeping the rules in one place guarantees the same server-side constraints
 * are applied to both add and edit forms.
 */
abstract class EquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Route middleware already requires authentication; this is a second
        // guard so the request cannot be reused outside the admin area.
        return auth()->check();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'equipment_name' => ['required', 'string', 'min:2', 'max:255'],
            'category' => ['required', Rule::in(Equipment::CATEGORIES)],
            'unit_price' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'availability_status' => ['required', Rule::in(Equipment::AVAILABILITY_STATUSES)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'equipment_name.required' => 'The equipment name is required.',
            'equipment_name.min' => 'The equipment name must be at least 2 characters.',
            'category.required' => 'Choose a category.',
            'category.in' => 'Choose one of the following categories: paddles, balls, nets, or accessories.',
            'unit_price.required' => 'The unit price is required.',
            'unit_price.numeric' => 'The unit price must be a number.',
            'unit_price.min' => 'The unit price cannot be negative.',
            'unit_price.decimal' => 'The unit price cannot have more than 2 decimal places.',
            'description.required' => 'The description is required.',
            'description.min' => 'The description must be at least 10 characters and include relevant specifications.',
            'availability_status.required' => 'Choose an availability status.',
            'availability_status.in' => 'Availability must be available or unavailable.',
        ];
    }
}
