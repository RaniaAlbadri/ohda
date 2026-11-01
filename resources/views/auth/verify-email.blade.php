<x-guest-layout>
    <header class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">تأكيد البريد الإلكتروني</h1>
        <p class="mt-3 text-sm leading-7 text-gray-600">لتأكيد بريدك الإلكتروني، افتح رسالة التحقق واضغط على الرابط داخلها. إذا لم تصلك الرسالة، يمكنك طلب إرسالها مجدداً.</p>
    </header>

    @if (session('status') == 'verification-link-sent')
        <div role="status" class="mb-5 rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-sm leading-7 text-emerald-900">
            {{ __('تم إرسال رابط تحقق جديد إلى بريدك الإلكتروني.') }}
        </div>
    @endif

    <div class="mt-6 space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <button type="submit" class="w-full rounded-lg bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700">
                    {{ __('إعادة إرسال رسالة التحقق') }}
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="w-full rounded-lg border border-gray-400 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-700">
                {{ __('تسجيل الخروج') }}
            </button>
        </form>
    </div>
</x-guest-layout>