<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            استعاراتي
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12" dir="rtl">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6">

            @if (session('success'))
                <div role="status" class="rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-sm leading-7 text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm leading-7 text-red-800">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="rounded-2xl border border-[#aeb8b2] bg-white p-6 sm:p-8">
                <p class="text-xs font-semibold text-emerald-800">عُهدة · متابعة الطلبات</p>
                <h1 class="mt-3 text-2xl font-bold text-gray-900">تابع استعاراتك، خطوة بخطوة</h1>
                <p class="mt-3 text-sm leading-7 text-gray-600">من إرسال الطلب إلى إرجاع الأداة، تابع الحالة والملاحظات وسجل الأحداث هنا.</p>
                <nav aria-label="صفحات الطلبات" class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('borrow-requests.index') }}" aria-current="page" class="rounded-xl border px-4 py-3 text-sm font-semibold border-emerald-800 bg-emerald-800 text-white">استعاراتي</a>
                    <a href="{{ route('borrow-requests.incoming') }}"  class="rounded-xl border px-4 py-3 text-sm font-semibold border-gray-400 text-gray-700 hover:bg-gray-100">الطلبات الواردة</a>
                    <a href="{{ route('items.index') }}"  class="rounded-xl border px-4 py-3 text-sm font-semibold border-gray-400 text-gray-700 hover:bg-gray-100">استكشاف الأدوات</a>
                </nav>
            </section>

            @forelse ($borrowRequests as $borrowRequest)
                <article class="min-w-0 rounded-2xl border border-[#aeb8b2] bg-white p-6 shadow-sm sm:p-8">
                    <p class="mb-2 text-xs font-semibold text-gray-600">طلب رقم {{ $borrowRequest->id }}</p>
                    <h2 class="break-words text-xl font-bold text-gray-900">
                        {{ $borrowRequest->item->name }}
                    </h2>

                    <p class="mt-3 text-sm text-gray-600">
                        من <bdi class="font-semibold text-gray-800">{{ $borrowRequest->start_date->format('Y-m-d') }}</bdi>
                        إلى <bdi class="font-semibold text-gray-800">{{ $borrowRequest->end_date->format('Y-m-d') }}</bdi>
                    </p>

                    @php
                        $requestStatusClass = [
                            'pending' => 'border-amber-300 bg-amber-50 text-amber-900',
                            'approved' => 'border-blue-300 bg-blue-50 text-blue-900',
                            'active' => 'border-emerald-300 bg-emerald-50 text-emerald-900',
                            'completed' => 'border-teal-300 bg-teal-50 text-teal-900',
                            'rejected' => 'border-red-300 bg-red-50 text-red-800',
                            'cancelled' => 'border-gray-400 bg-gray-100 text-gray-700',
                            'expired' => 'border-gray-400 bg-gray-100 text-gray-700',
                        ][$borrowRequest->status] ?? 'border-gray-400 bg-gray-100 text-gray-700';
                    @endphp
                    <span class="mt-4 inline-block rounded-lg border px-3 py-2 text-sm font-semibold {{ $requestStatusClass }}">
                        {{ [
                            'pending' => 'بانتظار الموافقة',
                            'approved' => 'مقبول — بانتظار التسليم',
                            'active' => 'قيد الاستعارة',
                            'completed' => 'مكتمل',
                            'rejected' => 'مرفوض',
                            'cancelled' => 'ملغي',
                            'expired' => 'انتهت مهلة الطلب',
                        ][$borrowRequest->status] ?? $borrowRequest->status }}
                    </span>

                    <p class="mt-4 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $borrowRequest->purpose }}</p>

                @if ($borrowRequest->owner_note)
                    <div class="mt-5 rounded-xl border border-gray-300 bg-gray-50 p-4">
                        <p class="text-sm font-semibold text-gray-800">
                            ملاحظة بشأن الطلب
                        </p>

                        <p class="mt-1 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $borrowRequest->owner_note }}</p>
                    </div>
                @endif

                    @include('borrow-requests.handover-history', [
                        'borrowRequest' => $borrowRequest,
                    ])

                    @include('borrow-requests.cancel-form', [
                        'borrowRequest' => $borrowRequest,
                    ])

                    @include('borrow-requests.event-history', [
                        'borrowRequest' => $borrowRequest,
                    ])

                    @if ($borrowRequest->review)
                        <div class="mt-6 rounded-xl border border-amber-300 bg-amber-50 p-5">
                            <h3 class="font-semibold text-gray-900">
                                تقييمك: {{ $borrowRequest->review->rating }} من 5
                            </h3>

                            <p aria-hidden="true" class="mt-2 text-xl text-amber-600">
                                {{ str_repeat('★', $borrowRequest->review->rating) }}{{ str_repeat('☆', 5 - $borrowRequest->review->rating) }}
                            </p>

                            @if ($borrowRequest->review->comment)
                                <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-gray-700">{{ $borrowRequest->review->comment }}</p>
                            @endif
                        </div>
                    @else
                        @can('review', $borrowRequest)
                            <form
                                method="POST"
                                action="{{ route('reviews.store', $borrowRequest) }}"
                                class="mt-6 space-y-4 rounded-xl border border-[#aeb8b2] bg-gray-50 p-5 sm:p-6"
                            >
                                @csrf

                                <h3 class="font-bold text-gray-900">
                                    قيّم تجربة استعارة الأداة
                                </h3>

                                <div>
                                    <label
                                        for="rating_{{ $borrowRequest->id }}"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        التقييم
                                    </label>

                                    <select
                                        id="rating_{{ $borrowRequest->id }}"
                                        name="rating"
                                        required
                                        class="mt-1 block w-full rounded-lg border-gray-400 shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
                                    >
                                        <option value="">اختاري التقييم</option>

                                        @foreach ([5, 4, 3, 2, 1] as $rating)
                                            <option value="{{ $rating }}">
                                                {{ $rating }} من 5
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label
                                        for="comment_{{ $borrowRequest->id }}"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        تعليق — اختياري
                                    </label>

                                    <textarea
                                        id="comment_{{ $borrowRequest->id }}"
                                        name="comment"
                                        rows="3"
                                        maxlength="1000"
                                        class="mt-1 block w-full rounded-lg border-gray-400 shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
                                    ></textarea>

                                    <p class="mt-2 text-xs text-gray-500">
                                        يظهر التقييم والتعليق مع اسمك بصفحة الأداة.
                                    </p>
                                </div>

                                <button
                                    type="submit"
                                    class="w-full rounded-xl bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900 sm:w-auto"
                                >
                                    نشر التقييم
                                </button>
                            </form>
                        @endcan
                    @endif

                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-[#aeb8b2] bg-white px-6 py-14 text-center text-gray-600">
                    ما عندك طلبات استعارة بعد.
                </div>
            @endforelse

            {{ $borrowRequests->links() }}
        </div>
    </div>
</x-app-layout>
