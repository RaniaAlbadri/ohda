@if ($borrowRequest->handoverRecords->isNotEmpty())
    <div class="mt-6 space-y-3 border-t border-gray-100 pt-5">
        <h3 class="font-semibold text-gray-900">
            سجل التسليم والإرجاع
        </h3>

        @foreach ($borrowRequest->handoverRecords as $record)
            <div class="rounded-xl bg-gray-50 p-4">
                <p class="text-sm font-semibold text-gray-800">
                    {{ $record->type === 'pickup'
                        ? 'تم تسليم الأداة للمستعير'
                        : 'تم إرجاع الأداة للمالك' }}
                </p>

                <p class="mt-2 text-xs text-gray-500">
                    {{ $record->occurred_at->format('Y-m-d H:i') }}
                    — بتوقيت بغداد
                </p>

                <p class="mt-2 text-sm text-gray-700">
                    الحالة:
                    {{ [
                        'new' => 'جديدة',
                        'good' => 'جيدة',
                        'used' => 'مستعملة',
                    ][$record->condition] ?? $record->condition }}
                </p>

                @if ($record->notes)
                    <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $record->notes }}</p>
                @endif
            </div>
        @endforeach
    </div>
@endif
