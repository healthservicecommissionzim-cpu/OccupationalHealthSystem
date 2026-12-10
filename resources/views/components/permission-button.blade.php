@props([
    'permission' => null,
    'route' => null,
    'icon' => null,
    'label' => 'Button',
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'onClick' => null
])

@php
    $hasPermission = $permission ? auth()->user()->can($permission) : true;
    
    // Variant classes
    $variantClasses = [
        'primary' => 'bg-brand text-white hover:bg-brand-deep',
        'secondary' => 'bg-surface border border-line text-ink-soft hover:bg-canvas',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
        'success' => 'bg-emerald-600 text-white hover:bg-emerald-700',
    ];
    
    // Size classes
    $sizeClasses = [
        'sm' => 'px-2.5 py-1.5 text-xs',
        'md' => 'px-3 md:px-4 py-2 md:py-2.5 text-xs md:text-sm',
        'lg' => 'px-4 py-3 text-sm md:text-base',
    ];
    
    $classes = ($variantClasses[$variant] ?? $variantClasses['primary']) . ' ' . 
               ($sizeClasses[$size] ?? $sizeClasses['md']) . ' ' .
               'flex items-center justify-center gap-2 rounded-lg font-medium transition-colors shadow-sm w-full sm:w-auto';
@endphp

@if($hasPermission)
    @if($route)
        <a href="{{ route($route) }}" class="{{ $classes }}">
            @if($icon)
                <i class="{{ $icon }} text-xs md:text-sm"></i>
            @endif
            <span class="hidden sm:inline">{{ $label }}</span>
            <span class="sm:hidden">{{ Str::limit($label, 10) }}</span>
        </a>
    @else
        <button 
            type="{{ $type }}" 
            @if($onClick) onclick="{{ $onClick }}" @endif
            class="{{ $classes }}">
            @if($icon)
                <i class="{{ $icon }} text-xs md:text-sm"></i>
            @endif
            <span class="hidden sm:inline">{{ $label }}</span>
            <span class="sm:hidden">{{ Str::limit($label, 10) }}</span>
        </button>
    @endif
@endif
