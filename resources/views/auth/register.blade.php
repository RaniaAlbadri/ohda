<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">إنشاء حساب</h1>
        <p class="mt-2 text-sm leading-7 text-gray-600">انضم إلى مجتمع عُهدة وابدأ بمشاركة الأدوات.</p>
    </div>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('الاسم')" />
            <x-text-input id="name" class="mt-2 block w-full rounded-lg border-gray-400 focus:border-emerald-700 focus:ring-emerald-700" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" class="mt-2 block w-full rounded-lg border-gray-400 focus:border-emerald-700 focus:ring-emerald-700" dir="ltr" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('كلمة المرور')" />

            <x-text-input id="password" class="mt-2 block w-full rounded-lg border-gray-400 focus:border-emerald-700 focus:ring-emerald-700"
                            dir="ltr" type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('تأكيد كلمة المرور')" />

            <x-text-input id="password_confirmation" class="mt-2 block w-full rounded-lg border-gray-400 focus:border-emerald-700 focus:ring-emerald-700"
                            dir="ltr" type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6 flex flex-col items-stretch gap-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-700" href="{{ route('login') }}">
                {{ __('عندك حساب؟ سجّل الدخول') }}
            </a>

            <button type="submit" class="w-full rounded-lg bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700">
                {{ __('إنشاء حساب') }}
            </button>
        </div>
    </form>
</x-guest-layout>