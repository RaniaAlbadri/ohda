<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            الطلبات الواردة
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
                العودة إلى الأدوات
            </a>

            @forelse ($borrowRequests as $borrowRequest)
                <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                    <p class="text-xs text-gray-500">
                        طلب رقم {{ $borrowRequest->id }}
                    </p>

                    <h2 class="mt-2 text-xl font-bold text-gray-900">
                        {{ $borrowRequest->item->name }}
                    </h2>

                    <p class="mt-3 text-sm text-gray-600">
                        طالب الاستعارة:
                        <span class="font-semibold">
                            {{ $borrowRequest->borrower->name }}
                        </span>
                    </p>

                    <p class="mt-2 text-sm text-gray-600">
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

                    <div class="mt-5">
                        <h3 class="text-sm font-semibold text-gray-900">
                            سبب الاستعارة
                        </h3>

                        <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $borrowRequest->purpose }}</p>
                    </div>

                    @if ($borrowRequest->owner_note)
                        <p class="mt-4 whitespace-pre-line break-words rounded-lg bg-gray-50 p-3 text-sm text-gray-700">{{ $borrowRequest->owner_note }}</p>
                    @endif

                    @if ($borrowRequest->status === 'pending')
                        <div class="mt-6 space-y-5 border-t border-gray-100 pt-5">

                            <form
                                method="POST"
                                action="{{ route('borrow-requests.approve', $borrowRequest) }}"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="rounded-lg bg-emerald-700 px-5 py-2 text-sm font-semibold text-white hover:bg-emerald-800"
                                >
                                    قبول الطلب
                                </button>

                                <p class="mt-2 text-xs leading-6 text-gray-500">
                                    القبول يحجز الفترة ويرفض الطلبات المعلّقة المتعارضة تلقائياً.
                                </p>
                            </form>

                            <form
                                method="POST"
                                action="{{ route('borrow-requests.reject', $borrowRequest) }}"
                                class="space-y-3"
                            >
                                @csrf
                                @method('PATCH')

                                <label
                                    for="owner_note_{{ $borrowRequest->id }}"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    سبب الرفض
                                </label>

                                <textarea
                                    id="owner_note_{{ $borrowRequest->id }}"
                                    name="owner_note"
                                    rows="2"
                                    maxlength="1000"
                                    required
                                    class="block w-full rounded-md border-gray-300 shadow-sm"
                                ></textarea>

                                <button
                                    type="submit"
                                    class="rounded-lg border border-red-600 px-5 py-2 text-sm font-semibold text-red-700 hover:bg-red-50"
                                >
                                    رفض الطلب
                                </button>
                            </form>

                        </div>
                    @endif

                    @if (in_array($borrowRequest->status, ['approved', 'active'], true))

                    <form
                        method="POST"
                        action="{{ route(
                            $borrowRequest->status === 'approved'
                                ? 'borrow-requests.pickup'
                                : 'borrow-requests.return',
                            $borrowRequest
                        ) }}"
                        class="mt-6 space-y-4 border-t border-gray-100 pt-5"
                    >
                        @csrf

                        <h3 class="font-bold text-gray-900">
                            {{ $borrowRequest->status === 'approved'
                                ? 'تسجيل تسليم الأداة'
                                : 'تسجيل استلام الأداة المرتجعة' }}
                        </h3>

                        <p class="text-sm leading-7 text-gray-500">
                            سجّل العملية بعد حصولها فعلياً وفحص حالة الأداة.
                        </p>

                        <div>
                            <label
                                for="handover_condition_{{ $borrowRequest->id }}"
                                class="block text-sm font-medium text-gray-700"
                            >
                                حالة الأداة وقت العملية
                            </label>

                            <select
                                id="handover_condition_{{ $borrowRequest->id }}"
                                name="condition"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            >
                                <option value="">اختاري الحالة بعد الفحص</option>
                                <option value="new">جديدة</option>
                                <option value="good">جيدة</option>
                                <option value="used">مستعملة</option>
                            </select>
                        </div>

                        <div>
                            <label
                                for="handover_notes_{{ $borrowRequest->id }}"
                                class="block text-sm font-medium text-gray-700"
                            >
                                ملاحظات الفحص — اختياري
                            </label>

                            <textarea
                                id="handover_notes_{{ $borrowRequest->id }}"
                                name="notes"
                                rows="3"
                                maxlength="2000"
                                placeholder="مثلاً: تم فحص العدسة والحقيبة، وكل الملحقات موجودة."
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            ></textarea>
                        </div>

                        <button
                            type="submit"
                            class="rounded-lg bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800"
                        >
                            {{ $borrowRequest->status === 'approved'
                                ? 'تأكيد التسليم الفعلي'
                                : 'تأكيد الإرجاع الفعلي' }}
                        </button>
                    </form>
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
                
                </article>
            @empty
                <div class="rounded-2xl bg-white p-10 text-center text-gray-500">
                    ما عندك طلبات واردة بعد.
                </div>
            @endforelse

            {{ $borrowRequests->links() }}
        </div>
    </div>
</x-app-layout>
