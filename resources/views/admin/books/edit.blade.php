<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-900 dark:text-white tracking-tight">
            {{ __('Edit') }} <span class="text-[#f53003]">Masterpiece</span>
        </h2>
    </x-slot>

    <div class="py-20">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-[#0a0a09] border border-gray-100 dark:border-white/10 overflow-hidden shadow-2xl sm:rounded-[40px]">
                <div class="p-10 md:p-14">
                    <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-10">
                            <!-- Current Cover Preview -->
                            <div class="flex flex-col items-center mb-4">
                                <span class="text-[10px] font-black uppercase tracking-widest text-gray-400 dark:text-white/20 mb-4">Current Cover Art</span>
                                <div class="w-48 h-64 bg-gray-50 dark:bg-white/5 rounded-[32px] overflow-hidden shadow-2xl border border-gray-100 dark:border-white/10 p-1">
                                    @if($book->cover_image)
                                        <img src="{{ app(\App\Services\FirebaseService::class)->publicUrl($book->cover_image) }}" class="w-full h-full object-cover rounded-[28px]" alt="Current Cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400 dark:text-white/10 text-xs text-center p-8">No artwork uploaded</div>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <x-input-label for="title" :value="__('Book Title')" />
                                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $book->title)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('title')" />
                            </div>

                            <div>
                                <x-input-label for="author" :value="__('Author Name')" />
                                <x-text-input id="author" name="author" type="text" class="mt-1 block w-full" :value="old('author', $book->author)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('author')" />
                            </div>

                            <div class="grid grid-cols-2 gap-8">
                                <div>
                                    <x-input-label for="price" :value="__('Price ($)')" />
                                    <x-text-input id="price" name="price" type="number" step="0.01" class="mt-1 block w-full" :value="old('price', $book->price)" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('price')" />
                                </div>
                                <div>
                                    <x-input-label for="category" :value="__('Category')" />
                                    <x-text-input id="category" name="category" type="text" class="mt-1 block w-full" :value="old('category', $book->category)" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('category')" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea id="description" name="description" class="mt-1 block w-full bg-gray-50 dark:bg-white/5 border-gray-200 dark:border-white/10 text-gray-900 dark:text-white focus:border-[#f53003] focus:ring-[#f53003]/20 rounded-2xl shadow-sm transition-all py-4 px-5 min-h-[180px] leading-relaxed" required>{{ old('description', $book->description) }}</textarea>
                                <x-input-error class="mt-2" :messages="$errors->get('description')" />
                            </div>

                            <div>
                                <x-input-label for="cover_image" :value="__('Replace Cover Art (Optional)')" />
                                <div class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed border-gray-100 dark:border-white/10 rounded-[32px] hover:border-[#f53003]/30 transition-colors group">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400 dark:text-white/20 group-hover:text-[#f53003] transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600 dark:text-gray-400">
                                            <label for="cover_image" class="relative cursor-pointer rounded-md font-bold text-[#f53003] hover:text-[#ff4433] focus-within:outline-none">
                                                <span>Upload new art</span>
                                                <input id="cover_image" name="cover_image" type="file" class="sr-only">
                                            </label>
                                            <p class="pl-1 text-gray-400 font-medium">to replace current</p>
                                        </div>
                                        <p class="text-xs text-gray-400/50">PNG, JPG up to 10MB</p>
                                    </div>
                                </div>
                                <x-input-error class="mt-2" :messages="$errors->get('cover_image')" />
                            </div>
                        </div>

                        <div class="mt-14 flex items-center justify-end gap-6">
                            <a href="{{ route('admin.books.index') }}" class="text-sm font-bold text-gray-400 dark:text-white/30 hover:text-black dark:hover:text-white transition-all uppercase tracking-widest">Cancel Edits</a>
                            <x-primary-button class="px-10 py-5 bg-[#f53003] hover:bg-[#ff4433] rounded-2xl text-white font-bold transition-all shadow-2xl shadow-[#f53003]/30 border-none">
                                {{ __('Update Masterpiece') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
