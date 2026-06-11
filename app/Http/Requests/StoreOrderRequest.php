<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * هر کاربر احراز هویت‌شده‌ای می‌تواند سفارش ثبت کند.
     */
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    /**
     * قوانین اعتبارسنجی سفارش سفارشی کیک.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // اطلاعات تحویل
            'customer_name'   => ['required', 'string', 'max:255'],
            'phone'           => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'address'         => ['required', 'string', 'max:1000'],
            'delivery_date'   => ['nullable', 'date', 'after_or_equal:today'],
            'note'            => ['nullable', 'string', 'max:1000'],

            // پیکربندی سفارشی کیک
            'cake_id'         => ['required', 'exists:cakes,id'],
            'design'          => ['nullable', 'string', 'max:255'],
            'weight'          => ['required', 'numeric', 'min:0.5', 'max:20'],
            'quantity'        => ['required', 'integer', 'min:1', 'max:50'],
            'message_on_cake' => ['nullable', 'string', 'max:120'],

            // افزودنی‌های انتخاب‌شده (اختیاری)
            'toppings'        => ['nullable', 'array'],
            'toppings.*'      => ['integer', 'exists:toppings,id'],
        ];
    }

    /**
     * پیام‌های خطای فارسی.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'وارد کردن نام تحویل‌گیرنده الزامی است.',
            'phone.required'         => 'وارد کردن شماره تماس الزامی است.',
            'phone.regex'            => 'شماره تماس معتبر نیست.',
            'address.required'       => 'وارد کردن آدرس تحویل الزامی است.',
            'cake_id.required'       => 'لطفاً یک کیک پایه انتخاب کنید.',
            'weight.min'             => 'حداقل وزن کیک ۵۰۰ گرم است.',
            'delivery_date.after_or_equal' => 'تاریخ تحویل نمی‌تواند گذشته باشد.',
        ];
    }
}
