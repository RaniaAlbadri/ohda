<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            لوحة المستخدم
        </h2>
    </x-slot>

    <div class="py-8 sm:py-10" dir="rtl">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            <section class="rounded-2xl border border-emerald-900 bg-emerald-800 p-6 text-white shadow-sm sm:p-8">
                <p class="text-sm text-emerald-100">
                    عُهدة — أدوات نتشاركها
                </p>

                <h1 class="mt-3 break-words text-2xl font-bold sm:text-3xl">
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
                        class="rounded-2xl border border-gray-400 bg-white p-5 shadow-sm transition hover:border-emerald-700 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700 sm:p-6"
                    >
                        <p class="text-sm text-gray-600">
                            {{ $stat['label'] }}
                        </p>

                        <p class="mt-3 break-words text-2xl font-bold sm:text-3xl text-gray-900">
                            {{ number_format($stat['value']) }}
                        </p>
                    </a>
                @endforeach
            </div>

            @if ($stats['overdue_borrowings'] > 0)
                <div class="rounded-xl border border-amber-400 bg-amber-50 p-5 text-amber-900">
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
                <div class="rounded-xl border border-amber-400 bg-amber-50 p-5 text-amber-900">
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

            <section class="rounded-2xl border border-gray-400 bg-white p-5 shadow-sm sm:p-6">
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

                <div class="mt-5 divide-y divide-gray-300">
                    @forelse ($recentBorrowings as $borrowRequest)
                        <div class="flex flex-wrap items-center justify-between gap-4 py-4">
                            <div>
                                <h3 class="font-semibold text-gray-900">
                                    <a href="{{ route('items.show', $borrowRequest->item) }}" class="break-words hover:text-emerald-800 hover:underline">{{ $borrowRequest->item->name }}</a>
                                </h3>

                                <p class="mt-2 text-sm text-gray-600">
                                    من <bdi>{{ $borrowRequest->start_date->format('Y-m-d') }}</bdi>
                                    إلى <bdi>{{ $borrowRequest->end_date->format('Y-m-d') }}</bdi>
                                </p>
                            </div>

                            <span class="inline-flex rounded-full border px-3 py-1.5 text-xs font-semibold leading-5 {{ [
                                    'pending' => 'border-amber-300 bg-amber-50 text-amber-900',
                                    'approved' => 'border-blue-300 bg-blue-50 text-blue-900',
                                    'active' => 'border-emerald-300 bg-emerald-50 text-emerald-900',
                                    'completed' => 'border-teal-300 bg-teal-50 text-teal-900',
                                    'rejected' => 'border-red-300 bg-red-50 text-red-900',
                                    'cancelled' => 'border-gray-300 bg-gray-100 text-gray-700',
                                    'expired' => 'border-orange-300 bg-orange-50 text-orange-900',
                                ][$borrowRequest->status] ?? 'border-gray-300 bg-gray-100 text-gray-700' }}">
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
                        <div class="rounded-xl border border-dashed border-gray-400 bg-gray-50 px-4 py-10 text-center">
                            <h3 class="font-bold text-gray-800">أول استعارة تبدأ بأداة تحتاجها</h3>
                            <p class="mt-2 text-sm leading-7 text-gray-600">ما عندك طلبات استعارة بعد. استكشف الأدوات المتاحة واختَر الأداة المناسبة إلك.</p>
                            <a href="{{ route('items.index') }}" class="mt-5 inline-flex rounded-lg bg-emerald-800 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700">استكشاف الأدوات</a>
                        </div>
                    @endforelse
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
