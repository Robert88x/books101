<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $book->title }} | Books 101</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700" rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            :root {
                --glass: rgba(255, 255, 255, 0.03);
                --glass-border: rgba(255, 255, 255, 0.1);
            }
            body { font-family: 'Outfit', sans-serif; }
            .glass {
                background: var(--glass);
                backdrop-filter: blur(12px);
                border: 1px solid var(--glass-border);
            }
        </style>
    </head>
    <body class="bg-[#0a0a0a] text-white min-h-screen">
        
        <!-- Small Nav -->
        <header class="py-6 px-6 max-w-6xl mx-auto flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="w-8 h-8 glass rounded-lg flex items-center justify-center group-hover:bg-[#f53003] transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </div>
                <span class="text-sm font-bold opacity-60 group-hover:opacity-100 transition-opacity tracking-tight">Back to Library</span>
            </a>
            <span class="text-sm font-bold tracking-tight opacity-40 uppercase tracking-widest">{{ $book->category }}</span>
        </header>

        <main class="max-w-6xl mx-auto px-6 pt-12 pb-32">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                
                <!-- Book Meta -->
                <div class="order-2 lg:order-1">
                    <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6 tracking-tighter">{{ $book->title }}</h1>
                    <p class="text-2xl text-[#f53003] font-medium mb-10">{{ $book->author }}</p>
                    
                    <div class="flex items-center gap-8 mb-12">
                        <div class="flex flex-col">
                            <span class="text-white/30 text-xs font-bold uppercase tracking-widest mb-1">Price</span>
                            <span class="text-3xl font-bold tracking-tighter">${{ $book->price }}</span>
                        </div>
                        <div class="w-px h-10 bg-white/10"></div>
                        <div class="flex flex-col">
                            <span class="text-white/30 text-xs font-bold uppercase tracking-widest mb-1">Rating</span>
                            <div class="flex items-center gap-1 text-yellow-500">
                                <span class="text-xl font-bold text-white">4.9</span>
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"></path></svg>
                            </div>
                        </div>
                    </div>

                    <p class="text-xl text-white/50 leading-relaxed mb-12">
                        {{ $book->description }}
                    </p>

                    <div class="flex gap-4">
                        <a href="{{ route('payment.page', $book) }}" class="flex-1">
                            <button type="button" class="w-full py-5 bg-[#f53003] hover:bg-[#ff4433] rounded-2xl font-bold transition-all shadow-xl shadow-[#f53003]/20">Buy Now</button>
                        </a>
                        <form action="{{ route('wishlist.add', $book) }}" method="POST" class="inline-block">
                            @csrf
                            <button type="submit" class="px-8 py-5 glass hover:bg-white/10 rounded-2xl font-bold transition-all border border-white/10">Add to Wishlist</button>
                        </form>
                    </div>
                </div>

                <!-- Book Visual -->
                <div class="order-1 lg:order-2 flex justify-center lg:justify-end">
                    <div class="w-full max-w-[400px] aspect-[3/4] glass rounded-3xl p-2 rotate-3 hover:rotate-0 transition-all duration-700 shadow-2xl">
                        @if($book->cover_image)
                            <img src="{{ app(\App\Services\FirebaseService::class)->publicUrl($book->cover_image) }}" class="w-full h-full object-cover rounded-[20px]" alt="{{ $book->title }}">
                        @else
                            <div class="w-full h-full rounded-[20px] bg-gradient-to-br from-[#1b1b18] to-black flex items-center justify-center p-12 text-center relative border border-white/5">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-[#f53003] uppercase tracking-[0.2em] mb-6">Original Edition</span>
                                    <h2 class="text-4xl font-bold tracking-tight mb-4 leading-tight">{{ $book->title }}</h2>
                                    <div class="w-12 h-1 bg-[#f53003] mx-auto rounded-full"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>

    </body>
</html>
