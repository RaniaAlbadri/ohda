<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            الإشعارات
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6">

            @if (session('success'))
                <div role="status" class="rounded-xl bg-emerald-50 p-4 text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-end">
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="rounded-lg border border-emerald-700 px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50"
                    >
                        تعليم الكل كمقروء
                    </button>
                </form>
            </div>

            @forelse ($notifications as $notification)
                <article @class([
                    'rounded-2xl border p-6 shadow-sm',
                    'border-emerald-300 bg-emerald-50' => $notification->unread(),
                    'border-gray-200 bg-white' => $notification->read(),
                ])>
                    @if ($notification->unread())
                        <span class="text-xs font-bold text-emerald-800">
                            جديد
                        </span>
                    @endif

                    <p class="mt-2 break-words leading-7 text-gray-900">
                        {{ $notification->data['message'] ?? 'إشعار جديد' }}
                    </p>

                    <p class="mt-3 text-xs text-gray-500">
                        {{ $notification->created_at->format('Y-m-d H:i') }}
                        — بتوقيت بغداد
                    </p>

                    <div class="mt-4 flex flex-wrap items-center gap-4">
                        @if (in_array(
                            $notification->data['target_route'] ?? '',
                            ['borrow-requests.index', 'borrow-requests.incoming'],
                            true
                        ))
                            <a
                                href="{{ route($notification->data['target_route']) }}"
                                class="text-sm font-semibold text-emerald-700 hover:underline"
                            >
                                عرض الطلبات
                            </a>
                        @endif

                        @if ($notification->unread())
                            <form
                                method="POST"
                                action="{{ route('notifications.read', $notification->id) }}"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="text-sm text-gray-600 hover:underline"
                                >
                                    تعليم كمقروء
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-2xl bg-white p-12 text-center text-gray-500">
                    ما عندك إشعارات بعد.
                </div>
            @endforelse

            {{ $notifications->links() }}
        </div>
    </div>
</x-app-layout>
