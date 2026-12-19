<?php

namespace App\Http\Requests;

use App\Models\Reaction;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enum\CommonStatus;

class UpdateReactionRequest extends FormRequest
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
        $reaction = $this->route('reaction');
        $reactionId = $reaction instanceof Reaction ? $reaction->getKey() : $reaction;

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('reactions', 'name')->ignore($reactionId)],
            'slug' => ['required', 'string', 'max:255', Rule::unique('reactions', 'slug')->ignore($reactionId)],
            'icon_type' => ['required', Rule::in(array_keys(Reaction::ICON_TYPE_LIST))],
            'icon' => [
                'exclude_unless:icon_type,' . Reaction::ICON_TYPE_FONT,
                'required',
                'string',
                'max:255',
                Rule::unique('reactions', 'icon')->where('icon_type', Reaction::ICON_TYPE_FONT)->ignore($reactionId),
            ],
            'svg_icon' => [
                'exclude_unless:icon_type,' . Reaction::ICON_TYPE_SVG,
                'required',
                'string',
                'max:10000',
                Rule::unique('reactions', 'svg_icon')->where('icon_type', Reaction::ICON_TYPE_SVG)->ignore($reactionId),
            ],
            'status' => ['required', Rule::in(array_map(
                static fn(CommonStatus $status): int => $status->value,
                CommonStatus::cases(),
            ))],
        ];
    }

    protected function prepareForValidation(): void
    {
        $isFontIcon = (int) $this->input('icon_type') === Reaction::ICON_TYPE_FONT;

        $this->merge([
            'icon' => $isFontIcon ? $this->input('icon') : null,
            'svg_icon' => $isFontIcon ? null : $this->input('svg_icon'),
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.unique' => 'A reaction with this name already exists.',
            'slug.unique' => 'A reaction with this slug already exists.',
            'icon.required' => 'Enter a font icon when Font Icon is selected.',
            'icon.unique' => 'This font icon is already used by another reaction.',
            'svg_icon.required' => 'Enter SVG markup when SVG Icon is selected.',
            'svg_icon.unique' => 'This SVG icon is already used by another reaction.',
        ];
    }
}
