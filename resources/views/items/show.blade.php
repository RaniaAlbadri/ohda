<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            تفاصيل الأداة
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12" dir="rtl">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            <a
                href="{{ route('items.index') }}"
                class="inline-flex items-center gap-2 rounded-lg px-1 py-2 text-sm font-semibold text-emerald-800 hover:underline"
            >
                <span aria-hidden="true">→</span> العودة إلى الأدوات
            </a>

            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-2 lg:gap-8">

                {{-- صور الأداة --}}
                <section
                    aria-label="صور الأداة"
                    class="min-w-0 space-y-4 lg:sticky lg:top-6"
                >
                    @forelse ($item->images as $image)
                        <div class="overflow-hidden rounded-2xl border border-[#aeb8b2] bg-white p-4 shadow-sm sm:p-6">
                            <img
                                src="{{ asset('storage/' . $image->path) }}"
                                alt="{{ $item->name }} — صورة {{ $loop->iteration }}"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                class="h-72 w-full rounded-xl object-contain sm:h-96"
                            >
                        </div>
                    @empty
                        <div class="flex h-80 items-center justify-center rounded-2xl border border-[#aeb8b2] bg-white text-sm text-gray-600">
                            لا توجد صورة للأداة
                        </div>
                    @endforelse
                    <div class="rounded-2xl border border-[#aeb8b2] bg-emerald-50 p-5 text-sm leading-7 text-emerald-900">
                        <p class="font-bold">أداة مشتركة، مسؤولية مشتركة</p>
                        <p class="mt-1">اقرأ شروط الاستخدام، واعتنِ بالأداة خلال استعارتها، وأرجعها بالموعد المتفق عليه.</p>
                    </div>
                </section>

                {{-- معلومات الأداة --}}
                <section aria-label="معلومات الأداة وطلب الاستعارة" class="min-w-0 rounded-2xl border border-[#aeb8b2] bg-white p-6 shadow-sm sm:p-8">

                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-800">
                        {{ $item->category->name }}
                    </span>

                    <h1 class="mt-4 break-words text-3xl font-bold text-gray-900">
                        {{ $item->name }}
                    </h1>

                    @if ($item->reviews_count > 0)
                        <a href="#item-reviews" class="mt-4 inline-flex flex-wrap items-center gap-2 text-sm font-medium text-emerald-800 hover:underline">
                            <span aria-hidden="true" class="text-amber-700">★</span>
                            {{ number_format($item->reviews_avg_rating, 1) }} من 5
                            <span class="text-gray-600">({{ $item->reviews_count }} تقييم)</span>
                        </a>
                    @endif

                    <dl class="mt-6 space-y-4 rounded-xl border border-[#aeb8b2] bg-gray-50 p-5 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="shrink-0 text-gray-600">صاحب الأداة</dt>
                            <dd class="min-w-0 break-words text-left font-semibold text-gray-900">
                                {{ $item->owner->name }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="shrink-0 text-gray-600">حالة الأداة</dt>
                            <dd class="min-w-0 break-words text-left font-semibold text-gray-900">
                                {{ [
                                    'new' => 'جديدة',
                                    'good' => 'جيدة',
                                    'used' => 'مستعملة',
                                ][$item->condition] ?? 'غير محددة' }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="shrink-0 text-gray-600">منطقة التسليم</dt>
                            <dd class="min-w-0 break-words text-left font-semibold text-gray-900">
                                {{ $item->pickup_area }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="shrink-0 text-gray-600">أقصى مدة استعارة</dt>
                            <dd class="min-w-0 break-words text-left font-semibold text-gray-900">
                                {{ $item->max_borrow_days }} يوم
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-8 border-t border-gray-300 pt-6">
                        <h2 class="text-lg font-bold text-gray-900">
                            وصف الأداة
                        </h2>

                        <p class="mt-3 whitespace-pre-line break-words leading-8 text-gray-600">{{ $item->description }}</p>
                    </div>

                    <div class="mt-6 border-t border-gray-300 pt-6">
                        <h2 class="text-lg font-bold text-gray-900">
                            شروط الاستخدام
                        </h2>

                        <p class="mt-3 whitespace-pre-line break-words leading-8 text-gray-600">{{ $item->usage_rules ?: 'لم يحدد المالك شروطاً إضافية.' }}</p>
                    </div>

                    @if (auth()->id() === $item->owner_id)
                        <div class="mt-8 rounded-xl border border-emerald-300 bg-emerald-50 p-5 text-sm leading-7 text-emerald-900">
                            هذه الأداة مضافة من حسابك، ولا يمكنك استعارتها.
                        </div>
                    @else
                        <form
                            method="POST"
                            action="{{ route('borrow-requests.store', $item) }}"
                            class="mt-8 space-y-5 rounded-2xl border border-[#aeb8b2] bg-gray-50 p-5 sm:p-6"
                        >
                            @csrf

                            <h2 class="text-xl font-bold text-gray-900">
                                طلب استعارة
                            </h2>

                            <p class="text-sm leading-7 text-gray-600">
                                إرسال الطلب لا يؤكد الحجز؛ نحتاج موافقة صاحب الأداة.
                                يوم البداية ويوم الإرجاع محسوبان ضمن المدة.
                            </p>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <x-input-label for="start_date" value="تاريخ البداية" />

                                    <x-text-input
                                        id="start_date"
                                        name="start_date"
                                        type="date"
                                        class="mt-2 block min-h-12 w-full rounded-lg border-gray-400 focus:border-emerald-600 focus:ring-emerald-600"
                                        :value="old('start_date')"
                                        :min="now()->toDateString()"
                                        required
                                    />

                                    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="end_date" value="تاريخ الإرجاع" />

                                    <x-text-input
                                        id="end_date"
                                        name="end_date"
                                        type="date"
                                        class="mt-2 block min-h-12 w-full rounded-lg border-gray-400 focus:border-emerald-600 focus:ring-emerald-600"
                                        :value="old('end_date')"
                                        :min="now()->toDateString()"
                                        required
                                    />

                                    <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="purpose" value="سبب الاستعارة" />

                                <textarea
                                    id="purpose"
                                    name="purpose"
                                    rows="3"
                                    maxlength="1000"
                                    required
                                    placeholder="احچِ لصاحب الأداة شنو تحتاجها إله..."
                                    class="mt-2 block w-full rounded-lg border-gray-400 shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
                                >{{ old('purpose') }}</textarea>

                                <x-input-error :messages="$errors->get('purpose')" class="mt-2" />
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-xl bg-emerald-800 px-6 py-4 text-sm font-bold text-white transition hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2"
                            >
                                إرسال طلب الاستعارة
                            </button>
                        </form>
                    @endif

                </section>
            </div>

        <section id="item-reviews" aria-labelledby="reviews-heading" class="scroll-mt-6 rounded-2xl border border-[#aeb8b2] bg-white p-6 shadow-sm sm:p-8">
            <h2 id="reviews-heading" class="text-xl font-bold text-gray-900">
                تقييمات المستعيرين
            </h2>

            @if ($item->reviews_count > 0)
                <p class="mt-3 text-sm text-gray-600">
                    المتوسط:
                    <span class="font-bold text-amber-700">
                        {{ number_format($item->reviews_avg_rating, 1) }} من 5
                    </span>
                    — {{ $item->reviews_count }} تقييم
                </p>
            @endif

            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                @forelse ($reviews as $review)
                    <article class="min-w-0 rounded-xl border border-[#aeb8b2] bg-gray-50 p-5">
                        <h3 class="break-words font-semibold text-gray-900">
                            {{ $review->borrowRequest->borrower->name }}
                        </h3>

                        <p class="mt-2 text-sm text-amber-700">
                            {{ $review->rating }} من 5
                            <span aria-hidden="true">
                                {{ str_repeat('★', $review->rating) }}
                            </span>
                        </p>

                        @if ($review->comment)
                            <p class="mt-3 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $review->comment }}</p>
                        @endif

                        <p class="mt-3 text-xs text-gray-500">
                            {{ $review->created_at->format('Y-m-d') }}
                        </p>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-gray-400 bg-gray-50 px-6 py-10 text-center">
                        <p class="font-semibold text-gray-800">ماكو تقييمات لهذه الأداة بعد.</p>
                        <p class="mt-2 text-sm leading-7 text-gray-600">بعد إكمال الاستعارة، يگدر المستعير يشارك تجربته هنا.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-5">
                {{ $reviews->links() }}
            </div>
        </section>
        </div>
    </div>
</x-app-layout>
