<?php

namespace App\Http\Requests;

use App\Enum\CommonStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('tags', 'name')],
            'slug' => ['required', 'string', 'max:255', Rule::unique('tags', 'slug')],
            'icon' => ['nullable', 'string', 'max:255', Rule::unique('tags', 'icon')],
            'status' => ['required', Rule::in(array_map(
                static fn(CommonStatus $status): int => $status->value,
                CommonStatus::cases(),
            ))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.unique' => 'A tag with this name already exists.',
            'slug.unique' => 'A tag with this slug already exists.',
            'icon.unique' => 'This icon is already used by another tag.',
        ];
    }
}
