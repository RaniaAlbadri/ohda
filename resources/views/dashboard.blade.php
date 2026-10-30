<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            لوحة المستخدم
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            <section class="rounded-2xl bg-emerald-800 p-8 text-white">
                <p class="text-sm text-emerald-100">
                    عُهدة — أدوات نتشاركها
                </p>

                <h1 class="mt-3 text-3xl font-bold">
                    أهلاً، {{ auth()->user()->name }}
                </h1>

                <p class="mt-3 leading-7 text-emerald-50">
                    تابع أدواتك واستعاراتك وطلبات مجتمعك من مكان واحد.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a
                        href="{{ route('items.index') }}"
                        class="rounded-lg bg-white px-5 py-3 text-sm font-semibold text-emerald-900"
                    >
                        استكشاف الأدوات
                    </a>

                    <a
                        href="{{ route('items.create') }}"
                        class="rounded-lg border border-emerald-200 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700"
                    >
                        + إضافة أداة
                    </a>
                </div>
            </section>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    [
                        'label' => 'أدواتي',
                        'value' => $stats['items'],
                        'route' => 'items.mine',
                    ],
                    [
                        'label' => 'طلبات تنتظر موافقتي',
                        'value' => $stats['pending_incoming'],
                        'route' => 'borrow-requests.incoming',
                    ],
                    [
                        'label' => 'أدوات أستعيرها حالياً',
                        'value' => $stats['active_borrowings'],
                        'route' => 'borrow-requests.index',
                    ],
                    [
                        'label' => 'استعاراتي المكتملة',
                        'value' => $stats['completed_borrowings'],
                        'route' => 'borrow-requests.index',
                    ],
                ] as $stat)
                    <a
                        href="{{ route($stat['route']) }}"
                        class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition hover:border-emerald-500"
                    >
                        <p class="text-sm text-gray-500">
                            {{ $stat['label'] }}
                        </p>

                        <p class="mt-3 text-3xl font-bold text-gray-900">
                            {{ $stat['value'] }}
                        </p>
                    </a>
                @endforeach
            </div>

            @if ($stats['overdue_borrowings'] > 0)
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-amber-900">
                    <p>
                        عندك {{ $stats['overdue_borrowings'] }}
                        استعارة تجاوزت موعد الإرجاع.
                    </p>

                    <a
                        href="{{ route('borrow-requests.index') }}"
                        class="mt-2 inline-block text-sm font-semibold underline"
                    >
                        مراجعة استعاراتي
                    </a>
                </div>
            @endif

            @if ($stats['overdue_lendings'] > 0)
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-amber-900">
                    <p>
                        عندك {{ $stats['overdue_lendings'] }}
                        أداة مُعارة تجاوزت موعد الإرجاع.
                    </p>

                    <a
                        href="{{ route('borrow-requests.incoming') }}"
                        class="mt-2 inline-block text-sm font-semibold underline"
                    >
                        مراجعة الطلبات الواردة
                    </a>
                </div>
            @endif

            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-xl font-bold text-gray-900">
                        آخر طلبات استعارتك
                    </h2>

                    <a
                        href="{{ route('borrow-requests.index') }}"
                        class="text-sm font-semibold text-emerald-700 hover:underline"
                    >
                        عرض الكل
                    </a>
                </div>

                <div class="mt-5 divide-y divide-gray-100">
                    @forelse ($recentBorrowings as $borrowRequest)
                        <div class="flex flex-wrap items-center justify-between gap-4 py-4">
                            <div>
                                <h3 class="font-semibold text-gray-900">
                                    {{ $borrowRequest->item->name }}
                                </h3>

                                <p class="mt-2 text-sm text-gray-500">
                                    من {{ $borrowRequest->start_date->format('Y-m-d') }}
                                    إلى {{ $borrowRequest->end_date->format('Y-m-d') }}
                                </p>
                            </div>

                            <span class="rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-700">
                                {{ [
                                    'pending' => 'بانتظار الموافقة',
                                    'approved' => 'مقبول — بانتظار التسليم',
                                    'active' => 'قيد الاستعارة',
                                    'completed' => 'مكتمل',
                                    'rejected' => 'مرفوض',
                                    'cancelled' => 'ملغي',
                                    'expired' => 'انتهت المهلة',
                                ][$borrowRequest->status] ?? $borrowRequest->status }}
                            </span>
                        </div>
                    @empty
                        <p class="py-8 text-center text-gray-500">
                            ما عندك طلبات استعارة بعد.
                        </p>
                    @endforelse
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
