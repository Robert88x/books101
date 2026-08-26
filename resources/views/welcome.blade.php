<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="app-html">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Books 101 | Premium Library</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700" rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
                theme: {
                    extend: {
                        colors: {
                            primary: '#f53003',
                        }
                    }
                }
            }

            // Synchronized Theme Logic
            const applyTheme = () => {
                if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                    return true;
                } else {
                    document.documentElement.classList.remove('dark');
                    return false;
                }
            };
            applyTheme();

            window.toggleTheme = function() {
                const isDark = document.documentElement.classList.contains('dark');
                if (isDark) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
                window.dispatchEvent(new CustomEvent('theme-toggled'));
            }
        </script>
        <style>
            [x-cloak] { display: none !important; }
            html { scroll-behavior: smooth; scroll-padding-top: 7rem; }
            body { font-family: 'Outfit', sans-serif; transition: background-color 0.3s ease, color 0.3s ease; }

            .anchor-target:target {
                animation: anchor-focus 900ms ease-out;
            }

            @keyframes anchor-focus {
                0% { outline: 2px solid rgba(245, 48, 3, 0.55); outline-offset: 10px; }
                100% { outline: 2px solid transparent; outline-offset: 0; }
            }

            @media (prefers-reduced-motion: reduce) {
                html { scroll-behavior: auto; }
                .anchor-target:target { animation: none; }
            }
            
            .nav-glass {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
                transition: all 0.3s ease;
            }
            .dark .nav-glass {
                background: rgba(10, 10, 10, 0.85);
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }
            
            .book-card:hover { transform: translateY(-10px); }
            .dark .book-card:hover { box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
        </style>
    </head>
    <body class="bg-[#f8f9fa] dark:bg-[#050505] text-black dark:text-white min-h-screen overflow-x-hidden selection:bg-[#f53003] selection:text-white antialiased"
          x-data="{ 
            darkMode: document.documentElement.classList.contains('dark') 
          }"
          @theme-toggled.window="darkMode = document.documentElement.classList.contains('dark')">
        
        <!-- Ambient Glow (Visible in Dark Mode) -->
        <div x-show="darkMode" class="fixed top-0 left-0 w-full h-full pointer-events-none -z-10 bg-[#050505]" x-cloak>
            <div class="absolute top-0 right-0 w-[600px] h-[650px] bg-[#f53003]/10 blur-[120px] rounded-full -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[550px] bg-indigo-500/5 blur-[100px] rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>

        <!-- Navigation -->
        <header class="fixed top-0 w-full z-50 nav-glass py-4 px-6 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-[#f53003] rounded-xl flex items-center justify-center shadow-lg shadow-[#f53003]/20 transition-all">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.432.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <span class="text-xl font-bold tracking-tight text-black dark:text-white uppercase italic">Books<span class="text-[#f53003]">101</span></span>
            </div>
            
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-500 dark:text-white/60">
                <a href="#library" class="hover:text-[#f53003] dark:hover:text-[#f53003] transition-colors">Library</a>
                <a href="#categories" class="hover:text-[#f53003] dark:hover:text-[#f53003] transition-colors">Categories</a>
                <a href="#top-sellers" class="hover:text-[#f53003] dark:hover:text-[#f53003] transition-colors">Top Sellers</a>
            </nav>

            <div class="flex items-center gap-4">
                <!-- Theme Toggle Button -->
                <button @click="toggleTheme()" class="p-2 rounded-xl text-gray-500 hover:text-black dark:!text-white dark:hover:!text-white transition-all bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10">
                    <svg x-show="!darkMode" class="w-5 h-5 dark:!text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    <svg x-show="darkMode" class="w-5 h-5 dark:!text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9h-1m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"></path></svg>
                </button>

                @if (Route::has('login'))
                    <div class="flex items-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-5 py-2 bg-black/5 dark:bg-white/10 rounded-full text-sm font-medium hover:bg-black/10 dark:hover:bg-white/20 transition-all text-black dark:text-white">Dashboard</a>
                            
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm font-bold text-[#f53003] hover:text-[#ff4433] transition-colors">
                                    Sign Out
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-500 dark:text-white/60 hover:text-[#f53003] transition-colors">Log in</a>
                            <a href="{{ route('register') }}" class="px-6 py-2 bg-[#f53003] hover:bg-[#ff4433] rounded-full text-sm font-semibold text-white transition-all shadow-lg shadow-[#f53003]/20">Join Pro</a>
                        @endauth
                    </div>
                @endif
            </div>
        </header>

        <!-- Hero Section -->
        <section class="pt-32 pb-20 px-6 relative overflow-hidden">
            <div class="max-w-6xl mx-auto relative">
                <div class="max-w-2xl">
                    <span class="inline-block px-4 py-1.5 bg-black/5 dark:bg-white/5 rounded-full text-[#f53003] text-xs font-bold tracking-widest uppercase mb-6">New Collections Available</span>
                    <h1 class="text-6xl md:text-7xl font-bold leading-tight mb-8 tracking-tighter text-black dark:text-white">
                        Discover your next <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#f53003] to-[#ff8c00]">Masterpiece.</span>
                    </h1>
                    <p class="text-lg text-gray-500 dark:text-white/50 mb-10 leading-relaxed">
                        Explore thousands of titles from emerging and established authors across the globe. From classic literature to modern sci-fi, find exactly what you've been looking for.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="#library" class="px-8 py-4 bg-[#f53003] hover:bg-[#ff4433] rounded-2xl font-bold text-white transition-all shadow-xl shadow-[#f53003]/20">Explore Library</a>
                        <a href="#categories" class="px-8 py-4 bg-black/5 dark:bg-white/10 hover:bg-black/10 dark:hover:bg-white/20 rounded-2xl font-bold text-black dark:text-white transition-all">Browse Categories</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Book Gallery -->
        <section id="library" class="anchor-target scroll-mt-28 py-20 px-6 bg-black/[0.01] dark:bg-white/[0.02]"
            x-data="{
                search: '',
                activeCategory: 'All',
                books: {{ Js::from($books->map(fn($b) => [
                    'id'          => $b->id,
                    'title'       => $b->title,
                    'author'      => $b->author,
                    'category'    => $b->category,
                    'price'       => $b->price,
                    'description' => $b->description,
                    'cover_image' => $b->cover_image ? app(\App\Services\FirebaseService::class)->publicUrl($b->cover_image) : null,
                    'url'         => route('books.show', $b->id),
                ])) }},
                get categories() {
                    return ['All', ...new Set(this.books.map(b => b.category))];
                },
                get filtered() {
                    return this.books.filter(b => {
                        const q = this.search.toLowerCase();
                        const matchSearch = !q || b.title.toLowerCase().includes(q) || b.author.toLowerCase().includes(q) || b.category.toLowerCase().includes(q);
                        const matchCat = this.activeCategory === 'All' || b.category === this.activeCategory;
                        return matchSearch && matchCat;
                    });
                }
            }">
            <div class="max-w-7xl mx-auto">
                <!-- Section Header -->
                <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-10 gap-6">
                    <div>
                        <h2 id="top-sellers" class="anchor-target scroll-mt-28 text-3xl font-bold mb-2 text-black dark:text-white">Featured Books</h2>
                        <p class="text-gray-400 dark:text-white/40">Handpicked titles by our editorial team</p>
                    </div>

                    <!-- Live Search Bar -->
                    <div class="relative w-full md:w-80">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 dark:text-white/30 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                        </svg>
                        <input
                            x-model="search"
                            type="text"
                            placeholder="Search by title, author..."
                            class="w-full pl-11 pr-5 py-3.5 bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 rounded-2xl text-sm text-black dark:text-white placeholder-gray-400 dark:placeholder-white/20 focus:outline-none focus:ring-2 focus:ring-[#f53003]/40 focus:border-[#f53003]/40 transition-all">
                        <!-- Clear Button -->
                        <button x-show="search" @click="search = ''" x-cloak
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 dark:text-white/20 hover:text-[#f53003] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Category Filter Tabs -->
                <div id="categories" class="anchor-target scroll-mt-28 flex flex-wrap gap-2 mb-12">
                    <template x-for="cat in categories" :key="cat">
                        <button
                            @click="activeCategory = cat"
                            :class="activeCategory === cat
                                ? 'bg-[#f53003] text-white shadow-lg shadow-[#f53003]/20'
                                : 'bg-white dark:bg-white/5 text-gray-500 dark:text-white/40 hover:bg-black/5 dark:hover:bg-white/10 border border-gray-200 dark:border-white/10'"
                            class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all"
                            x-text="cat">
                        </button>
                    </template>
                </div>

                <!-- No Results -->
                <div x-show="filtered.length === 0" x-cloak class="text-center py-24">
                    <div class="w-16 h-16 bg-gray-100 dark:bg-white/5 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 text-gray-300 dark:text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-gray-400 dark:text-white/30 font-medium">No books found for <span class="text-[#f53003]" x-text="`"${search}"`"></span></p>
                    <button @click="search = ''; activeCategory = 'All'" class="mt-4 text-sm text-[#f53003] hover:underline font-bold">Clear filters</button>
                </div>

                <!-- Books Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <template x-for="book in filtered" :key="book.id">
                        <div class="book-card group relative transition-all duration-500">
                            <!-- Book Cover -->
                            <div class="aspect-[3/4] rounded-2xl mb-6 relative overflow-hidden bg-white dark:bg-white/5 p-1 shadow-xl dark:shadow-2xl border border-gray-100 dark:border-white/10">
                                <template x-if="book.cover_image">
                                    <img :src="book.cover_image" class="w-full h-full object-cover rounded-xl" :alt="book.title">
                                </template>
                                <template x-if="!book.cover_image">
                                    <div class="w-full h-full rounded-xl bg-gradient-to-br from-[#f8f9fa] to-[#e9ecef] dark:from-[#1b1b18] dark:to-[#0a0a0a] flex flex-col items-center justify-center p-8 text-center relative">
                                        <span class="text-xs font-bold text-[#f53003] uppercase tracking-widest mb-4" x-text="book.category"></span>
                                        <h3 class="text-xl font-bold mb-2 tracking-tight line-clamp-2 leading-snug text-black dark:text-white" x-text="book.title"></h3>
                                        <p class="text-sm text-gray-400 dark:text-white/30 italic" x-text="book.author"></p>
                                        <div class="absolute bottom-8 left-8 right-8">
                                            <div class="h-2 w-16 bg-[#f53003] rounded-full mb-4"></div>
                                        </div>
                                    </div>
                                </template>
                                <!-- Badge -->
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 bg-white/40 dark:bg-black/40 backdrop-blur-md rounded-full text-[10px] font-bold tracking-widest uppercase border border-gray-200 dark:border-white/10 text-black dark:text-white">Premium</span>
                                </div>
                            </div>

                            <div class="px-2">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-2xl font-bold tracking-tighter text-black dark:text-white" x-text="`$${book.price}`"></span>
                                    <div class="flex items-center gap-1 text-yellow-500">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span class="text-xs font-bold text-gray-400 dark:text-white/60">4.9</span>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-500 dark:text-white/40 line-clamp-2 mb-6 leading-relaxed" x-text="book.description"></p>
                                <a :href="book.url" class="block w-full py-3 bg-black/5 dark:bg-white/10 hover:bg-black/10 dark:hover:bg-white/20 rounded-xl text-center text-sm font-bold tracking-wide transition-all text-black dark:text-white">View Details</a>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>


        <!-- Footer -->
        <footer class="py-20 px-6 border-t border-gray-100 dark:border-white/5 mt-20">
            <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-[#f53003] rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.432.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <span class="text-lg font-bold text-black dark:text-white">Books101</span>
                </div>
                <p class="text-gray-400 dark:text-white/20 text-sm">© 2026 Books101. All rights reserved. Designed for passion.</p>
                <div class="flex gap-6 text-gray-500 dark:text-white/40 text-sm font-medium">
                    <a href="#" class="hover:text-black dark:hover:text-white transition-colors">Twitter</a>
                    <a href="#" class="hover:text-white dark:hover:text-white transition-colors">Instagram</a>
                    <a href="#" class="hover:text-black dark:hover:text-white transition-colors">Library</a>
                </div>
            </div>
        </footer>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const chatbotReplies = [
                    { keywords: ['hello', 'hi', 'hey'], reply: 'Hello! I am Books101 assistant. I can help you find books, pricing, and checkout support.' },
                    { keywords: ['fiction', 'novel', 'story', 'drama'], reply: 'Our fiction collection includes modern novels, classics, and emotional storytelling picks. Try searching for “Fiction” in the library.' },
                    { keywords: ['romance', 'love'], reply: 'For romance readers, we recommend warm emotional stories, contemporary love stories, and heartfelt character-driven novels.' },
                    { keywords: ['price', 'cost', 'cheap', 'expensive'], reply: 'Our books range from affordable picks to premium editions. Browse the library and pick the title that suits your budget.' },
                    { keywords: ['buy', 'purchase', 'checkout', 'pay'], reply: 'To purchase a book, open any title and click Buy Now. You can choose between PayPal or Mastercard on the payment page.' },
                    { keywords: ['wishlist', 'save', 'favorite'], reply: 'Use the Add to Wishlist button on a book page to save it for later. You can view saved titles in the wishlist list.' },
                    { keywords: ['help', 'support', 'problem'], reply: 'I can help with book recommendations, pricing, wishlist, and checkout questions. Just ask me anything about the store.' },
                ];

                function getReply(message) {
                    const text = message.toLowerCase();
                    for (const item of chatbotReplies) {
                        if (item.keywords.some(keyword => text.includes(keyword))) {
                            return item.reply;
                        }
                    }
                    return 'I can help with book suggestions, wishlist support, pricing, and payment questions. Try asking for fiction, romance, pricing, or checkout help.';
                }

                if (document.getElementById('books101-chatbot')) {
                    return;
                }

                const wrapper = document.createElement('div');
                wrapper.id = 'books101-chatbot';
                wrapper.className = 'fixed bottom-6 right-6 z-50';
                wrapper.innerHTML = `
                    <div class="chatbot-panel hidden w-[340px] max-w-[calc(100vw-2rem)] overflow-hidden rounded-3xl border border-white/10 bg-[#111111]/95 text-white shadow-2xl shadow-black/40 backdrop-blur-xl">
                        <div class="flex items-center justify-between border-b border-white/10 bg-[#1a1a1a] px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#f53003] text-sm font-bold">AI</div>
                                <div>
                                    <p class="text-sm font-bold">Books101 Assistant</p>
                                    <p class="text-[10px] uppercase tracking-[0.2em] text-white/40">Online</p>
                                </div>
                            </div>
                            <button type="button" data-chatbot-close class="text-lg text-white/60 hover:text-white">✕</button>
                        </div>
                        <div class="space-y-3 bg-[#0d0d0d] p-4 text-sm">
                            <div class="max-w-[85%] rounded-2xl rounded-bl-md bg-white/5 px-3 py-2 text-white/80">Hi! I can help you discover books and answer checkout questions.</div>
                            <div id="chatbot-messages" class="space-y-3"></div>
                        </div>
                        <form id="chatbot-form" class="border-t border-white/10 bg-[#111111] p-3">
                            <div class="flex gap-2">
                                <input id="chatbot-input" type="text" placeholder="Ask about books, payment, wishlist..." class="w-full rounded-2xl border border-white/10 bg-white/5 px-3 py-2 text-sm text-white placeholder:text-white/30 focus:border-[#f53003] focus:outline-none" />
                                <button type="submit" class="rounded-2xl bg-[#f53003] px-3 py-2 text-sm font-bold text-white hover:bg-[#ff4433]">Send</button>
                            </div>
                        </form>
                    </div>
                    <button type="button" data-chatbot-toggle class="flex h-16 w-16 items-center justify-center rounded-full bg-[#f53003] text-2xl shadow-2xl shadow-[#f53003]/30 transition hover:scale-105 hover:bg-[#ff4433]">
                        💬
                    </button>
                `;

                document.body.appendChild(wrapper);

                const panel = wrapper.querySelector('.chatbot-panel');
                const toggleButton = wrapper.querySelector('[data-chatbot-toggle]');
                const closeButton = wrapper.querySelector('[data-chatbot-close]');
                const form = document.getElementById('chatbot-form');
                const input = document.getElementById('chatbot-input');
                const messages = document.getElementById('chatbot-messages');

                const addMessage = (text, isUser = false) => {
                    const row = document.createElement('div');
                    row.className = 'max-w-[85%] rounded-2xl px-3 py-2 text-sm ' + (isUser ? 'ml-auto rounded-br-md bg-[#f53003] text-white' : 'rounded-bl-md bg-white/5 text-white/80');
                    row.textContent = text;
                    messages.appendChild(row);
                    messages.scrollTop = messages.scrollHeight;
                };

                const togglePanel = () => {
                    panel.classList.toggle('hidden');
                    toggleButton.classList.toggle('hidden');
                    if (!panel.classList.contains('hidden')) {
                        input.focus();
                    }
                };

                toggleButton.addEventListener('click', togglePanel);
                closeButton.addEventListener('click', togglePanel);

                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    const value = input.value.trim();
                    if (!value) {
                        return;
                    }

                    addMessage(value, true);
                    input.value = '';

                    const reply = getReply(value);
                    setTimeout(() => addMessage(reply), 350);
                });
            });
        </script>

        <x-app-notifications />
    </body>
</html>
