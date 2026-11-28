@props(['status'])

@php
    $styles = [
        'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
        'confirmed' => 'bg-sky-100 text-sky-800 border-sky-200',
        'preparing' => 'bg-orange-100 text-orange-800 border-orange-200',
        'delivering' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
        'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'cancelled' => 'bg-red-100 text-red-800 border-red-200',
    ];
    $label = \App\Models\Order::STATUS_LABELS[$status] ?? $status;
    $class = $styles[$status] ?? 'bg-stone-100 text-stone-700 border-stone-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {$class}"]) }}>
    {{ $label }}
</span>
