<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],

            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('is_active', true),
            ],

            'description' => ['required', 'string', 'max:5000'],

            'condition' => [
                'required',
                Rule::in(['new', 'good', 'used']),
            ],

            'pickup_area' => ['required', 'string', 'max:150'],

            'usage_rules' => ['nullable', 'string', 'max:2000'],

            'max_borrow_days' => [
                'required',
                'integer',
                'min:1',
                'max:30',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=6000,max_height=6000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'حقل :attribute مطلوب.',
            'string' => 'حقل :attribute يجب أن يكون نصاً.',
            'integer' => 'حقل :attribute يجب أن يكون عدداً صحيحاً.',
            'name.max' => 'اسم الأداة يجب ألا يتجاوز 150 حرفاً.',
            'category_id.exists' => 'اختاري تصنيفاً متاحاً من القائمة.',
            'condition.in' => 'اختاري حالة صحيحة للأداة.',
            'description.max' => 'الوصف يجب ألا يتجاوز 5000 حرف.',
            'pickup_area.max' => 'منطقة التسليم يجب ألا تتجاوز 150 حرفاً.',
            'usage_rules.max' => 'شروط الاستخدام يجب ألا تتجاوز 2000 حرف.',
            'max_borrow_days.min' => 'مدة الاستعارة يوم واحد على الأقل.',
            'max_borrow_days.max' => 'مدة الاستعارة لا تتجاوز 30 يوماً.',
            'image.image' => 'الملف المختار يجب أن يكون صورة.',
            'image.mimes' => 'الصيغ المسموحة هي JPG وPNG وWebP.',
            'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 MB.',
            'image.uploaded' => 'تعذر رفع الصورة. جرّبي صورة أصغر.',
            'image.dimensions' => 'أبعاد الصورة يجب ألا تتجاوز 6000 × 6000 بكسل.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'اسم الأداة',
            'category_id' => 'التصنيف',
            'description' => 'الوصف',
            'condition' => 'حالة الأداة',
            'pickup_area' => 'منطقة التسليم',
            'usage_rules' => 'شروط الاستخدام',
            'max_borrow_days' => 'أقصى مدة استعارة',
        ];
    }
}
