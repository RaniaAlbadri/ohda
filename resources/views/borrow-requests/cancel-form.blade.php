@can('cancel', $borrowRequest)
    <details class="mt-6 rounded-xl border border-red-300 bg-red-50 p-5">
        <summary class="cursor-pointer rounded-md py-1 text-sm font-bold text-red-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-red-700">
            إلغاء الطلب
        </summary>

        <form
            method="POST"
            action="{{ route('borrow-requests.cancel', $borrowRequest) }}"
            class="mt-4 space-y-4 border-t border-red-200 pt-4"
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
                class="block w-full rounded-lg border-gray-400 bg-white shadow-sm focus:border-red-600 focus:ring-red-600"
            ></textarea>

            <button
                type="submit"
                class="w-full rounded-xl border border-red-700 px-5 py-3 text-sm font-bold text-red-800 hover:bg-red-100 sm:w-auto"
            >
                تأكيد إلغاء الطلب
            </button>
        </form>
    </details>
@endcan

@if ($borrowRequest->status === 'cancelled')
    <div class="mt-5 rounded-xl border border-[#aeb8b2] bg-gray-50 p-5">
        <p class="text-sm font-semibold text-gray-800">
            سبب الإلغاء
        </p>

        <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $borrowRequest->cancellation_reason }}</p>

        @if ($borrowRequest->cancelled_at)
            <p class="mt-2 text-xs leading-6 text-gray-600">
                <bdi class="font-medium">{{ $borrowRequest->cancelled_at->format('Y-m-d H:i') }}</bdi>
                — بتوقيت بغداد
            </p>
        @endif
    </div>
@endif
