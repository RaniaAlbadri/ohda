<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            إدارة التصنيفات
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6">

            <a
                href="{{ route('admin.dashboard') }}"
                class="text-sm font-semibold text-emerald-700 hover:underline"
            >
                العودة إلى لوحة الإدارة
            </a>

            @if (session('success'))
                <div role="status" class="rounded-xl bg-emerald-50 p-4 text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('admin.categories.store') }}"
                class="space-y-5 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm"
            >
                @csrf

                <h1 class="text-xl font-bold text-gray-900">
                    إضافة تصنيف
                </h1>

                <div>
                    <x-input-label for="name" value="اسم التصنيف" />

                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        class="mt-1 block w-full"
                        :value="old('name')"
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
                    >{{ old('description') }}</textarea>

                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <button
                    type="submit"
                    class="rounded-lg bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800"
                >
                    إضافة التصنيف
                </button>
            </form>

            <section class="space-y-4">
                <h2 class="text-xl font-bold text-gray-900">
                    التصنيفات الحالية
                </h2>

                @forelse ($categories as $category)
                    <article class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">
                                    {{ $category->name }}
                                </h3>

                                <p class="mt-2 text-sm text-gray-500">
                                    {{ $category->items_count }} أداة مرتبطة
                                    — {{ $category->is_active ? 'فعال' : 'متوقف' }}
                                </p>
                            </div>

                            <a
                                href="{{ route('admin.categories.edit', $category) }}"
                                class="rounded-lg border border-emerald-700 px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50"
                            >
                                تعديل
                            </a>
                        </div>

                        @if ($category->description)
                            <p class="mt-4 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $category->description }}</p>
                        @endif
                    </article>
                @empty
                    <p class="rounded-xl bg-white p-8 text-center text-gray-500">
                        لا يوجد تصنيفات بعد.
                    </p>
                @endforelse

                {{ $categories->links() }}
            </section>

        </div>
    </div>
</x-app-layout>
