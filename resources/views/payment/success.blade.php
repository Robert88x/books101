<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful | Books101</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#050505] text-white min-h-screen flex items-center justify-center">
    <div class="max-w-xl mx-auto text-center p-10 rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl">
        <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-emerald-500/20 flex items-center justify-center text-4xl">✅</div>
        <h1 class="text-4xl font-bold tracking-tight mb-4">Payment successful</h1>
        <p class="text-white/70 mb-8">Your purchase of <span class="font-semibold text-[#f53003]">{{ $book->title }}</span> is complete.</p>
        <a href="{{ route('home') }}" class="inline-block px-6 py-3 rounded-xl bg-[#f53003] text-white font-semibold hover:bg-[#ff4433] transition-all">Back to library</a>
    </div>
</body>
</html>
