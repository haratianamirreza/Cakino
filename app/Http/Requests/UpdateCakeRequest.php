<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCakeRequest extends FormRequest
{
    /**
     * فقط مدیر اجازه ویرایش کیک دارد.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $cake = $this->route('cake');

        return [
            'category_id'  => ['required', 'exists:categories,id'],
            'name'         => ['required', 'string', 'max:255'],
            'slug'         => ['nullable', 'string', 'max:255', Rule::unique('cakes', 'slug')->ignore($cake)],
            'description'  => ['nullable', 'string', 'max:2000'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'base_price'   => ['required', 'integer', 'min:0'],
            'base_weight'  => ['required', 'numeric', 'min:0.25', 'max:20'],
            'is_available' => ['nullable', 'boolean'],
        ];
    }
}
