<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800" dir="rtl">
            إدارة التصنيفات
        </h2>
    </x-slot>

    <div class="py-8 sm:py-10" dir="rtl">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex text-sm font-semibold text-emerald-800 hover:underline">
                العودة إلى لوحة الإدارة
            </a>

            <section class="rounded-2xl border border-emerald-900 bg-emerald-800 p-6 text-white sm:p-8">
                <p class="text-sm text-emerald-100">إدارة مجتمع عُهدة</p>

                <h1 class="mt-3 text-2xl font-bold sm:text-3xl">
                    إدارة التصنيفات
                </h1>

                <p class="mt-3 text-sm leading-7 text-emerald-50">
                    أضف التصنيفات وابحث عنها وعدّل بياناتها من مكان واحد.
                </p>
            </section>

            @if (session('success'))
                <div role="status"
                     class="rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            @error('delete')
                <div role="alert"
                     class="rounded-xl border border-red-300 bg-red-50 p-4 text-red-800">
                    {{ $message }}
                </div>
            @enderror

            <section class="rounded-2xl border border-gray-400 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-lg font-bold text-gray-900">إضافة تصنيف</h2>

                <form method="POST"
                      action="{{ route('admin.categories.store') }}"
                      class="mt-5 space-y-5">
                    @csrf

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <x-input-label for="name" value="اسم التصنيف" />

                            <x-text-input
                                id="name"
                                name="name"
                                type="text"
                                class="mt-2 block w-full border-gray-400 focus:border-emerald-700 focus:ring-emerald-700"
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
                                rows="2"
                                maxlength="1000"
                                class="mt-2 block w-full rounded-lg border-gray-400 shadow-sm focus:border-emerald-700 focus:ring-emerald-700"
                            >{{ old('description') }}</textarea>

                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                    </div>

                    <button type="submit"
                            class="rounded-lg bg-emerald-800 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-900">
                        + إضافة التصنيف
                    </button>
                </form>
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-400 bg-white shadow-sm">
                <div class="space-y-5 border-b border-gray-300 p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-lg font-bold text-gray-900">
                            التصنيفات الحالية
                        </h2>

                        <form
                            method="POST"
                            action="{{ route('admin.categories.destroy-unused') }}"
                            x-data="{ confirmed: false }"
                            @submit="if (!confirmed) { $event.preventDefault(); $refs.bulkDialog.showModal(); }"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="rounded-lg border border-red-300 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-100"
                            >
                                حذف التصنيفات غير المرتبطة بأدوات
                            </button>

                            <dialog
                                x-ref="bulkDialog"
                                aria-labelledby="delete-unused-categories-title"
                                aria-describedby="delete-unused-categories-description"
                                @close="confirmed = false"
                                @click="if ($event.target === $el) $el.close()"
                                class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-400 bg-white p-6 text-right shadow-xl backdrop:bg-black/50"
                            >
                                <h3
                                    id="delete-unused-categories-title"
                                    class="text-xl font-bold text-gray-900"
                                >
                                    تأكيد الحذف الجماعي
                                </h3>

                                <div
                                    id="delete-unused-categories-description"
                                    class="mt-4 space-y-3 text-sm leading-7 text-gray-600"
                                >
                                    <p>
                                        سيتم حذف جميع التصنيفات غير المرتبطة بأدوات،
                                        بما فيها التصنيفات الفعالة والمتوقفة.
                                    </p>

                                    <p class="font-semibold text-gray-900">
                                        يشمل الحذف كل الصفحات، وليس نتائج البحث الحالية فقط.
                                    </p>

                                    <p>
                                        ستبقى التصنيفات المرتبطة بأدوات محفوظة.
                                        لا يمكن التراجع عن الحذف.
                                    </p>
                                </div>

                                <div class="mt-6 flex flex-wrap justify-end gap-3">
                                    <button
                                        type="button"
                                        autofocus
                                        @click="$refs.bulkDialog.close()"
                                        class="rounded-lg border border-gray-400 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100"
                                    >
                                        إلغاء
                                    </button>

                                    <button
                                        type="button"
                                        @click="confirmed = true; $el.closest('form').requestSubmit()"
                                        class="rounded-lg bg-red-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-800"
                                    >
                                        تأكيد الحذف
                                    </button>
                                </div>
                            </dialog>
                        </form>

                        <span class="rounded-full border border-gray-300 bg-gray-100 px-3 py-1 text-sm text-gray-700">
                            النتائج: {{ $categories->total() }}
                        </span>
                    </div>

                    <form method="GET"
                          action="{{ route('admin.categories.index') }}"
                          class="space-y-2">
                        <label for="category-search"
                               class="block text-sm font-medium text-gray-700">
                            البحث باسم التصنيف
                        </label>

                        <div class="flex flex-col gap-3 sm:flex-row">
                            <input
                                id="category-search"
                                name="search"
                                type="search"
                                value="{{ $search }}"
                                maxlength="100"
                                placeholder="اكتب اسم التصنيف..."
                                class="min-w-0 flex-1 rounded-lg border-gray-400 focus:border-emerald-700 focus:ring-emerald-700"
                            >

                            <button type="submit"
                                    class="rounded-lg bg-emerald-800 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-900">
                                بحث
                            </button>

                            @if ($search !== '')
                                <a href="{{ route('admin.categories.index') }}"
                                   class="rounded-lg border border-gray-400 px-5 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-100">
                                    مسح البحث
                                </a>
                            @endif
                        </div>

                        <x-input-error :messages="$errors->get('search')" class="mt-2" />
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-right text-sm">
                        <caption class="sr-only">
                            التصنيفات وعدد الأدوات المرتبطة بها وإجراءات إدارتها
                        </caption>

                        <thead class="border-b border-gray-300 bg-gray-100 text-gray-700">
                            <tr>
                                <th scope="col" class="px-5 py-4">اسم التصنيف</th>
                                <th scope="col" class="px-5 py-4">الوصف</th>
                                <th scope="col" class="px-5 py-4">الأدوات</th>
                                <th scope="col" class="px-5 py-4">الحالة</th>
                                <th scope="col" class="px-5 py-4">الإجراءات</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-300">
                            @forelse ($categories as $category)
                                <tr class="align-top hover:bg-gray-50">
                                    <th scope="row"
                                        class="max-w-xs break-words px-5 py-5 font-semibold text-gray-900">
                                        {{ $category->name }}
                                    </th>

                                    <td class="max-w-sm whitespace-pre-line break-words px-5 py-5 leading-7 text-gray-600">{{ $category->description ?: '—' }}</td>

                                    <td class="px-5 py-5 text-gray-700">
                                        {{ $category->items_count }}
                                    </td>

                                    <td class="px-5 py-5">
                                        <span class="inline-flex whitespace-nowrap rounded-full border px-3 py-1 text-xs font-semibold {{ $category->is_active ? 'border-emerald-300 bg-emerald-50 text-emerald-900' : 'border-gray-400 bg-gray-100 text-gray-700' }}">
                                            {{ $category->is_active ? 'فعال' : 'متوقف' }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-5">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.categories.edit', $category) }}"
                                               aria-label="تعديل التصنيف {{ $category->name }}"
                                               class="rounded-lg border border-emerald-700 px-4 py-2 font-semibold text-emerald-800 hover:bg-emerald-50">
                                                تعديل
                                            </a>

                                            @if ($category->items_count > 0)
                                                <button type="button"
                                                        disabled
                                                        title="لا يمكن حذف تصنيف مرتبط بأدوات"
                                                        class="cursor-not-allowed rounded-lg border border-gray-300 bg-gray-100 px-4 py-2 text-gray-500">
                                                    حذف
                                                </button>
                                            @else
                                                <form method="POST"
                                                      action="{{ route('admin.categories.destroy', $category) }}"
                                                      x-data="{ confirmed: false }"
                                                      @submit="if (!confirmed) { $event.preventDefault(); $refs.dialog.showModal(); }">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            aria-label="حذف التصنيف {{ $category->name }}"
                                                            class="rounded-lg border border-red-300 px-4 py-2 font-semibold text-red-700 hover:bg-red-50">
                                                        حذف
                                                    </button>

                                                    <dialog
                                                        x-ref="dialog"
                                                        aria-labelledby="delete-category-title-{{ $category->id }}"
                                                        @close="confirmed = false"
                                                        @click="if ($event.target === $el) $el.close()"
                                                        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-400 bg-white p-6 text-right shadow-xl backdrop:bg-black/50"
                                                    >
                                                        <h3 id="delete-category-title-{{ $category->id }}"
                                                            class="text-xl font-bold text-gray-900">
                                                            تأكيد حذف التصنيف
                                                        </h3>

                                                        <p class="mt-4 break-words text-sm leading-7 text-gray-600">
                                                            هل تريد حذف التصنيف
                                                            <strong class="text-gray-900">{{ $category->name }}</strong>؟
                                                            لا يمكن التراجع عن الحذف.
                                                        </p>

                                                        <div class="mt-6 flex flex-wrap justify-end gap-3">
                                                            <button type="button"
                                                                    autofocus
                                                                    @click="$refs.dialog.close()"
                                                                    class="rounded-lg border border-gray-400 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-100">
                                                                إلغاء
                                                            </button>

                                                            <button type="button"
                                                                    @click="confirmed = true; $el.closest('form').requestSubmit()"
                                                                    class="rounded-lg bg-red-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-800">
                                                                نعم، احذف التصنيف
                                                            </button>
                                                        </div>
                                                    </dialog>
                                                </form>
                                            @endif
                                        </div>

                                        @if ($category->items_count > 0)
                                            <p class="mt-2 text-xs leading-6 text-gray-600">
                                                مرتبط بأدوات؛ يمكن إيقافه من التعديل.
                                            </p>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center text-gray-600">
                                        {{ $search !== '' ? 'لا توجد تصنيفات مطابقة للبحث.' : 'لا توجد تصنيفات بعد. أضف أول تصنيف من النموذج أعلاه.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($categories->hasPages())
                    <div class="border-t border-gray-300 p-5">
                        {{ $categories->links() }}
                    </div>
                @endif
            </section>

        </div>
    </div>
</x-app-layout>
