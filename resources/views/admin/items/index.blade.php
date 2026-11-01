<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            إدارة الأدوات
        </h2>
    </x-slot>

    <div class="py-8 sm:py-10" dir="rtl">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6">

            <a
                href="{{ route('admin.dashboard') }}"
                class="text-sm font-semibold text-emerald-700 hover:underline"
            >
                العودة إلى لوحة الإدارة
            </a>

            <section class="rounded-2xl border border-emerald-900 bg-emerald-800 p-6 text-white shadow-sm sm:p-8">
                <p class="text-sm text-emerald-100">إدارة مجتمع عُهدة</p>
                <h1 class="mt-3 text-2xl font-bold sm:text-3xl">إدارة الأدوات</h1>
                <p class="mt-3 text-sm leading-7 text-emerald-50">راجع أدوات المجتمع وتحكّم بإخفائها أو رفع الإخفاء عنها مع توثيق سبب الإجراء.</p>
            </section>

            @if (session('success'))
                <div role="status" class="rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-red-300 bg-red-50 p-4 text-red-700">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <p class="text-sm font-semibold text-gray-700">عدد الأدوات: {{ $items->total() }}</p>

            <section class="overflow-hidden rounded-2xl border border-gray-400 bg-white shadow-sm">
                <p class="border-b border-gray-300 px-5 py-3 text-xs text-gray-600">يمكن تمرير الجدول أفقياً على الشاشات الصغيرة. افتح الإجراء لإدخال السبب وتأكيده.</p>
                <div class="overflow-x-auto" tabindex="0" role="region" aria-label="جدول إدارة الأدوات">
                    <table class="w-full min-w-[1000px] text-right text-sm text-gray-700">
                        <caption class="sr-only">إدارة الأدوات</caption>
                        <thead class="border-b border-gray-300 bg-gray-100 text-gray-800">
                            <tr><th scope="col" class="px-5 py-4">الأداة</th><th scope="col" class="px-5 py-4">المالك</th><th scope="col" class="px-5 py-4">التصنيف</th><th scope="col" class="px-5 py-4">حالة النشر</th><th scope="col" class="px-5 py-4">حالة الإخفاء</th><th scope="col" class="px-5 py-4">الإجراء</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-300">
                            @forelse ($items as $item)
                                <tr class="align-top hover:bg-gray-50">
<th scope="row" class="px-5 py-5 text-right font-semibold text-gray-900">
    <div class="w-48 break-words">{{ $item->name }}</div>
    <details class="mt-3 text-sm font-normal text-gray-600">
        <summary class="cursor-pointer font-semibold text-emerald-800">عرض الوصف</summary>
        <p class="mt-2 w-48 whitespace-pre-line break-words leading-7">{{ $item->description }}</p>
    </details>
</th>
<td class="px-5 py-5"><div class="w-32 break-words">{{ $item->owner->name }}</div></td>
<td class="px-5 py-5"><div class="w-28 break-words">{{ $item->category->name }}</div></td>
<td class="px-5 py-5"><span class="inline-flex rounded-full border border-gray-300 bg-gray-100 px-3 py-1 text-xs font-semibold">{{ ['published' => 'منشورة', 'paused' => 'متوقفة مؤقتاً', 'archived' => 'مؤرشفة'][$item->status] ?? $item->status }}</span></td>
<td class="px-5 py-5"><span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold {{ $item->hidden_at ? 'border-red-300 bg-red-50 text-red-800' : 'border-emerald-300 bg-emerald-50 text-emerald-900' }}">{{ $item->hidden_at ? 'مخفية بواسطة الإدارة' : 'غير مخفية بواسطة الإدارة' }}</span></td>
<td class="px-5 py-5">
    <details class="w-60 rounded-lg border border-gray-300 bg-gray-50 p-3">
        <summary class="cursor-pointer font-semibold text-emerald-800">{{ $item->hidden_at ? 'رفع الإخفاء' : 'إخفاء الأداة' }}</summary>
                    <form
                        method="POST"
                        action="{{ route('admin.items.visibility', $item) }}"
                        class="mt-4 space-y-3"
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
                            class="block w-full rounded-lg border-gray-400 shadow-sm focus:border-emerald-700 focus:ring-emerald-700"
                        ></textarea>

                        <button
                            type="submit"
                            class="rounded-lg bg-emerald-800 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700"
                        >
                            {{ $item->hidden_at ? 'رفع الإخفاء' : 'إخفاء الأداة' }}
                        </button>
                    </form>
    </details>
</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-600">لا توجد أدوات لعرضها.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{ $items->withQueryString()->links() }}

            <section class="rounded-2xl border border-gray-400 bg-white p-5 sm:p-6">
                <h2 class="break-words text-xl font-bold text-gray-900">
                    آخر 10 إجراءات إدارية على الأدوات
                </h2>

                <div class="mt-4 divide-y divide-gray-300">
                    @forelse ($recentActions as $action)
                        <div class="py-4">
                            <p class="font-semibold text-gray-800">
                                {{ $action->action === 'hide' ? 'إخفاء' : 'رفع إخفاء' }}:
                                {{ $action->item->name }}
                            </p>

                            <p class="mt-2 text-xs text-gray-600">
                                {{ $action->admin?->name ?? 'حساب مشرف محذوف' }}
                                — <bdi>{{ $action->created_at->format('Y-m-d H:i') }}</bdi>
                                بتوقيت بغداد
                            </p>

                            <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $action->reason }}</p>
                        </div>
                    @empty
                        <p class="py-4 text-sm text-gray-600">
                            لا توجد إجراءات مسجلة بعد.
                        </p>
                    @endforelse
                </div>
            </section>

        </div>
    </div>
</x-app-layout>