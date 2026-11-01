<x-app-layout>
    @php($hasFilters = request()->filled('search') || request()->filled('category'))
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

            <section class="ohda-hero">
                <div class="ohda-hero-copy">
                    <p class="ohda-eyebrow">عُهدة · مجتمع يتشارك</p>
                    <h1>أدوات تحتاجها،<br><span>ومجتمع يشاركك.</span></h1>
                    <p class="ohda-hero-description">مو كل أداة تحتاج تشتريها. اكتشف أدوات المجتمع، اختَر فترة استعارتك، وخلّ الباقي على عُهدة.</p>
                    <div class="ohda-hero-actions">
                        <a href="#equipment-search" class="ohda-button ohda-button-light">استكشف الأدوات <span aria-hidden="true">←</span></a>
                        <a href="{{ route('items.create') }}" class="ohda-hero-link">+ شارك أداة عندك</a>
                    </div>
                </div>
                <div class="ohda-hero-note">
                    <span class="ohda-note-number" aria-hidden="true">↗</span>
                    <h2>استخدام أكثر.<br>شراء أقل.</h2>
                    <p>من أعمال البيت إلى الرحلات والهوايات، ابدأ بالأداة اللي تحتاجها.</p>
                    <div class="ohda-note-footer"><span>استعِر</span><span>استخدم</span><span>أرجِع</span></div>
                </div>
            </section>

            <form
                id="equipment-search"
                method="GET"
                action="{{ route('items.index') }}"
                class="ohda-search"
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
                <div><p class="ohda-section-kicker">اكتشف ما يشاركه المجتمع</p><h2 class="text-xl font-bold text-gray-900">{{ $hasFilters ? 'نتائج البحث' : 'الأدوات المنشورة' }}</h2></div>

                <span class="ohda-count">
                    {{ $items->total() }} أداة
                </span>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($items as $item)
                    <article class="ohda-card">
                        <a class="ohda-card-media" href="{{ route('items.show', $item) }}" aria-label="{{ 'عرض تفاصيل ' . $item->name }}">

                        @if ($item->images->isNotEmpty())
                            <img
                                src="{{ asset('storage/' . $item->images->first()->path) }}"
                                alt="{{ $item->name }}"
                                loading="lazy"
                                class="ohda-card-image"
                            >
                        @else
                            <div class="ohda-image-placeholder">
                                لا توجد صورة للأداة
                            </div>
                        @endif

                        </a>
                        <div class="ohda-card-body">
                        <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-800">
                            {{ $item->category->name }}
                        </span>

                        <h3 class="mt-4 break-words text-xl font-bold text-gray-900">
                            <a href="{{ route('items.show', $item) }}">{{ $item->name }}</a>
                        </h3>

                        <p class="ohda-card-description">
                            {{ \Illuminate\Support\Str::limit($item->description, 140) }}
                        </p>

                        <dl class="ohda-card-facts">
                            <div class="flex justify-between gap-4">
                                <dt class="text-gray-500">المالك</dt>
                                <dd class="min-w-0 break-words text-left font-medium text-gray-800">
                                    {{ $item->owner->name }}
                                </dd>
                            </div>

                            <div class="flex justify-between gap-4">
                                <dt class="text-gray-500">منطقة التسليم</dt>
                                <dd class="min-w-0 break-words text-left font-medium text-gray-800">
                                    {{ $item->pickup_area }}
                                </dd>
                            </div>

                            <div class="flex justify-between gap-4">
                                <dt class="text-gray-500">أقصى مدة استعارة</dt>
                                <dd class="min-w-0 break-words text-left font-medium text-gray-800">
                                    {{ $item->max_borrow_days }} يوم
                                </dd>
                            </div>
                        </dl>

                        <a
                            href="{{ route('items.show', $item) }}"
                            class="ohda-card-link"
                        >
                            عرض التفاصيل <span aria-hidden="true">←</span>
                        </a>
                        </div>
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
                {{ $items->withQueryString()->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
