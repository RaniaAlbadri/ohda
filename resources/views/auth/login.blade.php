<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">تسجيل الدخول</h1>
        <p class="mt-2 text-sm leading-7 text-gray-600">أهلاً بعودتك. سجّل دخولك لمتابعة أدواتك واستعاراتك.</p>
    </div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" class="mt-2 block w-full rounded-lg border-gray-400 focus:border-emerald-700 focus:ring-emerald-700" dir="ltr" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('كلمة المرور')" />

            <x-text-input id="password" class="mt-2 block w-full rounded-lg border-gray-400 focus:border-emerald-700 focus:ring-emerald-700"
                            dir="ltr" type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-400 text-emerald-700 shadow-sm focus:ring-emerald-700" name="remember" @checked(old('remember'))>
                <span class="ms-2 text-sm text-gray-600">{{ __('تذكّرني') }}</span>
            </label>
        </div>

        <div class="mt-6 flex flex-col items-stretch gap-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-700" href="{{ route('password.request') }}">
                    {{ __('نسيت كلمة المرور؟') }}
                </a>
            @endif

            <button type="submit" class="w-full rounded-lg bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700">
                {{ __('تسجيل الدخول') }}
            </button>
        </div>
    </form>
    @if (Route::has('register'))
        <p class="mt-6 border-t border-gray-300 pt-5 text-center text-sm text-gray-600">
            ما عندك حساب؟
            <a href="{{ route('register') }}" class="font-semibold text-emerald-800 hover:underline">إنشاء حساب جديد</a>
        </p>
    @endif
</x-guest-layout>