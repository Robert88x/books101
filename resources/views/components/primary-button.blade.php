<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-8 py-4 bg-[#f53003] hover:bg-[#ff4433] border border-transparent rounded-xl font-bold text-white uppercase tracking-widest active:bg-[#d42a00] focus:outline-none focus:ring-2 focus:ring-[#f53003] focus:ring-offset-2 focus:ring-offset-black transition-all duration-150 shadow-lg shadow-[#f53003]/20 w-full']) }}>
    {{ $slot }}
</button>
