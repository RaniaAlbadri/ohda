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

<details class="mt-6 rounded-xl border border-gray-200 p-4">
    <summary class="cursor-pointer text-sm font-semibold text-gray-800">
        سجل أحداث الطلب
        ({{ $borrowRequest->events->count() }})
    </summary>

    <div class="mt-5">
        @forelse ($borrowRequest->events as $event)
            <div class="relative border-r-2 border-emerald-200 pr-6 pb-6 last:pb-0">

                <span
                    aria-hidden="true"
                    class="absolute -right-2 top-1 h-3.5 w-3.5 rounded-full bg-emerald-600"
                ></span>

                <h3 class="text-sm font-bold text-gray-900">
                    @if ($event->event_type === 'created')
                        تم إنشاء الطلب
                    @else
                        {{ $statusLabels[$event->to_status] ?? $event->to_status }}
                    @endif
                </h3>

                @if ($event->from_status)
                    <p class="mt-1 text-xs text-gray-500">
                        الحالة السابقة:
                        {{ $statusLabels[$event->from_status] ?? $event->from_status }}
                    </p>
                @endif

                <p class="mt-2 text-xs text-gray-500">
                    {{ $event->created_at->format('Y-m-d H:i') }}
                    — بتوقيت بغداد
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    @if ($event->to_status === 'expired')
                        إجراء تلقائي من النظام
                    @elseif ($event->actor)
                        بواسطة: {{ $event->actor->name }}
                    @else
                        منفّذ الإجراء غير متاح
                    @endif
                </p>

                @if ($event->note)
                    <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $event->note }}</p>
                @endif
            </div>
        @empty
            <p class="text-sm leading-7 text-gray-500">
                لا توجد أحداث مسجلة لهذا الطلب بعد.
                تسجيل الأحداث بدأ بعد إضافة هذه الميزة.
            </p>
        @endforelse
    </div>
</details>
