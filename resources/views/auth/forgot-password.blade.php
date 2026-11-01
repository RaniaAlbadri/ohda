<x-guest-layout>
    <header class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">نسيت كلمة المرور؟</h1>
        <p class="mt-3 text-sm leading-7 text-gray-600">أدخل بريدك الإلكتروني لنرسل لك رابطاً لتعيين كلمة مرور جديدة.</p>
    </header>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" class="mt-2 block w-full rounded-lg border-gray-400 focus:border-emerald-700 focus:ring-emerald-700" dir="ltr" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full rounded-lg bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700">
                {{ __('إرسال رابط استعادة كلمة المرور') }}
            </button>
        </div>
    </form>
    <p class="mt-6 border-t border-gray-300 pt-5 text-center text-sm">
        <a href="{{ route('login') }}" class="font-semibold text-emerald-800 hover:underline">العودة إلى تسجيل الدخول</a>
    </p>
</x-guest-layout>