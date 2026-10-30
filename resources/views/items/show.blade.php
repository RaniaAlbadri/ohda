<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            تفاصيل الأداة
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            <a
                href="{{ route('items.index') }}"
                class="inline-block text-sm font-medium text-emerald-700 hover:underline"
            >
                العودة إلى الأدوات
            </a>

            <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">

                {{-- صور الأداة --}}
                <section
                    aria-label="صور الأداة"
                    class="space-y-4"
                >
                    @forelse ($item->images as $image)
                        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
                            <img
                                src="{{ asset('storage/' . $image->path) }}"
                                alt="{{ $item->name }} — صورة {{ $loop->iteration }}"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                class="h-80 w-full object-contain sm:h-96"
                            >
                        </div>
                    @empty
                        <div class="flex h-80 items-center justify-center rounded-2xl border border-gray-200 bg-gray-100 text-gray-500">
                            لا توجد صورة للأداة
                        </div>
                    @endforelse
                </section>

                {{-- معلومات الأداة --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-800">
                        {{ $item->category->name }}
                    </span>

                    <h1 class="mt-4 break-words text-3xl font-bold text-gray-900">
                        {{ $item->name }}
                    </h1>

                    <dl class="mt-6 space-y-4 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500">صاحب الأداة</dt>
                            <dd class="font-medium text-gray-900">
                                {{ $item->owner->name }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500">حالة الأداة</dt>
                            <dd class="font-medium text-gray-900">
                                {{ [
                                    'new' => 'جديدة',
                                    'good' => 'جيدة',
                                    'used' => 'مستعملة',
                                ][$item->condition] ?? 'غير محددة' }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500">منطقة التسليم</dt>
                            <dd class="break-words font-medium text-gray-900">
                                {{ $item->pickup_area }}
                            </dd>
                        </div>

                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500">أقصى مدة استعارة</dt>
                            <dd class="font-medium text-gray-900">
                                {{ $item->max_borrow_days }} يوم
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-8 border-t border-gray-100 pt-6">
                        <h2 class="text-lg font-bold text-gray-900">
                            وصف الأداة
                        </h2>

                        <p class="mt-3 whitespace-pre-line break-words leading-8 text-gray-600">{{ $item->description }}</p>
                    </div>

                    <div class="mt-6 border-t border-gray-100 pt-6">
                        <h2 class="text-lg font-bold text-gray-900">
                            شروط الاستخدام
                        </h2>

                        <p class="mt-3 whitespace-pre-line break-words leading-8 text-gray-600">{{ $item->usage_rules ?: 'لم يحدد المالك شروطاً إضافية.' }}</p>
                    </div>

                    @if (auth()->id() === $item->owner_id)
                        <div class="mt-8 rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">
                            هذه الأداة مضافة من حسابك، ولا يمكنك استعارتها.
                        </div>
                    @else
                        <form
                            method="POST"
                            action="{{ route('borrow-requests.store', $item) }}"
                            class="mt-8 space-y-5 border-t border-gray-100 pt-6"
                        >
                            @csrf

                            <h2 class="text-xl font-bold text-gray-900">
                                طلب استعارة
                            </h2>

                            <p class="text-sm leading-7 text-gray-500">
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
                                        class="mt-1 block w-full"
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
                                        class="mt-1 block w-full"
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
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                >{{ old('purpose') }}</textarea>

                                <x-input-error :messages="$errors->get('purpose')" class="mt-2" />
                            </div>

                            <button
                                type="submit"
                                class="rounded-lg bg-emerald-700 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-800"
                            >
                                إرسال طلب الاستعارة
                            </button>
                        </form>
                    @endif

                </section>
            </div>
        </div>

        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-gray-900">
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

            <div class="mt-5 space-y-4">
                @forelse ($reviews as $review)
                    <article class="rounded-xl bg-gray-50 p-4">
                        <h3 class="font-semibold text-gray-900">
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
                    <p class="text-sm text-gray-500">
                        ماكو تقييمات لهذه الأداة بعد.
                    </p>
                @endforelse
            </div>

            <div class="mt-5">
                {{ $reviews->links() }}
            </div>
        </section>
        
    </div>
</x-app-layout>
