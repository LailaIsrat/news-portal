<?php

namespace App\Http\Requests;

use App\Enum\CommonStatus;
use App\Models\SocialMedia;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSocialMediaRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $iconType = $this->input('icon_type');
        $socialMedia = $this->route('social_media');
        $socialMediaId = $socialMedia instanceof SocialMedia ? $socialMedia->getKey() : $socialMedia;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('social_media', 'name')->where('icon_type', $iconType)->ignore($socialMediaId),
            ],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('social_media', 'slug')->where('icon_type', $iconType)->ignore($socialMediaId),
            ],
            'icon_type' => ['required', Rule::in(array_keys(SocialMedia::ICON_TYPE_LIST))],
            'status' => ['required', Rule::in(array_map(
                static fn(CommonStatus $status): int => $status->value,
                CommonStatus::cases(),
            ))],
            'icon' => [
                'exclude_unless:icon_type,' . SocialMedia::ICON_TYPE_FONT,
                'required',
                'string',
                'max:255',
                Rule::unique('social_media', 'icon')
                    ->where('icon_type', SocialMedia::ICON_TYPE_FONT)
                    ->ignore($socialMediaId),
            ],
            'svg_icon' => [
                'exclude_unless:icon_type,' . SocialMedia::ICON_TYPE_SVG,
                'required',
                'string',
                'max:10000',
                Rule::unique('social_media', 'svg_icon')
                    ->where('icon_type', SocialMedia::ICON_TYPE_SVG)
                    ->ignore($socialMediaId),
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $isFontIcon = (int) $this->input('icon_type') === SocialMedia::ICON_TYPE_FONT;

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
            'name.unique' => 'This name is already used by another item with the same icon type.',
            'slug.unique' => 'This slug is already used by another item with the same icon type.',
            'icon.required' => 'Enter a font icon when Font Icon is selected.',
            'icon.unique' => 'This font icon is already used by another item with Font Icon type.',
            'svg_icon.required' => 'Enter SVG markup when SVG Icon is selected.',
            'svg_icon.unique' => 'This SVG icon is already used by another item with SVG Icon type.',
        ];
    }
}
