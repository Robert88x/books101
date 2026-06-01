<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-900 dark:text-white tracking-tight">
            <span class="text-[#f53003]">{{ __('Welcome,') }}</span> <span class="text-[#f53003]">{{ Auth::user()->name }}</span>
        </h2>
    </x-slot>

    <div class="py-20">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Hero Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <div class="bg-white dark:bg-white/5 p-8 rounded-[32px] border border-gray-100 dark:border-white/10 shadow-xl shadow-black/5 group hover:scale-[1.02] transition-all duration-500">
                    <div class="w-14 h-14 bg-[#f53003]/10 text-[#f53003] rounded-2xl flex items-center justify-center mb-8">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.432.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="text-gray-400 dark:text-white/30 uppercase text-[10px] font-black tracking-[0.2em] mb-2">Total Library</h3>
                    <p class="text-4xl font-bold text-gray-900 dark:text-white tracking-tighter">{{ \App\Models\Book::count() }}</p>
                </div>

                <div class="bg-white dark:bg-white/5 p-8 rounded-[32px] border border-gray-100 dark:border-white/10 shadow-xl shadow-black/5 group hover:scale-[1.02] transition-all duration-500">
                    <div class="w-14 h-14 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center mb-8">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-gray-400 dark:text-white/30 uppercase text-[10px] font-black tracking-[0.2em] mb-2">Active Readers</h3>
                    <p class="text-4xl font-bold text-gray-900 dark:text-white tracking-tighter">1.2k</p>
                </div>

                <div class="bg-white dark:bg-white/5 p-8 rounded-[32px] border border-gray-100 dark:border-white/10 shadow-xl shadow-black/5 group hover:scale-[1.02] transition-all duration-500 overflow-hidden">
                    <div class="w-14 h-14 bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center justify-center mb-8">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-gray-400 dark:text-white/30 uppercase text-[10px] font-black tracking-[0.2em] mb-2">Monthly Sales</h3>
                    <p class="text-4xl font-bold text-gray-900 dark:text-white tracking-tighter">$4,250</p>
                </div>
            </div>

            <!-- Quick Action Card -->
            <div class="bg-white dark:bg-white/5 p-12 rounded-[48px] border border-gray-100 dark:border-white/10 shadow-2xl shadow-black/5 relative overflow-hidden text-center mb-12">
                <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-[#f53003]/5 to-transparent"></div>
                <div class="relative z-10">
                    <h2 class="text-4xl font-black text-gray-900 dark:text-white tracking-tighter mb-6 leading-tight">Level up your <span class="text-[#f53003]">inventory.</span></h2>
                    <p class="text-gray-500 dark:text-white/40 max-w-xl mx-auto mb-10 text-lg leading-relaxed">Your library is growing. Add new masterpieces, update pricing, or manage your digital collection from the control center.</p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="{{ route('admin.books.index') }}" class="px-10 py-5 bg-[#f53003] hover:bg-[#ff4433] rounded-2xl text-white font-bold transition-all shadow-xl shadow-[#f53003]/20">
                            Go to Library Manager
                        </a>
                        <a href="{{ route('home') }}" class="px-10 py-5 bg-gray-100 dark:bg-white/5 hover:bg-gray-200 dark:hover:bg-white/10 rounded-2xl text-gray-900 dark:text-white font-bold transition-all">
                            View Public Storefront
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
