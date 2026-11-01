<x-guest-layout>
    <header class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">تأكيد كلمة المرور</h1>
        <p class="mt-3 text-sm leading-7 text-gray-600">لحماية حسابك، أدخل كلمة المرور الحالية قبل المتابعة.</p>
    </header>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('كلمة المرور')" />

            <x-text-input id="password" class="mt-2 block w-full rounded-lg border-gray-400 focus:border-emerald-700 focus:ring-emerald-700"
                            dir="ltr" type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-6">
            <button type="submit" class="w-full rounded-lg bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700">
                {{ __('تأكيد والمتابعة') }}
            </button>
        </div>
    </form>
</x-guest-layout>