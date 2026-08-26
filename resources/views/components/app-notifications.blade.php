@php
    $statusMessage = match (session('status')) {
        'profile-updated' => 'Profile updated successfully.',
        'verification-link-sent' => 'A new verification link has been sent to your email.',
        default => session('status'),
    };

    $notification = session('success')
        ? ['type' => 'success', 'message' => session('success')]
        : (session('error')
            ? ['type' => 'error', 'message' => session('error')]
            : ($statusMessage
                ? ['type' => 'info', 'message' => $statusMessage]
                : null));
@endphp

@if($notification)
    <div
        x-data="{ open: true }"
        x-show="open"
        x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        x-init="setTimeout(() => open = false, 5000)"
        class="fixed left-1/2 top-6 z-[100] w-[min(24rem,calc(100vw-2rem))] -translate-x-1/2 overflow-hidden rounded-2xl border border-white/15 bg-[#111]/95 text-white shadow-2xl shadow-black/30 backdrop-blur-xl"
        role="status"
        aria-live="polite"
    >
        <div class="flex items-start gap-3 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $notification['type'] === 'error' ? 'bg-red-500/20 text-red-300' : ($notification['type'] === 'info' ? 'bg-blue-500/20 text-blue-300' : 'bg-emerald-500/20 text-emerald-300') }}">
                @if($notification['type'] === 'error')
                    <span class="text-lg">!</span>
                @elseif($notification['type'] === 'info')
                    <span class="text-lg">i</span>
                @else
                    <span class="text-lg">&#10003;</span>
                @endif
            </div>
            <div class="min-w-0 flex-1 pt-1">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-white/40">Books101 update</p>
                <p class="mt-1 text-sm font-semibold leading-5 text-white/90">{{ $notification['message'] }}</p>
            </div>
            <button type="button" @click="open = false" class="text-white/40 transition hover:text-white" aria-label="Close notification">&times;</button>
        </div>
        <div class="h-1 {{ $notification['type'] === 'error' ? 'bg-red-400' : ($notification['type'] === 'info' ? 'bg-blue-400' : 'bg-emerald-400') }}" style="animation: notification-progress 5s linear forwards"></div>
    </div>
    <style>
        @keyframes notification-progress { from { width: 100%; } to { width: 0; } }
    </style>
@endif