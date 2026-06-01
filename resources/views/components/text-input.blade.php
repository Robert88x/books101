@props(['disabled' => false])

<input 
    {{ $disabled ? 'disabled' : '' }} 
    {!! $attributes->merge(['class' => 'bg-gray-50 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-900 dark:text-white focus:border-[#f53003] dark:focus:border-[#f53003] focus:ring-4 focus:ring-[#f53003]/10 rounded-2xl transition-all py-4 px-5 w-full placeholder:text-gray-400 dark:placeholder:text-white/20']) !!}
>
