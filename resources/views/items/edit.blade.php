<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            تعديل الأداة
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">

            <form
                method="POST"
                action="{{ route('items.update', $item) }}"
                enctype="multipart/form-data"
                class="space-y-6 rounded-2xl bg-white p-6 shadow-sm sm:p-8"
            >
                @csrf
                @method('PATCH')

                <h1 class="text-2xl font-bold text-gray-900">
                    تعديل بيانات {{ $item->name }}
                </h1>

                <div>
                    <x-input-label for="image" value="صورة الغلاف" />

                    @if ($item->images->isNotEmpty())
                        <img
                            src="{{ asset('storage/' . $item->images->first()->path) }}"
                            alt="{{ $item->name }}"
                            class="mt-3 h-48 w-full rounded-xl bg-gray-100 object-contain"
                        >
                    @endif

                    <input
                        id="image"
                        name="image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="mt-3 block w-full rounded-lg border border-gray-300 p-3 text-sm text-gray-700"
                    >
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>

                @foreach ([
                    'name' => 'اسم الأداة',
                    'pickup_area' => 'منطقة التسليم العامة',
                ] as $field => $label)
                    <div>
                        <x-input-label :for="$field" :value="$label" />

                        <x-text-input
                            :id="$field"
                            :name="$field"
                            type="text"
                            class="mt-1 block w-full"
                            :value="old($field, $item->{$field})"
                            maxlength="150"
                            required
                        />

                        <x-input-error :messages="$errors->get($field)" class="mt-2" />
                    </div>
                @endforeach

                <div>
                    <x-input-label for="category_id" value="التصنيف" />

                    <select
                        id="category_id"
                        name="category_id"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                    >
                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(old('category_id', $item->category_id) == $category->id)
                                @disabled(! $category->is_active)
                            >
                                {{ $category->name }}
                                {{ $category->is_active ? '' : '— غير فعال، اختاري تصنيفاً آخر' }}
                            </option>
                        @endforeach
                    </select>

                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="condition" value="حالة الأداة" />

                    <select
                        id="condition"
                        name="condition"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                    >
                        @foreach ([
                            'new' => 'جديدة',
                            'good' => 'جيدة',
                            'used' => 'مستعملة',
                        ] as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected(old('condition', $item->condition) === $value)
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <x-input-error :messages="$errors->get('condition')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" value="وصف الأداة" />

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        maxlength="5000"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                    >{{ old('description', $item->description) }}</textarea>

                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="max_borrow_days" value="أقصى مدة استعارة بالأيام" />

                    <x-text-input
                        id="max_borrow_days"
                        name="max_borrow_days"
                        type="number"
                        class="mt-1 block w-full"
                        :value="old('max_borrow_days', $item->max_borrow_days)"
                        min="1"
                        max="30"
                        step="1"
                        required
                    />

                    <x-input-error :messages="$errors->get('max_borrow_days')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="usage_rules" value="شروط الاستخدام — اختياري" />

                    <textarea
                        id="usage_rules"
                        name="usage_rules"
                        rows="3"
                        maxlength="2000"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                    >{{ old('usage_rules', $item->usage_rules) }}</textarea>

                    <x-input-error :messages="$errors->get('usage_rules')" class="mt-2" />
                </div>

                <div class="flex items-center gap-4">
                    <button
                        type="submit"
                        class="rounded-lg bg-emerald-700 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-800"
                    >
                        حفظ التعديلات
                    </button>

                    <a href="{{ route('items.mine') }}" class="text-sm text-gray-600">
                        إلغاء
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
