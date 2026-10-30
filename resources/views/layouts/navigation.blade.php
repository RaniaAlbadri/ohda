@php
    $navigationLinks = [
        'items.index' => 'الأدوات',
        'items.mine' => 'أدواتي',
        'borrow-requests.index' => 'استعاراتي',
        'borrow-requests.incoming' => 'الطلبات الواردة',
        'notifications.index' => 'الإشعارات (' . auth()->user()->unreadNotifications()->count() . ')',
    ];
@endphp

<nav
    x-data="{ open: false }"
    dir="rtl"
    class="border-b border-gray-100 bg-white"
>
    {{-- شريط التنقّل الرئيسي --}}
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">

            {{-- الشعار وروابط الكمبيوتر --}}
            <div class="flex h-full min-w-0 items-center gap-6">

                <a
                    href="{{ route('dashboard') }}"
                    class="shrink-0 text-2xl font-bold text-emerald-800"
                >
                    عُهدة
                </a>

                <div class="hidden h-full items-stretch gap-4 xl:flex">
                    <x-nav-link
                        :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')"
                        class="whitespace-nowrap"
                    >
                        لوحة المستخدم
                    </x-nav-link>

                    @can('access-admin')
                        <x-nav-link
                            :href="route('admin.dashboard')"
                            :active="request()->routeIs('admin.*')"
                            class="whitespace-nowrap"
                        >
                            الإدارة
                        </x-nav-link>
                    @endcan

                    @foreach ($navigationLinks as $routeName => $label)
                        <x-nav-link
                            :href="route($routeName)"
                            :active="request()->routeIs($routeName)"
                            class="whitespace-nowrap"
                        >
                            {{ $label }}
                        </x-nav-link>
                    @endforeach
                </div>
            </div>

            {{-- قائمة الحساب للكمبيوتر --}}
            <div class="hidden shrink-0 items-center xl:flex">
                <x-dropdown align="left" width="48">
                    <x-slot name="trigger">
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium text-gray-600 transition hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                        >
                            <span class="max-w-32 truncate">
                                {{ Auth::user()->name }}
                            </span>

                            <svg
                                class="h-4 w-4"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                                aria-hidden="true"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link
                            :href="route('profile.edit')"
                            class="text-right"
                        >
                            الملف الشخصي
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button
                                type="submit"
                                class="block w-full px-4 py-2 text-right text-sm leading-5 text-gray-700 transition hover:bg-gray-100 focus:bg-gray-100 focus:outline-none"
                            >
                                تسجيل الخروج
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- زر القائمة للشاشات الصغيرة والمتوسطة --}}
            <div class="flex items-center xl:hidden">
                <button
                    type="button"
                    @click="open = ! open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-navigation"
                    aria-label="فتح أو إغلاق قائمة التنقّل"
                    class="inline-flex items-center justify-center rounded-md p-2 text-gray-600 transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                >
                    <svg
                        class="h-6 w-6"
                        stroke="currentColor"
                        fill="none"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path
                            :class="{ 'hidden': open, 'inline-flex': ! open }"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />

                        <path
                            :class="{ 'hidden': ! open, 'inline-flex': open }"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    {{-- القائمة للشاشات الصغيرة والمتوسطة --}}
    <div
        id="mobile-navigation"
        :class="{ 'block': open, 'hidden': ! open }"
        class="hidden xl:hidden"
    >
        <div class="space-y-1 px-2 pb-3 pt-2">
            <x-responsive-nav-link
                :href="route('dashboard')"
                :active="request()->routeIs('dashboard')"
                class="border-l-0 border-r-4 text-right"
            >
                لوحة المستخدم
            </x-responsive-nav-link>

            @can('access-admin')
                <x-responsive-nav-link
                    :href="route('admin.dashboard')"
                    :active="request()->routeIs('admin.*')"
                    class="border-l-0 border-r-4 text-right"
                >
                    الإدارة
                </x-responsive-nav-link>
            @endcan

            @foreach ($navigationLinks as $routeName => $label)
                <x-responsive-nav-link
                    :href="route($routeName)"
                    :active="request()->routeIs($routeName)"
                    class="border-l-0 border-r-4 text-right"
                >
                    {{ $label }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        {{-- معلومات الحساب --}}
        <div class="border-t border-gray-200 pb-3 pt-4">
            <div class="px-4">
                <div class="text-base font-medium text-gray-800">
                    {{ Auth::user()->name }}
                </div>

                <div class="mt-1 break-words text-sm font-medium text-gray-500">
                    {{ Auth::user()->email }}
                </div>
            </div>

            <div class="mt-3 space-y-1 px-2">
                <x-responsive-nav-link
                    :href="route('profile.edit')"
                    :active="request()->routeIs('profile.edit')"
                    class="border-l-0 border-r-4 text-right"
                >
                    الملف الشخصي
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="block w-full rounded-md px-4 py-2 text-right text-base font-medium text-gray-600 transition hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                    >
                        تسجيل الخروج
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
