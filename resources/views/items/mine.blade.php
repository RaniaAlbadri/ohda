<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            أدواتي
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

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

            <div class="flex items-center justify-between gap-4">
                <p class="text-gray-600">
                    عندك {{ $items->total() }} أداة
                </p>

                <a
                    href="{{ route('items.create') }}"
                    class="rounded-lg bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800"
                >
                    + إضافة أداة
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($items as $item)
                    <article class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">

                        @if ($item->images->isNotEmpty())
                            <img
                                src="{{ asset('storage/' . $item->images->first()->path) }}"
                                alt="{{ $item->name }}"
                                loading="lazy"
                                class="h-48 w-full rounded-xl bg-gray-100 object-cover"
                            >
                        @else
                            <div class="flex h-48 items-center justify-center rounded-xl bg-gray-100 text-sm text-gray-500">
                                لا توجد صورة
                            </div>
                        @endif

                        <p class="mt-4 text-sm text-emerald-700">
                            {{ $item->category->name }}
                        </p>

                        <h3 class="mt-2 break-words text-xl font-bold text-gray-900">
                            {{ $item->name }}
                        </h3>

                        <p class="mt-3 text-sm text-gray-500">
                            الحالة:
                            {{ [
                                'published' => 'منشورة',
                                'paused' => 'متوقفة مؤقتاً',
                                'archived' => 'مؤرشفة',
                            ][$item->status] ?? $item->status }}
                        </p>

                        @if ($item->hidden_at)
                            <p class="mt-2 text-sm text-amber-700">
                                مخفية بواسطة الإدارة
                            </p>
                        @endif

                        <a
                            href="{{ route('items.edit', $item) }}"
                            class="mt-5 block rounded-lg border border-emerald-700 px-4 py-2 text-center text-sm font-semibold text-emerald-700 hover:bg-emerald-50"
                        >
                            تعديل البيانات
                        </a>

                        <div class="mt-4 flex flex-wrap gap-3">
                            @if ($item->status !== 'published')
                                <form method="POST" action="{{ route('items.status', $item) }}">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="published">

                                    <button
                                        type="submit"
                                        class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800"
                                    >
                                        إعادة النشر
                                    </button>
                                </form>
                            @endif

                            @if ($item->status === 'published')
                                <form method="POST" action="{{ route('items.status', $item) }}">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="paused">

                                    <button
                                        type="submit"
                                        class="rounded-lg border border-amber-600 px-4 py-2 text-sm font-semibold text-amber-800 hover:bg-amber-50"
                                    >
                                        إيقاف مؤقت
                                    </button>
                                </form>
                            @endif

                            @if ($item->status !== 'archived')
                                <form method="POST" action="{{ route('items.status', $item) }}">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="archived">

                                    <button
                                        type="submit"
                                        class="rounded-lg border border-gray-400 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                                    >
                                        أرشفة
                                    </button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl bg-white p-12 text-center text-gray-500">
                        ما أضفت أي أداة بعد. ابدأ بإضافة أول أداة.
                    </div>
                @endforelse
            </div>

            {{ $items->links() }}
        </div>
    </div>
</x-app-layout>
