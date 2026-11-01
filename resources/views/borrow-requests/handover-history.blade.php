@if ($borrowRequest->handoverRecords->isNotEmpty())
    <div class="mt-6 space-y-4 border-t border-gray-300 pt-6">
        <h3 class="font-bold text-gray-900">
            سجل التسليم والإرجاع
        </h3>

        @foreach ($borrowRequest->handoverRecords as $record)
            <div class="rounded-xl border border-[#aeb8b2] bg-gray-50 p-5">
                <p class="text-sm font-bold text-emerald-900">
                    {{ $record->type === 'pickup'
                        ? 'تم تسليم الأداة للمستعير'
                        : 'تم إرجاع الأداة للمالك' }}
                </p>

                <p class="mt-2 text-xs leading-6 text-gray-600">
                    <bdi class="font-medium">{{ $record->occurred_at->format('Y-m-d H:i') }}</bdi>
                    — بتوقيت بغداد
                </p>

                <p class="mt-3 inline-block rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-800">
                    الحالة:
                    {{ [
                        'new' => 'جديدة',
                        'good' => 'جيدة',
                        'used' => 'مستعملة',
                    ][$record->condition] ?? $record->condition }}
                </p>

                @if ($record->notes)
                    <p class="mt-4 whitespace-pre-line break-words border-t border-gray-300 pt-3 text-sm leading-7 text-gray-700">{{ $record->notes }}</p>
                @endif
            </div>
        @endforeach
    </div>
@endif
