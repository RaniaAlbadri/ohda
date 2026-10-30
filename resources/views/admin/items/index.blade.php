<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            إدارة الأدوات
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6">

            <a
                href="{{ route('admin.dashboard') }}"
                class="text-sm font-semibold text-emerald-700 hover:underline"
            >
                العودة إلى لوحة الإدارة
            </a>

            @if (session('success'))
                <div role="status" class="rounded-xl bg-emerald-50 p-4 text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-xl bg-red-50 p-4 text-red-700">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @forelse ($items as $item)
                <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-bold text-gray-900">
                        {{ $item->name }}
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        المالك: {{ $item->owner->name }}
                        — التصنيف: {{ $item->category->name }}
                    </p>

                    <p class="mt-2 text-sm text-gray-600">
                        حالة النشر:
                        {{ [
                            'published' => 'منشورة',
                            'paused' => 'متوقفة مؤقتاً',
                            'archived' => 'مؤرشفة',
                        ][$item->status] ?? $item->status }}
                    </p>

                    <p @class([
                        'mt-3 text-sm font-semibold',
                        'text-red-700' => $item->hidden_at !== null,
                        'text-emerald-700' => $item->hidden_at === null,
                    ])>
                        {{ $item->hidden_at
                            ? 'مخفية بواسطة الإدارة'
                            : 'غير مخفية بواسطة الإدارة' }}
                    </p>

                    <p class="mt-4 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $item->description }}</p>

                    <form
                        method="POST"
                        action="{{ route('admin.items.visibility', $item) }}"
                        class="mt-5 space-y-3 border-t border-gray-100 pt-5"
                    >
                        @csrf
                        @method('PATCH')

                        <input
                            type="hidden"
                            name="action"
                            value="{{ $item->hidden_at ? 'restore' : 'hide' }}"
                        >

                        <label
                            for="reason_{{ $item->id }}"
                            class="block text-sm font-medium text-gray-700"
                        >
                            {{ $item->hidden_at ? 'سبب رفع الإخفاء' : 'سبب إخفاء الأداة' }}
                        </label>

                        <textarea
                            id="reason_{{ $item->id }}"
                            name="reason"
                            rows="2"
                            maxlength="1000"
                            required
                            class="block w-full rounded-md border-gray-300 shadow-sm"
                        ></textarea>

                        <button
                            type="submit"
                            class="rounded-lg bg-gray-900 px-5 py-2 text-sm font-semibold text-white hover:bg-gray-700"
                        >
                            {{ $item->hidden_at ? 'رفع الإخفاء' : 'إخفاء الأداة' }}
                        </button>
                    </form>
                </article>
            @empty
                <p class="rounded-xl bg-white p-10 text-center text-gray-500">
                    ماكو أدوات بعد.
                </p>
            @endforelse

            {{ $items->links() }}

            <section class="rounded-2xl border border-gray-200 bg-white p-6">
                <h2 class="text-xl font-bold text-gray-900">
                    آخر 10 إجراءات إدارية على الأدوات
                </h2>

                <div class="mt-4 divide-y divide-gray-100">
                    @forelse ($recentActions as $action)
                        <div class="py-4">
                            <p class="font-semibold text-gray-800">
                                {{ $action->action === 'hide' ? 'إخفاء' : 'رفع إخفاء' }}:
                                {{ $action->item->name }}
                            </p>

                            <p class="mt-2 text-xs text-gray-500">
                                {{ $action->admin?->name ?? 'حساب مشرف محذوف' }}
                                — {{ $action->created_at->format('Y-m-d H:i') }}
                                بتوقيت بغداد
                            </p>

                            <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $action->reason }}</p>
                        </div>
                    @empty
                        <p class="py-4 text-sm text-gray-500">
                            لا توجد إجراءات مسجلة بعد.
                        </p>
                    @endforelse
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
