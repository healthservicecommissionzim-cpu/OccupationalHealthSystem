@props([
    'permission' => null,
    'route' => '#',
    'icon' => 'fa-solid fa-circle',
    'label' => 'Menu Item',
    'active' => false,
    'badge' => null,
    'badgeColor' => 'brand'
])

@php
    $hasPermission = $permission ? auth()->user()->can($permission) : true;
    $isActive = $active || request()->routeIs($route);
    $borderClass = $isActive ? 'border-brand' : 'border-transparent hover:border-brand';
    $bgClass = $isActive ? 'bg-brand-soft' : 'hover:bg-brand-soft';
@endphp

@if($hasPermission)
<a href="{{ is_string($route) ? route($route) : $route }}" 
   class="flex items-center gap-3 px-4 py-2.5 mx-2 rounded-lg text-ink-soft {{ $bgClass }} border-l-[3px] {{ $borderClass }} transition-all font-medium text-[13px]">
    <i class="{{ $icon }} w-5 text-center text-ink text-sm"></i>
    <span class="flex-1">{{ $label }}</span>
    
    @if($badge)
        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full 
                     @if($badgeColor === 'brand') bg-brand-soft text-brand
                     @elseif($badgeColor === 'danger') bg-red-100 text-red-700
                     @elseif($badgeColor === 'warning') bg-amber-100 text-amber-700
                     @elseif($badgeColor === 'success') bg-emerald-100 text-emerald-700
                     @else bg-slate-100 text-slate-700
                     @endif">
            {{ $badge }}
        </span>
    @endif
</a>
@endif
