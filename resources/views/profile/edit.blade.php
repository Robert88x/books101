<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-900 dark:text-white tracking-tight">
            {{ __('Profile Settings') }}
        </h2>
    </x-slot>

    <div class="py-20">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Profile Info Section -->
            <div class="p-8 sm:p-12 bg-white dark:bg-white/5 border border-gray-100 dark:border-white/10 shadow-2xl rounded-[40px] transition-all duration-500">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Password Section -->
            <div class="p-8 sm:p-12 bg-white dark:bg-white/5 border border-gray-100 dark:border-white/10 shadow-2xl rounded-[40px] transition-all duration-500">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account Section -->
            <div class="p-8 sm:p-12 bg-white dark:bg-red-500/5 border border-gray-100 dark:border-red-500/10 shadow-2xl rounded-[40px] transition-all duration-500">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
