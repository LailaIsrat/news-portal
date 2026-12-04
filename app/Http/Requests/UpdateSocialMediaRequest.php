<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
        return [
            'name'    => 'required|string|max:255',
            'slug'    => 'required|string|max:255|unique:table_name,slug',
            //for update
            //'slug'    => [
              //  'required',
              //  'string',
              //  'max:255',
               // Rule::unique('table_name', 'slug')->ignore($this->route('route_name')->id),
            //],
            'status'  => 'required|in:' . implode(',', array_keys(UpdateSocialMediaRequest::STATUS_LIST)),
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }
}
