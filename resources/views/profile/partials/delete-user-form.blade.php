<section class="space-y-6">
    <header>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-2 text-sm text-gray-600 dark:text-white/50">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="px-8 py-3 bg-red-600 hover:bg-red-700 rounded-xl text-white font-bold transition-all shadow-lg shadow-red-600/20"
    >{{ __('Delete Account Permanently') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-10 bg-white dark:bg-[#0a0a09] border-none">
            @csrf
            @method('delete')

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                {{ __('Confirm Deletion') }}
            </h2>

            <p class="mt-4 text-sm text-gray-600 dark:text-white/50 leading-relaxed">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="mt-8">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="{{ __('Password confirmation') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-10 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')" class="px-6 py-3 rounded-xl border-gray-200 dark:border-white/10 dark:text-white">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button class="px-6 py-3 bg-red-600 hover:bg-red-700 rounded-xl text-white font-bold transition-all shadow-lg shadow-red-600/20 border-none">
                    {{ __('Permanently Delete') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
