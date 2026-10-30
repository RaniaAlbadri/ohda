<x-app-layout>
    <x-slot name="header">
        <div dir="rtl">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                استكشاف الأدوات
            </h2>
        </div>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div
                    role="status"
                    class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800"
                >
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex flex-wrap justify-end gap-3">
                <a
                    href="{{ route('borrow-requests.incoming') }}"
                    class="rounded-lg border border-emerald-700 px-5 py-3 text-sm font-semibold text-emerald-700 hover:bg-emerald-50"
                >
                    الطلبات الواردة
                </a>
                <a
                    href="{{ route('borrow-requests.index') }}"
                    class="rounded-lg border border-emerald-700 px-5 py-3 text-sm font-semibold text-emerald-700 hover:bg-emerald-50"
                >
                    استعاراتي
                </a>
                <a
                    href="{{ route('items.mine') }}"
                    class="rounded-lg border border-emerald-700 px-5 py-3 text-sm font-semibold text-emerald-700 hover:bg-emerald-50"
                >
                    أدواتي
                </a>
                <a
                    href="{{ route('items.create') }}"
                    class="rounded-lg bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800"
                >
                    + إضافة أداة
                </a>
            </div>

            <section class="rounded-2xl bg-emerald-800 p-8 text-white">
                <p class="mb-2 text-sm text-emerald-100">
                    عُهدة — أدوات نتشاركها
                </p>

                <h1 class="text-3xl font-bold">
                    شنو تحتاج تستعير اليوم؟
                </h1>

                <p class="mt-3 leading-7 text-emerald-50">
                    اكتشف أدوات أعضاء المجتمع، واختَر اللي تحتاجه.
                </p>
            </section>

            <form
                method="GET"
                action="{{ route('items.index') }}"
                class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm"
            >
                <div class="grid grid-cols-1 items-end gap-4 md:grid-cols-4">

                    <div class="md:col-span-2">
                        <x-input-label for="search" value="ابحث عن أداة" />

                        <x-text-input
                            id="search"
                            name="search"
                            type="search"
                            class="mt-1 block w-full"
                            :value="request('search')"
                            maxlength="100"
                            placeholder="مثلاً: كاميرا، دريل، خيمة..."
                        />

                        <x-input-error :messages="$errors->get('search')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category" value="التصنيف" />

                        <select
                            id="category"
                            name="category"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500"
                        >
                            <option value="">كل التصنيفات</option>

                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(request('category') == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>

                    <button
                        type="submit"
                        class="rounded-lg bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800"
                    >
                        بحث
                    </button>
                </div>

                @if (request()->filled('search') || request()->filled('category'))
                    <div class="mt-4">
                        <a
                            href="{{ route('items.index') }}"
                            class="text-sm font-medium text-emerald-700 hover:underline"
                        >
                            مسح الفلاتر وعرض كل الأدوات
                        </a>
                    </div>
                @endif
            </form>

            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-gray-900">
                    الأدوات المنشورة
                </h2>

                <span class="text-sm text-gray-500">
                    {{ $items->total() }} أداة
                </span>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($items as $item)
                    <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                        @if ($item->images->isNotEmpty())
                            <img
                                src="{{ asset('storage/' . $item->images->first()->path) }}"
                                alt="{{ $item->name }}"
                                loading="lazy"
                                class="mb-5 h-48 w-full rounded-xl bg-gray-100 object-cover"
                            >
                        @else
                            <div class="mb-5 flex h-48 items-center justify-center rounded-xl bg-gray-100 text-sm text-gray-500">
                                لا توجد صورة للأداة
                            </div>
                        @endif

                        <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-800">
                            {{ $item->category->name }}
                        </span>

                        <h3 class="mt-4 text-xl font-bold text-gray-900">
                            {{ $item->name }}
                        </h3>

                        <p class="mt-3 whitespace-pre-line break-words text-sm leading-7 text-gray-600">
                            {{ \Illuminate\Support\Str::limit($item->description, 140) }}
                        </p>

                        <dl class="mt-6 space-y-3 border-t border-gray-100 pt-4 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="text-gray-500">المالك</dt>
                                <dd class="font-medium text-gray-800">
                                    {{ $item->owner->name }}
                                </dd>
                            </div>

                            <div class="flex justify-between gap-4">
                                <dt class="text-gray-500">منطقة التسليم</dt>
                                <dd class="font-medium text-gray-800">
                                    {{ $item->pickup_area }}
                                </dd>
                            </div>

                            <div class="flex justify-between gap-4">
                                <dt class="text-gray-500">أقصى مدة استعارة</dt>
                                <dd class="font-medium text-gray-800">
                                    {{ $item->max_borrow_days }} يوم
                                </dd>
                            </div>
                        </dl>

                        <a
                            href="{{ route('items.show', $item) }}"
                            class="mt-6 block rounded-lg bg-emerald-700 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-emerald-800"
                        >
                            عرض التفاصيل
                        </a>
                    </article>
                    @empty
                        <div class="col-span-full rounded-2xl border-2 border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                            @if (request()->filled('search') || request()->filled('category'))
                                <h3 class="text-xl font-bold text-gray-800">
                                    ما نجد أدوات مطابقة
                                </h3>

                                <p class="mt-3 text-gray-500">
                                    جرّب كلمة ثانية أو غيّر التصنيف.
                                </p>

                                <a
                                    href="{{ route('items.index') }}"
                                    class="mt-5 inline-block font-medium text-emerald-700 hover:underline"
                                >
                                    عرض كل الأدوات
                                </a>
                            @else
                                <h3 class="text-xl font-bold text-gray-800">
                                    لا يوجد أدوات منشورة بعد
                                </h3>

                                <p class="mt-3 text-gray-500">
                                    هنا ستظهر الأدوات بعد إضافتها من أعضاء المجتمع.
                                </p>
                            @endif
                        </div>
                @endforelse
            </div>

            <div>
                {{ $items->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
