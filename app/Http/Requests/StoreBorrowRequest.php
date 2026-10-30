<?php

namespace App\Http\Requests;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;

class StoreBorrowRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('item');

        return $item instanceof Item
            && $this->user() !== null
            && $this->user()->id !== $item->owner_id;
    }

    public function rules(): array
    {
        return [
            'start_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
            ],

            'end_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],

            'purpose' => [
                'required',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.required' => 'حددي تاريخ بداية الاستعارة.',
            'start_date.date_format' => 'تاريخ البداية غير صحيح.',
            'start_date.after_or_equal' => 'البداية يجب أن تكون اليوم أو بعده.',

            'end_date.required' => 'حددي تاريخ الإرجاع.',
            'end_date.date_format' => 'تاريخ الإرجاع غير صحيح.',
            'end_date.after_or_equal' => 'الإرجاع لا يمكن أن يكون قبل البداية.',

            'purpose.required' => 'اكتبي سبب الاستعارة.',
            'purpose.string' => 'سبب الاستعارة يجب أن يكون نصاً.',
            'purpose.max' => 'سبب الاستعارة يجب ألا يتجاوز 1000 حرف.',
        ];
    }
}
