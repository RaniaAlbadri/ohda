<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('الملف الشخصي') }}
        </h2>
    </x-slot>

    <div class="py-8 sm:py-10" dir="rtl">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="rounded-2xl border border-emerald-900 bg-emerald-800 p-6 text-white sm:p-8">
                <p class="text-sm text-emerald-100">عُهدة — إعدادات حسابك</p>
                <h1 class="mt-3 text-2xl font-bold">الملف الشخصي</h1>
                <p class="mt-3 text-sm leading-7 text-emerald-50">حدّث معلوماتك وإعدادات الأمان من مكان واحد.</p>
            </section>

            <div class="rounded-2xl border border-gray-400 bg-white p-5 shadow-sm sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="rounded-2xl border border-gray-400 bg-white p-5 shadow-sm sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="rounded-2xl border border-gray-400 bg-white p-5 shadow-sm sm:p-8">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>