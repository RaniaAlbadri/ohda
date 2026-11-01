<form method="POST" action="{{ $dismissAction }}"
    x-data="{ confirmed: false }"
    @submit="if (!confirmed) { $event.preventDefault(); $refs.dialog.showModal(); }">
    @csrf
    @method('DELETE')
    <button type="submit" class="rounded-xl border border-red-600 px-4 py-3 text-sm font-bold text-red-800 hover:bg-red-50">{{ $dismissLabel }}</button>
    <dialog x-ref="dialog" aria-labelledby="{{ $dismissId }}"
        @close="confirmed = false" @click="if ($event.target === $el) $el.close()"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-300 bg-white p-6 text-right shadow-2xl backdrop:bg-black/50 sm:p-8" dir="rtl">
        <h2 id="{{ $dismissId }}" class="text-xl font-bold text-gray-900">{{ $dismissLabel }}؟</h2>
        <p class="mt-4 text-sm leading-7 text-gray-700">{{ $dismissMessage }}</p>
        <p class="mt-3 text-sm leading-7 text-gray-600">يختفي من قائمة الوارد عندك فقط، ويبقى الطلب وسجلّه محفوظين وعند المستعير.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <button type="button" autofocus @click="$refs.dialog.close()" class="rounded-xl border border-gray-400 px-5 py-3 text-sm font-bold text-gray-700 hover:bg-gray-100">تراجع</button>
            <button type="button" @click="confirmed = true; $el.closest('form').requestSubmit()" class="rounded-xl bg-red-700 px-5 py-3 text-sm font-bold text-white hover:bg-red-800">تأكيد الحذف من الوارد</button>
        </div>
    </dialog>
</form>
