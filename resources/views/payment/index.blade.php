<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Choose Payment Method | Books101</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body { font-family: 'Outfit', sans-serif; }
        </style>
    </head>
    <body class="bg-[#050505] text-white min-h-screen">
        <main class="max-w-5xl mx-auto px-6 py-20">
            <div class="mb-10 flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.25em] text-[#f53003] mb-3">Checkout</p>
                    <h1 class="text-4xl md:text-5xl font-bold tracking-tight">Choose a payment method</h1>
                </div>
                <a href="{{ route('books.show', $book) }}" class="text-sm text-white/60 hover:text-white transition-colors">Back to book</a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-8 backdrop-blur-xl">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-white/50">PayPal</p>
                            <h2 class="text-2xl font-bold mt-2">PayPal Wallet</h2>
                        </div>
                        <div class="text-3xl">🅿️</div>
                    </div>

                    <p class="text-white/70 leading-relaxed mb-8">
                       Pay securely with your PayPal account in a few clicks.
                    </p>

                    <form action="{{ route('payment.checkout', $book) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-4 rounded-2xl bg-[#003087] hover:bg-[#0047d2] text-white font-bold transition-all">
                            Pay with PayPal
                        </button>
                    </form>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-8 backdrop-blur-xl">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-sm uppercase tracking-[0.2em] text-white/50">Card</p>
                            <h2 class="text-2xl font-bold mt-2">Mastercard</h2>
                        </div>
                        <div class="text-3xl">💳</div>
                    </div>

                    <p class="text-white/70 leading-relaxed mb-8">
                       Use your Mastercard to complete the purchase securely.
                    </p>

                    <a href="{{ route('payment.card.form', $book) }}" class="block">
                        <button type="button" class="w-full py-4 rounded-2xl bg-[#f53003] hover:bg-[#ff4433] text-white font-bold transition-all">
                            Pay with Mastercard
                        </button>
                    </a>
                </div>
            </div>

            <div class="mt-10 rounded-3xl border border-white/10 bg-[#0c0c0c] p-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-white/40">Order summary</p>
                        <h3 class="text-2xl font-bold mt-2">{{ $book->title }}</h3>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-white/50">Total</p>
                        <p class="text-3xl font-bold text-[#f53003]">${{ number_format($book->price, 2) }}</p>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>
