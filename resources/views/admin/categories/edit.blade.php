<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            تعديل التصنيف
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">

            <form
                method="POST"
                action="{{ route('admin.categories.update', $category) }}"
                class="space-y-6 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm"
            >
                @csrf
                @method('PATCH')

                <h1 class="text-2xl font-bold text-gray-900">
                    تعديل {{ $category->name }}
                </h1>

                <div>
                    <x-input-label for="name" value="اسم التصنيف" />

                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        class="mt-1 block w-full"
                        :value="old('name', $category->name)"
                        maxlength="100"
                        required
                    />

                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="description" value="الوصف — اختياري" />

                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        maxlength="1000"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                    >{{ old('description', $category->description) }}</textarea>

                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="is_active" value="حالة التصنيف" />

                    <select
                        id="is_active"
                        name="is_active"
                        required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                    >
                        <option
                            value="1"
                            @selected((string) old('is_active', (int) $category->is_active) === '1')
                        >
                            فعال
                        </option>

                        <option
                            value="0"
                            @selected((string) old('is_active', (int) $category->is_active) === '0')
                        >
                            متوقف
                        </option>
                    </select>

                    <p class="mt-2 text-xs leading-6 text-gray-500">
                        إيقاف التصنيف يمنع اختياره للأدوات الجديدة،
                        ولا يحذف الأدوات المرتبطة به.
                    </p>

                    <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
                </div>

                <div class="flex items-center gap-4">
                    <button
                        type="submit"
                        class="rounded-lg bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800"
                    >
                        حفظ التعديلات
                    </button>

                    <a
                        href="{{ route('admin.categories.index') }}"
                        class="text-sm text-gray-600 hover:underline"
                    >
                        إلغاء
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
