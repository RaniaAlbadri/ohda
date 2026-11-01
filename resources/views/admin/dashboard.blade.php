<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">لوحة الإدارة</h2>
    </x-slot>

    <div class="py-8 sm:py-10" dir="rtl">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <section aria-labelledby="admin-heading" class="rounded-2xl border border-emerald-900 bg-emerald-800 p-6 text-white shadow-sm sm:p-8">
                <p class="text-sm text-emerald-100">عُهدة — إدارة المجتمع</p>
                <h1 id="admin-heading" class="mt-3 text-2xl font-bold sm:text-3xl">إدارة مجتمع عُهدة</h1>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-emerald-50 sm:text-base">
                    تابع أعداد المستخدمين والأدوات وطلبات الاستعارة، وانتقل إلى أقسام الإدارة من مكان واحد.
                </p>
            </section>

            <section aria-labelledby="stats-heading">
                <h2 id="stats-heading" class="mb-4 text-lg font-bold text-gray-900">نظرة عامة</h2>
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        'المستخدمون' => $stats['users'],
                        'الأدوات' => $stats['items'],
                        'التصنيفات' => $stats['categories'],
                        'طلبات الاستعارة' => $stats['requests'],
                    ] as $label => $count)
                        <div class="rounded-2xl border border-gray-400 bg-white p-5 shadow-sm sm:p-6">
                            <dt class="text-sm font-medium text-gray-600">{{ $label }}</dt>
                            <dd class="mt-4 text-3xl font-bold tabular-nums text-gray-900">{{ number_format($count) }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>

            <section aria-labelledby="management-heading" class="rounded-2xl border border-gray-400 bg-white p-5 shadow-sm sm:p-6">
                <h2 id="management-heading" class="text-xl font-bold text-gray-900">أقسام الإدارة</h2>
                <p class="mt-2 text-sm leading-7 text-gray-600">اختَر القسم اللي تريد تتابعه أو تعدّل بياناته.</p>

                <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
                    @foreach ([
                        ['route' => 'admin.categories.index', 'title' => 'إدارة التصنيفات', 'description' => 'تنظيم تصنيفات الأدوات وتعديل بياناتها وحالة تفعيلها.', 'symbol' => 'تص'],
                        ['route' => 'admin.items.index', 'title' => 'إدارة الأدوات', 'description' => 'مراجعة الأدوات المنشورة والتحكم بظهورها داخل المجتمع.', 'symbol' => 'أد'],
                        ['route' => 'admin.users.index', 'title' => 'إدارة المستخدمين', 'description' => 'مراجعة حسابات المستخدمين وإدارة حالة الحساب مع توثيق السبب.', 'symbol' => 'مس'],
                    ] as $section)
                        <a href="{{ route($section['route']) }}"
                           class="group flex h-full flex-col rounded-xl border border-gray-400 bg-gray-50 p-5 transition hover:border-emerald-700 hover:bg-emerald-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700">
                            <span aria-hidden="true" class="flex h-11 w-11 items-center justify-center rounded-xl border border-emerald-200 bg-emerald-100 text-sm font-bold text-emerald-900">{{ $section['symbol'] }}</span>
                            <h3 class="mt-4 text-base font-bold text-gray-900">{{ $section['title'] }}</h3>
                            <p class="mt-2 flex-1 text-sm leading-7 text-gray-600">{{ $section['description'] }}</p>
                            <span class="mt-5 flex items-center justify-between gap-3 text-sm font-semibold text-emerald-800">
                                فتح القسم
                                <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 12H5m6-6-6 6 6 6" />
                                </svg>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
