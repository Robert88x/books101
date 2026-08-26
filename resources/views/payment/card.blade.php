<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Mastercard Payment | Books101</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body { font-family: 'Outfit', sans-serif; }
        </style>
    </head>
    <body class="bg-[#050505] text-white min-h-screen">
        <main class="max-w-3xl mx-auto px-6 py-20">
            <div class="mb-8">
                <p class="text-xs uppercase tracking-[0.25em] text-[#f53003] mb-3">Secure checkout</p>
                <h1 class="text-4xl font-bold tracking-tight">Mastercard payment</h1>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-8 backdrop-blur-xl">
                <form action="{{ route('payment.card', $book) }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm text-white/60 mb-2">Cardholder name</label>
                        <input type="text" value="Robert M." class="w-full rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-white focus:outline-none focus:border-[#f53003]">
                    </div>

                    <div>
                        <label class="block text-sm text-white/60 mb-2">Card number</label>
                        <input type="text" value="5555 1234 5678 9012" class="w-full rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-white focus:outline-none focus:border-[#f53003]">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-white/60 mb-2">Expiry</label>
                            <input type="text" value="08/29" class="w-full rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-white focus:outline-none focus:border-[#f53003]">
                        </div>
                        <div>
                            <label class="block text-sm text-white/60 mb-2">CVV</label>
                            <input type="text" value="123" class="w-full rounded-2xl border border-white/10 bg-black/20 px-4 py-3 text-white focus:outline-none focus:border-[#f53003]">
                        </div>
                    </div>

                    <div class="rounded-2xl border border-[#f53003]/30 bg-[#f53003]/5 p-4 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-white/60">Order total</p>
                            <p class="text-2xl font-bold text-[#f53003]">${{ number_format($book->price, 2) }}</p>
                        </div>
                        <div class="text-3xl">💳</div>
                    </div>

                    <div class="flex gap-4 pt-2">
                        <a href="{{ route('payment.page', $book) }}" class="flex-1 py-3 rounded-2xl border border-white/10 text-center text-white/80 font-semibold hover:bg-white/5 transition-all">Back</a>
                        <button type="submit" class="flex-1 py-3 rounded-2xl bg-[#f53003] hover:bg-[#ff4433] text-white font-bold transition-all">Pay now</button>
                    </div>
                </form>
            </div>
        </main>
    </body>
</html>
