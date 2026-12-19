<?php

namespace App\Http\Requests;

use App\Enum\CommonStatus;
use App\Models\Tag;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTagRequest extends FormRequest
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
        $tag = $this->route('tag');
        $tagId = $tag instanceof Tag ? $tag->getKey() : $tag;

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('tags', 'name')->ignore($tagId)],
            'slug' => ['required', 'string', 'max:255', Rule::unique('tags', 'slug')->ignore($tagId)],
            'icon' => ['nullable', 'string', 'max:255', Rule::unique('tags', 'icon')->ignore($tagId)],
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
