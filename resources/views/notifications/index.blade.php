<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            الإشعارات
        </h2>
    </x-slot>

    <div class="py-8 sm:py-12" dir="rtl">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6">

            @if (session('success'))
                <div role="status" class="rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-sm leading-7 text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex flex-col gap-5 rounded-2xl border border-[#aeb8b2] bg-white p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-emerald-800">عُهدة · آخر التحديثات</p>
                    <h1 class="mt-3 text-2xl font-bold text-gray-900">كل جديد، بمكان واحد</h1>
                    <p class="mt-3 text-sm leading-7 text-gray-600">تابع تحديثات طلباتك، وميّز الإشعارات اللي بعدك ما قريتها.</p>
                </div>
                <div class="flex shrink-0 flex-col gap-3">
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="w-full whitespace-nowrap rounded-xl border border-emerald-800 bg-emerald-800 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-900 sm:w-auto"
                    >
                        تعليم الكل كمقروء
                    </button>
                </form>
                    @if ($notifications->total() > 0)
                        <form method="POST" action="{{ route('notifications.destroy-all') }}"
                            x-data="{ confirmed: false }"
                            @submit="if (!confirmed) { $event.preventDefault(); $refs.confirmDialog.showModal(); }">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full rounded-xl border border-red-600 px-4 py-3 text-sm font-bold text-red-800 hover:bg-red-50">
                                حذف كل الإشعارات
                            </button>

                            <dialog x-ref="confirmDialog"
                                aria-labelledby="delete-all-notifications-title"
                                @close="confirmed = false"
                                @click="if ($event.target === $el) $el.close()"
                                class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-300 bg-white p-0 text-right shadow-2xl backdrop:bg-black/50"
                                dir="rtl">
                                <div class="p-6 sm:p-8">
                                    <div aria-hidden="true" class="mb-5 flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-2xl font-bold text-red-700">!</div>
                                    <h2 id="delete-all-notifications-title" class="text-xl font-bold text-gray-900">حذف كل الإشعارات؟</h2>
                                    <p class="mt-3 text-sm leading-7 text-gray-600">راح تنحذف كل إشعارات حسابك، المقروءة وغير المقروءة بجميع الصفحات. ما تگدر تتراجع عن الحذف.</p>
                                    <p class="mt-3 text-xs leading-6 text-gray-500">طلبات الاستعارة وسجلاتها تبقى محفوظة.</p>
                                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                                        <button type="button" autofocus @click="$refs.confirmDialog.close()"
                                            class="rounded-xl border border-gray-400 px-5 py-3 text-sm font-bold text-gray-700 hover:bg-gray-100">تراجع</button>
                                        <button type="button"
                                            @click="confirmed = true; $el.closest('form').requestSubmit()"
                                            class="rounded-xl bg-red-700 px-5 py-3 text-sm font-bold text-white hover:bg-red-800">حذف كل الإشعارات</button>
                                    </div>
                                </div>
                            </dialog>
                        </form>
                    @endif
                </div>
            </div>

            @forelse ($notifications as $notification)
                <article @class([
                    'min-w-0 rounded-2xl border p-6 shadow-sm sm:p-8',
                    'border-emerald-600 border-r-4 bg-emerald-50' => $notification->unread(),
                    'border-[#aeb8b2] bg-white' => $notification->read(),
                ])>
                    @if ($notification->unread())
                        <span class="inline-flex items-center gap-2 rounded-full border border-emerald-600 bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-900">
                            <span aria-hidden="true" class="h-2 w-2 rounded-full bg-emerald-800"></span>
                            جديد · غير مقروء
                        </span>
                    @else
                        <span class="inline-flex rounded-full border border-gray-300 bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">مقروء</span>
                    @endif

                    <p class="mt-4 break-words text-base font-medium leading-8 text-gray-900">
                        {{ $notification->data['message'] ?? 'إشعار جديد' }}
                    </p>

                    <p class="mt-3 text-xs leading-6 text-gray-600">
                        <bdi>{{ $notification->created_at->format('Y-m-d H:i') }}</bdi>
                        — بتوقيت بغداد
                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-3 border-t border-gray-300 pt-4">
                        @if (in_array(
                            $notification->data['target_route'] ?? '',
                            ['borrow-requests.index', 'borrow-requests.incoming'],
                            true
                        ))
                            <a
                                href="{{ route($notification->data['target_route']) }}"
                                class="inline-flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-bold text-emerald-800 hover:bg-emerald-100"
                            >
                                عرض الطلبات <span aria-hidden="true">←</span>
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
                                    class="rounded-lg border border-gray-400 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100"
                                >
                                    تعليم كمقروء
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}"
                            class="sm:ms-auto"
                            x-data="{ confirmed: false }"
                            @submit="if (!confirmed) { $event.preventDefault(); $refs.confirmDialog.showModal(); }">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-red-600 px-4 py-2 text-sm font-semibold text-red-800 hover:bg-red-50">
                                حذف الإشعار
                            </button>

                            <dialog x-ref="confirmDialog"
                                aria-labelledby="delete-notification-title-{{ $notification->id }}"
                                @close="confirmed = false"
                                @click="if ($event.target === $el) $el.close()"
                                class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-300 bg-white p-0 text-right shadow-2xl backdrop:bg-black/50"
                                dir="rtl">
                                <div class="p-6 sm:p-8">
                                    <div aria-hidden="true" class="mb-5 flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-2xl font-bold text-red-700">!</div>
                                    <h2 id="delete-notification-title-{{ $notification->id }}" class="text-xl font-bold text-gray-900">حذف هذا الإشعار؟</h2>
                                    <p class="mt-3 text-sm leading-7 text-gray-600">راح ينحذف هذا الإشعار من حسابك. ما تگدر تتراجع عن الحذف.</p>
                                    <p class="mt-3 text-xs leading-6 text-gray-500">طلبات الاستعارة وسجلاتها تبقى محفوظة.</p>
                                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                                        <button type="button" autofocus @click="$refs.confirmDialog.close()"
                                            class="rounded-xl border border-gray-400 px-5 py-3 text-sm font-bold text-gray-700 hover:bg-gray-100">تراجع</button>
                                        <button type="button"
                                            @click="confirmed = true; $el.closest('form').requestSubmit()"
                                            class="rounded-xl bg-red-700 px-5 py-3 text-sm font-bold text-white hover:bg-red-800">حذف الإشعار</button>
                                    </div>
                                </div>
                            </dialog>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-[#aeb8b2] bg-white px-6 py-14 text-center">
                    <h2 class="text-xl font-bold text-gray-900">ما عندك إشعارات بعد.</h2>
                    <p class="mt-3 text-sm leading-7 text-gray-600">هنا تظهر تحديثات طلبات الاستعارة عند وصولها.</p>
                    <a href="{{ route('items.index') }}" class="mt-6 inline-flex rounded-xl bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900">استكشاف الأدوات</a>
                </div>
            @endforelse

            {{ $notifications->links() }}
        </div>
    </div>
</x-app-layout>
