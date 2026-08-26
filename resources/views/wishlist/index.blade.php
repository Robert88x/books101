<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Wishlist | Books101</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body { font-family: 'Outfit', sans-serif; }
        </style>
    </head>
    <body class="bg-[#050505] text-white min-h-screen">
        <main class="max-w-6xl mx-auto px-6 py-20">
            <div class="mb-12 flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.25em] text-[#f53003] mb-3">Saved</p>
                    <h1 class="text-4xl font-bold tracking-tight">Your wishlist</h1>
                </div>
                <a href="{{ route('home') }}" class="text-sm text-white/60 hover:text-white transition-colors">Back to library</a>
            </div>

            @if (session('success'))
                <div class="mb-8 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            @if ($books->isEmpty())
                <div class="rounded-3xl border border-white/10 bg-white/5 p-12 text-center">
                    <p class="text-xl text-white/70">Your wishlist is empty.</p>
                    <a href="{{ route('home') }}" class="mt-6 inline-block rounded-xl bg-[#f53003] px-5 py-3 font-semibold text-white hover:bg-[#ff4433] transition-all">Explore books</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($books as $book)
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                            <div class="aspect-[3/4] rounded-2xl bg-gradient-to-br from-[#1a1a1a] to-[#0f0f0f] p-4 mb-5">
                                <div class="h-full w-full rounded-xl border border-white/10 bg-black/20 flex items-center justify-center text-center p-5">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.2em] text-[#f53003] mb-4">{{ $book->category ?? 'Book' }}</p>
                                        <h2 class="text-2xl font-bold tracking-tight">{{ $book->title }}</h2>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between mb-4">
                                <p class="text-xl font-bold text-[#f53003]">${{ number_format($book->price, 2) }}</p>
                                <span class="text-sm text-white/50">{{ $book->author }}</span>
                            </div>

                            <div class="flex gap-3">
                                <a href="{{ route('books.show', $book) }}" class="flex-1 rounded-xl bg-white/10 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-white/15 transition-all">View</a>
                                <form action="{{ route('wishlist.remove', $book) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl border border-white/10 px-4 py-3 text-sm font-semibold text-white/80 hover:bg-white/5 transition-all">Remove</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </main>
    </body>
</html>
