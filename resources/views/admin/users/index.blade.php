<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            إدارة المستخدمين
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
                <h1 class="mt-3 text-2xl font-bold sm:text-3xl">إدارة المستخدمين</h1>
                <p class="mt-3 text-sm leading-7 text-emerald-50">تابع حسابات المجتمع وحالتها، وراجع سجل إجراءات الإدارة.</p>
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

            <p class="text-sm text-gray-600">
                عدد المستخدمين: {{ $users->total() }}
            </p>

            <section class="overflow-hidden rounded-2xl border border-gray-400 bg-white shadow-sm">
                <p class="border-b border-gray-300 px-5 py-3 text-xs text-gray-600">يمكن تمرير الجدول أفقياً على الشاشات الصغيرة. افتح الإجراء لإدخال السبب وتأكيده.</p>
                <div class="overflow-x-auto" tabindex="0" role="region" aria-label="جدول إدارة المستخدمين">
                    <table class="w-full min-w-[1000px] text-right text-sm text-gray-700">
                        <caption class="sr-only">إدارة المستخدمين</caption>
                        <thead class="border-b border-gray-300 bg-gray-100 text-gray-800">
                            <tr><th scope="col" class="px-5 py-4">المستخدم</th><th scope="col" class="px-5 py-4">البريد الإلكتروني</th><th scope="col" class="px-5 py-4">الدور</th><th scope="col" class="px-5 py-4">الأدوات</th><th scope="col" class="px-5 py-4">الحالة</th><th scope="col" class="px-5 py-4">الإجراء</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-300">
                            @forelse ($users as $user)
                                <tr class="align-top hover:bg-gray-50">
<th scope="row" class="px-5 py-5 text-right font-semibold text-gray-900"><div class="w-36 break-words">{{ $user->name }}</div></th>
<td class="px-5 py-5"><div class="w-48 break-all"><bdi>{{ $user->email }}</bdi></div></td>
<td class="px-5 py-5">{{ $user->role === 'admin' ? 'مشرف' : 'عضو' }}</td>
<td class="px-5 py-5">{{ $user->items_count }}</td>
<td class="px-5 py-5"><span class="inline-flex whitespace-nowrap rounded-full border px-3 py-1 text-xs font-semibold {{ $user->status === 'active' ? 'border-emerald-300 bg-emerald-50 text-emerald-800' : 'border-red-300 bg-red-50 text-red-800' }}">{{ $user->status === 'active' ? 'فعال' : 'معلّق' }}</span></td>
<td class="px-5 py-5">                    @if ($user->role !== 'admin' && $user->id !== auth()->id())
                        <details class="w-64 rounded-lg border border-gray-300 bg-gray-50 p-3">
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

                                <p class="text-sm leading-7 text-gray-600">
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
                                        class="mt-1 block w-full rounded-lg border-gray-400 shadow-sm focus:border-emerald-700 focus:ring-emerald-700"
                                    ></textarea>

                                    <p class="mt-2 text-xs text-gray-600">
                                        يُحفظ السبب بسجل الإدارة ولا يظهر لبقية الأعضاء.
                                    </p>
                                </div>

                                <button
                                    type="submit"
                                    class="rounded-lg bg-emerald-800 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700"
                                >
                                    تأكيد الإجراء
                                </button>
                            </form>
                        </details>
                    @else
                        <p class="w-48 text-xs text-gray-600">
                            حساب مشرف — تغيير حالته غير متاح من هذه الشاشة.
                        </p>
                    @endif
</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-10 text-center text-gray-600">لا يوجد مستخدمون لعرضهم.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{ $users->withQueryString()->links() }}

            <section class="rounded-2xl border border-gray-400 bg-white p-5 sm:p-6">
                <h2 class="break-words text-xl font-bold text-gray-900">
                    آخر 10 إجراءات على الحسابات
                </h2>

                <div class="mt-4 divide-y divide-gray-300">
                    @forelse ($recentActions as $action)
                        <article class="py-4">
                            <h3 class="font-semibold text-gray-900">
                                {{ $action->action === 'suspend_user'
                                    ? 'تعليق حساب'
                                    : 'إعادة تفعيل حساب' }}:
                                {{ $action->target_user_name }}
                            </h3>

                            <p class="mt-2 text-xs text-gray-600">
                                بواسطة:
                                {{ $action->admin?->name ?? 'حساب مشرف محذوف' }}
                                — <bdi>{{ $action->created_at->format('Y-m-d H:i') }}</bdi>
                                بتوقيت بغداد
                            </p>

                            <p class="mt-3 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $action->reason }}</p>
                        </article>
                    @empty
                        <p class="py-4 text-sm text-gray-600">
                            لا توجد إجراءات مسجلة على الحسابات بعد.
                        </p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>