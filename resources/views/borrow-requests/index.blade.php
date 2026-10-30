<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            استعاراتي
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6">

            @if (session('success'))
                <div role="status" class="rounded-xl bg-emerald-50 p-4 text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-xl bg-red-50 p-4 text-red-700">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <a
                href="{{ route('items.index') }}"
                class="inline-block text-sm font-medium text-emerald-700 hover:underline"
            >
                استكشاف الأدوات
            </a>

            @forelse ($borrowRequests as $borrowRequest)
                @if ($borrowRequest->owner_note)
                    <div class="mt-4 rounded-lg bg-gray-50 p-3">
                        <p class="text-sm font-semibold text-gray-800">
                            ملاحظة بشأن الطلب
                        </p>

                        <p class="mt-1 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $borrowRequest->owner_note }}</p>
                    </div>
                @endif
                <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-bold text-gray-900">
                        {{ $borrowRequest->item->name }}
                    </h2>

                    <p class="mt-3 text-sm text-gray-600">
                        من {{ $borrowRequest->start_date->format('Y-m-d') }}
                        إلى {{ $borrowRequest->end_date->format('Y-m-d') }}
                    </p>

                    <span class="mt-4 inline-block rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-800">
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
                        <div class="mt-6 rounded-xl bg-amber-50 p-4">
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
                                class="mt-6 space-y-4 border-t border-gray-100 pt-5"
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
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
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
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                    ></textarea>

                                    <p class="mt-2 text-xs text-gray-500">
                                        يظهر التقييم والتعليق مع اسمك بصفحة الأداة.
                                    </p>
                                </div>

                                <button
                                    type="submit"
                                    class="rounded-lg bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800"
                                >
                                    نشر التقييم
                                </button>
                            </form>
                        @endcan
                    @endif

                </article>
            @empty
                <div class="rounded-2xl bg-white p-10 text-center text-gray-500">
                    ما عندك طلبات استعارة بعد.
                </div>
            @endforelse

            {{ $borrowRequests->links() }}
        </div>
    </div>
</x-app-layout>
