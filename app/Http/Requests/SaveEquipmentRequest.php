<?php

namespace App\Http\Requests;

use App\Models\Equipment;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveEquipmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user) {
            return false;
        }

        $equipment = $this->route('equipment');

        if ($equipment instanceof Equipment) {
            return $user->can('update', $equipment);
        }

        return $user->can('create', Equipment::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $equipment = $this->route('equipment');
        $uniqueCode = Rule::unique('equipment', 'code');

        if ($equipment instanceof Equipment) {
            $uniqueCode->ignore($equipment);
        }

        return [
            'code' => ['required', 'string', 'max:64', $uniqueCode],
            'name' => ['required', 'string', 'max:191'],
            'category' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'condition' => ['required', Rule::in(Equipment::CONDITIONS)],
            'location' => ['required', 'string', 'max:191'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
