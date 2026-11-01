<section class="space-y-6">
    <header>
        <h2 class="text-xl font-bold text-gray-900">
            {{ __('حذف الحساب') }}
        </h2>

        <p class="mt-2 text-sm leading-7 text-gray-600">
            {{ __('حذف الحساب إجراء دائم ولا يمكن التراجع عنه. احتفظ بأي معلومات تحتاجها قبل المتابعة.') }}
        </p>
    </header>

    <x-danger-button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('حذف الحساب') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 text-right" dir="rtl">
            @csrf
            @method('delete')

            <h2 class="text-xl font-bold text-gray-900">
                {{ __('هل تريد حذف حسابك نهائياً؟') }}
            </h2>

            <p class="mt-2 text-sm leading-7 text-gray-600">
                {{ __('أدخل كلمة المرور الحالية لتأكيد طلب حذف حسابك نهائياً. لا يمكن التراجع عن الحذف بعد إتمامه.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('كلمة المرور') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                    dir="ltr" type="password"
                    class="mt-2 block w-full rounded-lg border-gray-400 focus:border-emerald-700 focus:ring-emerald-700"
                    placeholder="{{ __('كلمة المرور') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <x-secondary-button type="button" x-on:click="$dispatch('close')">
                    {{ __('إلغاء') }}
                </x-secondary-button>

                <x-danger-button type="submit">
                    {{ __('حذف الحساب') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>