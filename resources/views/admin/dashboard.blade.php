<x-app-layout>
    <x-slot name="header">
        <h2 dir="rtl" class="text-xl font-semibold text-gray-800">
            لوحة الإدارة
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            <section class="rounded-2xl bg-gray-900 p-8 text-white">
                <h1 class="text-3xl font-bold">
                    إدارة مجتمع عُهدة
                </h1>

                <p class="mt-3 leading-7 text-gray-300">
                    نظرة عامة على المستخدمين والأدوات وطلبات الاستعارة.
                </p>
            </section>

            <div class="flex flex-wrap gap-3">
                <a
                    href="{{ route('admin.categories.index') }}"
                    class="rounded-lg bg-emerald-700 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-800"
                >
                    إدارة التصنيفات
                </a>

                <a
                    href="{{ route('admin.items.index') }}"
                    class="rounded-lg bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700"
                >
                    إدارة الأدوات
                </a>

                <a
                    href="{{ route('admin.users.index') }}"
                    class="rounded-lg bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-gray-700"
                >
                    إدارة المستخدمين
                </a>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    'المستخدمون' => $stats['users'],
                    'الأدوات' => $stats['items'],
                    'التصنيفات' => $stats['categories'],
                    'طلبات الاستعارة' => $stats['requests'],
                ] as $label => $count)
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                        <p class="text-sm text-gray-500">
                            {{ $label }}
                        </p>

                        <p class="mt-3 text-3xl font-bold text-gray-900">
                            {{ $count }}
                        </p>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>
