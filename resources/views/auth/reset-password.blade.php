<x-guest-layout>
    <header class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">تعيين كلمة مرور جديدة</h1>
        <p class="mt-3 text-sm leading-7 text-gray-600">أدخل كلمة المرور الجديدة وأعد كتابتها للتأكيد.</p>
    </header>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" class="mt-2 block w-full rounded-lg border-gray-400 focus:border-emerald-700 focus:ring-emerald-700" dir="ltr" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('كلمة المرور')" />
            <x-text-input id="password" class="mt-2 block w-full rounded-lg border-gray-400 focus:border-emerald-700 focus:ring-emerald-700" dir="ltr" type="password" name="password" required autocomplete="new-password" />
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

        <div class="mt-6">
            <button type="submit" class="w-full rounded-lg bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700">
                {{ __('حفظ كلمة المرور الجديدة') }}
            </button>
        </div>
    </form>
    <p class="mt-6 border-t border-gray-300 pt-5 text-center text-sm">
        <a href="{{ route('login') }}" class="font-semibold text-emerald-800 hover:underline">العودة إلى تسجيل الدخول</a>
    </p>
</x-guest-layout>