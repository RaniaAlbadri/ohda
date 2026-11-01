@php
    $statusLabels = [
        'pending' => 'بانتظار الموافقة',
        'approved' => 'مقبول — بانتظار التسليم',
        'active' => 'قيد الاستعارة',
        'completed' => 'مكتمل',
        'rejected' => 'مرفوض',
        'cancelled' => 'ملغي',
        'expired' => 'انتهت مهلة الطلب',
    ];
@endphp

<details class="mt-6 rounded-xl border border-[#aeb8b2] bg-gray-50 p-5">
    <summary class="cursor-pointer rounded-md py-1 text-sm font-bold text-gray-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700">
        سجل أحداث الطلب
        ({{ $borrowRequest->events->count() }})
    </summary>

    <div class="mt-5 border-t border-gray-300 pt-5">
        @forelse ($borrowRequest->events as $event)
            <div class="relative mr-2 border-r-2 border-emerald-600 pb-6 pr-6 last:pb-0">

                <span
                    aria-hidden="true"
                    class="absolute -right-2 top-1 h-3.5 w-3.5 rounded-full border-2 border-gray-50 bg-emerald-800"
                ></span>

                <h3 class="text-sm font-bold text-gray-900">
                    @if ($event->event_type === 'created')
                        تم إنشاء الطلب
                    @else
                        {{ $statusLabels[$event->to_status] ?? $event->to_status }}
                    @endif
                </h3>

                @if ($event->from_status)
                    <p class="mt-1 text-xs leading-6 text-gray-600">
                        الحالة السابقة:
                        {{ $statusLabels[$event->from_status] ?? $event->from_status }}
                    </p>
                @endif

                <p class="mt-2 text-xs leading-6 text-gray-600">
                    <bdi class="font-medium">{{ $event->created_at->format('Y-m-d H:i') }}</bdi>
                    — بتوقيت بغداد
                </p>

                <p class="mt-1 text-xs leading-6 text-gray-600">
                    @if ($event->to_status === 'expired')
                        إجراء تلقائي من النظام
                    @elseif ($event->actor)
                        بواسطة: {{ $event->actor->name }}
                    @else
                        منفّذ الإجراء غير متاح
                    @endif
                </p>

                @if ($event->note)
                    <p class="mt-3 whitespace-pre-line break-words rounded-lg border border-gray-300 p-3 text-sm leading-7 text-gray-700">{{ $event->note }}</p>
                @endif
            </div>
        @empty
            <p class="text-sm leading-7 text-gray-600">
                لا توجد أحداث مسجلة لهذا الطلب بعد.
                تسجيل الأحداث بدأ بعد إضافة هذه الميزة.
            </p>
        @endforelse
    </div>
</details>
