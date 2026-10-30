<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            إضافة أداة
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">

            <form
                method="POST"
                action="{{ route('items.store') }}"
                class="space-y-6 rounded-2xl bg-white p-6 shadow-sm sm:p-8"
                enctype="multipart/form-data"
            >
                @csrf

                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        شارك أداة مع مجتمعك
                    </h1>

                    <p class="mt-2 text-sm text-gray-500">
                        اكتب تفاصيل واضحة حتى يعرف المستعير إذا الأداة تناسبه.
                    </p>
                </div>

                <div>
                    <x-input-label for="image" value="صورة الأداة — اختياري" />

                    <input
                        id="image"
                        name="image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="mt-2 block w-full rounded-lg border border-gray-300 p-3 text-sm text-gray-700"
                    >

                    <p class="mt-2 text-xs text-gray-500">
                        JPG أو PNG أو WebP، بحجم أقصاه 2 MB.
                    </p>

                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="name" value="اسم الأداة" />

                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        class="mt-1 block w-full"
                        :value="old('name')"
                        maxlength="150"
                        required
                    />

                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="category_id" value="التصنيف" />

                    <select
                        id="category_id"
                        name="category_id"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                    >
                        <option value="">اختاري التصنيف</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" value="وصف الأداة" />

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        maxlength="5000"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                    >{{ old('description') }}</textarea>

                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="condition" value="حالة الأداة" />

                    <select
                        id="condition"
                        name="condition"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                    >
                        <option value="new" @selected(old('condition', 'good') === 'new')>
                            جديدة
                        </option>
                        <option value="good" @selected(old('condition', 'good') === 'good')>
                            جيدة
                        </option>
                        <option value="used" @selected(old('condition', 'good') === 'used')>
                            مستعملة
                        </option>
                    </select>

                    <x-input-error :messages="$errors->get('condition')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="pickup_area" value="منطقة التسليم العامة" />

                    <x-text-input
                        id="pickup_area"
                        name="pickup_area"
                        type="text"
                        class="mt-1 block w-full"
                        :value="old('pickup_area')"
                        maxlength="150"
                        placeholder="مثلاً: الحرم الجامعي — كلية الهندسة"
                        required
                    />

                    <p class="mt-2 text-xs text-gray-500">
                        تظهر للجميع؛ اكتبي منطقة عامة بدون عنوان بيت أو رقم هاتف.
                    </p>

                    <x-input-error :messages="$errors->get('pickup_area')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="max_borrow_days" value="أقصى مدة استعارة بالأيام" />

                    <x-text-input
                        id="max_borrow_days"
                        name="max_borrow_days"
                        type="number"
                        class="mt-1 block w-full"
                        :value="old('max_borrow_days', 7)"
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
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                    >{{ old('usage_rules') }}</textarea>

                    <x-input-error :messages="$errors->get('usage_rules')" class="mt-2" />
                </div>

                <div class="flex items-center gap-4 border-t border-gray-100 pt-6">
                    <button
                        type="submit"
                        class="rounded-lg bg-emerald-700 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                    >
                        نشر الأداة
                    </button>

                    <a
                        href="{{ route('items.index') }}"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        إلغاء
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
