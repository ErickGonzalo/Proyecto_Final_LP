@props([
    'variant' => 'dark-header', // 'dark-header' (yellow/white) or 'light' (yellow/navy)
    'size' => 'md', // 'sm', 'md', 'lg'
])

@php
    $textColor = $variant === 'light' ? 'text-[#002447]' : 'text-white';
    $boxSizes = [
        'sm' => 'w-6 h-6',
        'md' => 'w-8 h-8',
        'lg' => 'w-10 h-10',
    ];
    $textSizes = [
        'sm' => 'text-lg',
        'md' => 'text-2xl',
        'lg' => 'text-3xl',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 select-none']) }}>
    <!-- Sparkle giftbox icon matching Figma -->
    <div class="relative {{ $boxSizes[$size] ?? 'w-8 h-8' }} flex items-center justify-center shrink-0">
        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full drop-shadow-sm">
            <!-- Sparkles above box -->
            <path d="M12 8L13 5L14 8L17 9L14 10L13 13L12 10L9 9L12 8Z" fill="#FDE047" />
            <path d="M26 6L26.8 3.5L27.6 6L30 6.8L27.6 7.6L26.8 10L26 7.6L23.5 6.8L26 6Z" fill="#FDE047" />
            <!-- Open gift box base -->
            <path d="M7 16L20 9L33 16V31L20 38L7 31V16Z" fill="#F59E0B" />
            <!-- Box left face -->
            <path d="M7 16L20 23V38L7 31V16Z" fill="#D97706" />
            <!-- Box right face -->
            <path d="M20 23L33 16V31L20 38V23Z" fill="#F59E0B" />
            <!-- Box top inner opening -->
            <path d="M7 16L20 9L33 16L20 23L7 16Z" fill="#FDE047" />
            <!-- Ribbon / glow highlights -->
            <path d="M20 9L20 23" stroke="#FEF08A" stroke-width="2" stroke-linecap="round"/>
            <path d="M13.5 12.5L26.5 19.5" stroke="#FEF08A" stroke-width="2" stroke-linecap="round"/>
        </svg>
    </div>

    <!-- ToyBox Text -->
    <span class="font-extrabold tracking-tight {{ $textSizes[$size] ?? 'text-2xl' }}">
        <span class="text-[#FFC107]">Toy</span><span class="{{ $textColor }}">Box</span>
    </span>
</div>
