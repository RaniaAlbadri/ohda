@can('cancel', $borrowRequest)
    <details class="mt-6 rounded-xl border border-gray-200 p-4">
        <summary class="cursor-pointer text-sm font-semibold text-red-700">
            إلغاء الطلب
        </summary>

        <form
            method="POST"
            action="{{ route('borrow-requests.cancel', $borrowRequest) }}"
            class="mt-4 space-y-3"
        >
            @csrf
            @method('PATCH')

            <p class="text-sm leading-7 text-gray-600">
                الإلغاء ينهي هذا الطلب. إذا احتجت الأداة لاحقاً، أرسل طلباً جديداً.
            </p>

            <label
                for="cancellation_reason_{{ $borrowRequest->id }}"
                class="block text-sm font-medium text-gray-700"
            >
                سبب الإلغاء
            </label>

            <textarea
                id="cancellation_reason_{{ $borrowRequest->id }}"
                name="cancellation_reason"
                rows="3"
                maxlength="1000"
                required
                class="block w-full rounded-md border-gray-300 shadow-sm"
            ></textarea>

            <button
                type="submit"
                class="rounded-lg border border-red-600 px-5 py-2 text-sm font-semibold text-red-700 hover:bg-red-50"
            >
                تأكيد إلغاء الطلب
            </button>
        </form>
    </details>
@endcan

@if ($borrowRequest->status === 'cancelled')
    <div class="mt-5 rounded-xl bg-gray-50 p-4">
        <p class="text-sm font-semibold text-gray-800">
            سبب الإلغاء
        </p>

        <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $borrowRequest->cancellation_reason }}</p>

        @if ($borrowRequest->cancelled_at)
            <p class="mt-2 text-xs text-gray-500">
                {{ $borrowRequest->cancelled_at->format('Y-m-d H:i') }}
                — بتوقيت بغداد
            </p>
        @endif
    </div>
@endif
