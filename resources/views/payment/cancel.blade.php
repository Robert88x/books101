<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Cancelled | Books101</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050505] text-white min-h-screen flex items-center justify-center">
    <div class="max-w-xl mx-auto text-center p-10 rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl">
        <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-amber-500/20 flex items-center justify-center text-4xl">⚠️</div>
        <h1 class="text-4xl font-bold tracking-tight mb-4">Payment cancelled</h1>
        <p class="text-white/70 mb-8">No charge was made for <span class="font-semibold text-[#f53003]">{{ $book->title }}</span>. You can try again any time.</p>
        <a href="{{ route('books.show', $book) }}" class="inline-block px-6 py-3 rounded-xl bg-[#f53003] text-white font-semibold hover:bg-[#ff4433] transition-all">Return to book</a>
    </div>
</body>
</html>
