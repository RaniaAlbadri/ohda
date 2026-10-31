<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            إدارة المستخدمين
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

            <p class="text-sm text-gray-600">
                عدد المستخدمين: {{ $users->total() }}
            </p>

            @foreach ($users as $user)
                <article class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">
                                {{ $user->name }}
                            </h2>

                            <p class="mt-2 break-all text-sm text-gray-500">
                                {{ $user->email }}
                            </p>

                            <p class="mt-2 text-sm text-gray-600">
                                {{ $user->role === 'admin' ? 'مشرف' : 'عضو' }}
                                — {{ $user->items_count }} أداة
                            </p>
                        </div>

                        <span @class([
                            'rounded-full px-3 py-1 text-sm font-semibold',
                            'bg-emerald-50 text-emerald-800' => $user->status === 'active',
                            'bg-red-50 text-red-800' => $user->status === 'suspended',
                        ])>
                            {{ $user->status === 'active' ? 'فعال' : 'معلّق' }}
                        </span>
                    </div>

                    @if ($user->role !== 'admin' && $user->id !== auth()->id())
                        <details class="mt-5 border-t border-gray-100 pt-4">
                            <summary class="cursor-pointer text-sm font-semibold text-gray-700">
                                {{ $user->status === 'active'
                                    ? 'تعليق الحساب'
                                    : 'إعادة تفعيل الحساب' }}
                            </summary>

                            <form
                                method="POST"
                                action="{{ route('admin.users.status', $user) }}"
                                class="mt-4 space-y-3"
                            >
                                @csrf
                                @method('PATCH')

                                <input
                                    type="hidden"
                                    name="status"
                                    value="{{ $user->status === 'active' ? 'suspended' : 'active' }}"
                                >

                                <p class="text-sm leading-7 text-gray-500">
                                    {{ $user->status === 'active'
                                        ? 'التعليق يمنع تسجيل الدخول ويخفي أدوات الحساب من الاستكشاف، بدون حذف بياناته.'
                                        : 'التفعيل يسمح للمستخدم بالدخول مجدداً.' }}
                                </p>

                                <div>
                                    <label
                                        for="reason_{{ $user->id }}"
                                        class="block text-sm font-medium text-gray-700"
                                    >
                                        سبب الإجراء
                                    </label>

                                    <textarea
                                        id="reason_{{ $user->id }}"
                                        name="reason"
                                        rows="3"
                                        maxlength="1000"
                                        required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                    ></textarea>

                                    <p class="mt-2 text-xs text-gray-500">
                                        يُحفظ السبب بسجل الإدارة ولا يظهر لبقية الأعضاء.
                                    </p>
                                </div>

                                <button
                                    type="submit"
                                    class="rounded-lg bg-gray-900 px-5 py-2 text-sm font-semibold text-white hover:bg-gray-700"
                                >
                                    تأكيد الإجراء
                                </button>
                            </form>
                        </details>
                    @else
                        <p class="mt-5 text-xs text-gray-500">
                            حساب مشرف — تغيير حالته غير متاح من هذه الشاشة.
                        </p>
                    @endif
                </article>
            @endforeach

            {{ $users->links() }}

            <section class="rounded-2xl border border-gray-200 bg-white p-6">
                <h2 class="text-xl font-bold text-gray-900">
                    آخر 10 إجراءات على الحسابات
                </h2>

                <div class="mt-4 divide-y divide-gray-100">
                    @forelse ($recentActions as $action)
                        <article class="py-4">
                            <h3 class="font-semibold text-gray-900">
                                {{ $action->action === 'suspend_user'
                                    ? 'تعليق حساب'
                                    : 'إعادة تفعيل حساب' }}:
                                {{ $action->target_user_name }}
                            </h3>

                            <p class="mt-2 text-xs text-gray-500">
                                بواسطة:
                                {{ $action->admin?->name ?? 'حساب مشرف محذوف' }}
                                — {{ $action->created_at->format('Y-m-d H:i') }}
                                بتوقيت بغداد
                            </p>

                            <p class="mt-3 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $action->reason }}</p>
                        </article>
                    @empty
                        <p class="py-4 text-sm text-gray-500">
                            لا توجد إجراءات مسجلة على الحسابات بعد.
                        </p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
