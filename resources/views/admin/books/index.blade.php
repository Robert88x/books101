<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
            <h2 class="font-bold text-3xl text-gray-900 dark:text-white tracking-tight">
                {{ __('Library') }} <span class="text-[#f53003]">Manager</span>
            </h2>
            {{-- Trigger button opens modal --}}
            <button
                @click="$dispatch('open-add-modal')"
                class="px-8 py-4 bg-[#f53003] hover:bg-[#ff4433] text-white rounded-2xl font-bold transition-all shadow-xl shadow-[#f53003]/20 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add New Masterpiece
            </button>
        </div>
    </x-slot>

    {{-- ─── Floating Add Modal ─────────────────────────────────── --}}
    <div
        x-data="{ open: false }"
        @open-add-modal.window="open = true"
        @keydown.escape.window="open = false"
        x-show="open"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center px-6 py-6 sm:px-10 md:px-20 lg:px-32"
        style="display:none">

        {{-- Backdrop --}}
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="open = false"
            class="absolute inset-0 bg-black/80 backdrop-blur-sm">
        </div>

        {{-- Modal Panel --}}
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative w-full max-w-3xl max-h-[92vh] overflow-y-auto bg-[#0a0a0a] border border-white/10 rounded-[56px] shadow-2xl shadow-black/80 z-10">

            {{-- Modal Header --}}
            <div class="flex items-center justify-between px-20 pt-20 pb-12 border-b border-white/10">
                <div>
                    <h3 class="text-2xl font-black text-white tracking-tight">Add New <span class="text-[#f53003]">Masterpiece</span></h3>
                    <p class="text-white/30 text-sm mt-1">Fill in the details below to publish a new book.</p>
                </div>
                <button @click="open = false" class="w-10 h-10 rounded-2xl bg-white/5 hover:bg-white/10 flex items-center justify-center text-white/40 hover:text-white transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Body: Form --}}
            <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="px-20 py-16 space-y-12">
                @csrf

                {{-- Title --}}
                <div>
                    <label for="m_title" class="block text-[10px] font-black uppercase tracking-[0.2em] text-white/40 mb-3">Book Title</label>
                    <input id="m_title" name="title" type="text" required autofocus
                        value="{{ old('title') }}"
                        placeholder="e.g. Beyond the Stars"
                        class="w-full bg-white/5 border border-white/10 text-white placeholder-white/20 rounded-[20px] px-8 py-7 text-lg focus:outline-none focus:ring-2 focus:ring-[#f53003]/50 focus:border-[#f53003]/50 transition-all">
                    @error('title') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                {{-- Author --}}
                <div>
                    <label for="m_author" class="block text-[10px] font-black uppercase tracking-[0.2em] text-white/40 mb-3">Author Name</label>
                    <input id="m_author" name="author" type="text" required
                        value="{{ old('author') }}"
                        placeholder="e.g. J.K. Rowling"
                        class="w-full bg-white/5 border border-white/10 text-white placeholder-white/20 rounded-[20px] px-8 py-7 text-lg focus:outline-none focus:ring-2 focus:ring-[#f53003]/50 focus:border-[#f53003]/50 transition-all">
                    @error('author') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                {{-- Price & Category --}}
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label for="m_price" class="block text-[10px] font-black uppercase tracking-[0.2em] text-white/40 mb-3">Price ($)</label>
                        <input id="m_price" name="price" type="number" step="0.01" required
                            value="{{ old('price') }}"
                            placeholder="0.00"
                            class="w-full bg-white/5 border border-white/10 text-white placeholder-white/20 rounded-[20px] px-8 py-7 text-lg focus:outline-none focus:ring-2 focus:ring-[#f53003]/50 focus:border-[#f53003]/50 transition-all">
                        @error('price') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="m_category" class="block text-[10px] font-black uppercase tracking-[0.2em] text-white/40 mb-3">Category</label>
                        <input id="m_category" name="category" type="text" required
                            value="{{ old('category') }}"
                            placeholder="e.g. Science Fiction"
                            class="w-full bg-white/5 border border-white/10 text-white placeholder-white/20 rounded-[20px] px-8 py-7 text-lg focus:outline-none focus:ring-2 focus:ring-[#f53003]/50 focus:border-[#f53003]/50 transition-all">
                        @error('category') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label for="m_description" class="block text-[10px] font-black uppercase tracking-[0.2em] text-white/40 mb-3">Description</label>
                    <textarea id="m_description" name="description" required rows="5"
                        placeholder="Tell us more about this book..."
                        class="w-full bg-white/5 border border-white/10 text-white placeholder-white/20 rounded-[20px] px-8 py-7 text-lg focus:outline-none focus:ring-2 focus:ring-[#f53003]/50 focus:border-[#f53003]/50 transition-all resize-none leading-relaxed">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-2 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                {{-- Cover Upload --}}
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-white/40 mb-3">Cover Art</label>
                    <label for="m_cover_image"
                        class="flex flex-col items-center justify-center w-full border-2 border-dashed border-white/10 hover:border-[#f53003]/40 rounded-[32px] py-24 cursor-pointer transition-all group">
                        <svg class="w-10 h-10 text-white/20 group-hover:text-[#f53003] mb-3 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="text-sm text-white/30 group-hover:text-white/60 transition-colors">Click to upload cover art</span>
                        <span class="text-xs text-white/15 mt-1">PNG, JPG up to 10MB</span>
                        <input id="m_cover_image" name="cover_image" type="file" class="sr-only">
                    </label>
                    @error('cover_image') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
                </div>

                {{-- Footer Actions --}}
                <div class="flex items-center justify-end gap-6 pt-10 mt-6 border-t border-white/5">
                    <button type="button" @click="open = false"
                        class="px-8 py-4 text-white/30 hover:text-white font-bold uppercase tracking-[0.2em] text-xs transition-all">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-12 py-5 bg-[#f53003] hover:bg-[#ff4433] text-white font-black rounded-[20px] shadow-xl shadow-[#f53003]/25 transition-all uppercase tracking-[0.15em] text-sm">
                        Publish Masterpiece
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ─── Books Table ────────────────────────────────────────── --}}
    <div class="py-20">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-white/5 border border-gray-100 dark:border-white/10 overflow-hidden shadow-2xl sm:rounded-[40px]">
                <div class="p-8 md:p-12">
                    @if(session('success'))
                        <div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-100 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="border-b border-gray-100 dark:border-white/5 text-gray-400 dark:text-white/30 text-[10px] font-black uppercase tracking-[0.2em]">
                                    <th class="px-6 py-6">Title & Author</th>
                                    <th class="px-6 py-6">Category</th>
                                    <th class="px-6 py-6">Price</th>
                                    <th class="px-6 py-6 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 dark:divide-white/5">
                                @foreach($books as $book)
                                <tr class="group hover:bg-gray-50 dark:hover:bg-white/[0.01] transition-all">
                                    <td class="px-6 py-8">
                                        <div class="flex flex-col">
                                            <span class="font-bold text-gray-900 dark:text-white text-lg tracking-tight">{{ $book->title }}</span>
                                            <span class="text-sm text-gray-500 dark:text-white/40 italic">{{ $book->author }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-8">
                                        <span class="px-4 py-1.5 bg-gray-100 dark:bg-white/5 rounded-full text-[10px] font-black uppercase tracking-widest text-gray-500 dark:text-white/60">
                                            {{ $book->category }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-8">
                                        <span class="text-xl font-bold text-gray-900 dark:text-white tracking-tighter">${{ $book->price }}</span>
                                    </td>
                                    <td class="px-6 py-8 text-right">
                                        <div class="flex justify-end gap-3">
                                            <a href="{{ route('admin.books.edit', $book->id) }}" class="px-5 py-2.5 bg-white/10 hover:bg-white/20 dark:bg-white/10 dark:hover:bg-white/20 text-gray-900 dark:text-white border border-gray-200 dark:border-white/20 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                                                ✏️ Edit
                                            </a>
                                            <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Delete this book?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-5 py-2.5 bg-[#f53003]/15 hover:bg-[#f53003]/30 text-[#f53003] border border-[#f53003]/30 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                                                    🗑 Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($books->hasPages())
                        <div class="mt-12 pt-8 border-t border-gray-100 dark:border-white/5">
                            {{ $books->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
