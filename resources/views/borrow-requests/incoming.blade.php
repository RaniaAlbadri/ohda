<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            الطلبات الواردة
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
                <h1 class="mt-3 text-2xl font-bold text-gray-900">طلبات مجتمعك، بين إيديك</h1>
                <p class="mt-3 text-sm leading-7 text-gray-600">راجع الطلبات على أدواتك، وحدّد قرارك، وسجّل التسليم والإرجاع بعد حصولهما فعلياً.</p>
                <nav aria-label="صفحات الطلبات" class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('borrow-requests.index') }}"  class="rounded-xl border px-4 py-3 text-sm font-semibold border-gray-400 text-gray-700 hover:bg-gray-100">استعاراتي</a>
                    <a href="{{ route('borrow-requests.incoming') }}" aria-current="page" class="rounded-xl border px-4 py-3 text-sm font-semibold border-emerald-800 bg-emerald-800 text-white">الطلبات الواردة</a>
                    <a href="{{ route('items.index') }}"  class="rounded-xl border px-4 py-3 text-sm font-semibold border-gray-400 text-gray-700 hover:bg-gray-100">استكشاف الأدوات</a>
                </nav>
                @if ($dismissibleCount > 0)
                    <div class="mt-5 border-t border-gray-300 pt-5">
                        <p class="mb-3 text-sm leading-7 text-gray-600">عندك {{ $dismissibleCount }} طلب مرفوض أو منتهي المهلة يمكن حذفه من الوارد.</p>
                        @include('borrow-requests.dismiss-form', [
                            'dismissAction' => route('borrow-requests.incoming.dismiss-all'),
                            'dismissLabel' => 'حذف جميع المرفوضة والمنتهية من الوارد',
                            'dismissId' => 'dismiss-all-title',
                            'dismissMessage' => 'سيتم حذف جميع الطلبات المرفوضة والمنتهية مهلتها من الوارد بجميع الصفحات. بقية الحالات تبقى كما هي.',
                        ])
                    </div>
                @endif
            </section>

            @forelse ($borrowRequests as $borrowRequest)
                <article class="min-w-0 rounded-2xl border border-[#aeb8b2] bg-white p-6 shadow-sm sm:p-8">

                    <p class="text-xs text-gray-500">
                        طلب رقم {{ $borrowRequest->id }}
                    </p>

                    <h2 class="mt-2 break-words text-xl font-bold text-gray-900">
                        {{ $borrowRequest->item->name }}
                    </h2>

                    <p class="mt-3 text-sm text-gray-600">
                        طالب الاستعارة:
                        <span class="font-semibold">
                            {{ $borrowRequest->borrower->name }}
                        </span>
                    </p>

                    <p class="mt-2 text-sm text-gray-600">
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

                    <div class="mt-5">
                        <h3 class="text-sm font-semibold text-gray-900">
                            سبب الاستعارة
                        </h3>

                        <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $borrowRequest->purpose }}</p>
                    </div>

                    @if ($borrowRequest->owner_note)
                        <p class="mt-5 whitespace-pre-line break-words rounded-xl border border-gray-300 bg-gray-50 p-4 text-sm leading-7 text-gray-700">{{ $borrowRequest->owner_note }}</p>
                    @endif

                    @if ($borrowRequest->status === 'pending')
                        <div class="mt-6 grid grid-cols-1 items-start gap-5 border-t border-gray-300 pt-6 md:grid-cols-2">

                            <form
                                method="POST"
                                action="{{ route('borrow-requests.approve', $borrowRequest) }}"
                                class="rounded-xl border border-emerald-300 bg-emerald-50 p-5"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="w-full rounded-xl bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900"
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
                                class="space-y-3 rounded-xl border border-red-300 bg-red-50 p-5"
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
                                    class="block w-full rounded-lg border-gray-400 shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
                                ></textarea>

                                <button
                                    type="submit"
                                    class="w-full rounded-xl border border-red-600 px-5 py-3 text-sm font-bold text-red-800 hover:bg-red-100"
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
                        class="mt-6 space-y-4 rounded-xl border border-[#aeb8b2] bg-gray-50 p-5 sm:p-6"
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
                                class="mt-1 block w-full rounded-lg border-gray-400 shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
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
                                class="mt-1 block w-full rounded-lg border-gray-400 shadow-sm focus:border-emerald-600 focus:ring-emerald-600"
                            ></textarea>
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-xl bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900 sm:w-auto"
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

                    @if (in_array($borrowRequest->status, ['rejected', 'expired', 'completed', 'cancelled'], true))
                        <div class="mt-6 border-t border-gray-300 pt-5">
                            @include('borrow-requests.dismiss-form', [
                                'dismissAction' => route('borrow-requests.incoming.dismiss', $borrowRequest),
                                'dismissLabel' => 'حذف من الوارد',
                                'dismissId' => 'dismiss-title-' . $borrowRequest->id,
                                'dismissMessage' => 'سيتم حذف الطلبات المرفوضة والمنتهية مهلتها والمكتملة والملغية من الوارد بجميع الصفحات. الطلبات المعلّقة والمقبولة وقيد الاستعارة تبقى كما هي.',
                            ])
                        </div>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-[#aeb8b2] bg-white px-6 py-14 text-center text-gray-600">
                    ما عندك طلبات واردة بعد.
                </div>
            @endforelse

            {{ $borrowRequests->links() }}
        </div>
    </div>
</x-app-layout>
