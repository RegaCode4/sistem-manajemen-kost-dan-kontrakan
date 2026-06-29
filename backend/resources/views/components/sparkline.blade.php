@props([
    'data' => [],        // array<int|float>
    'color' => 'teal',   // bar color tone
    'height' => 'h-10',
])

@php
    $values = array_map('floatval', $data);
    $max = count($values) ? max($values) : 0;
    $max = $max > 0 ? $max : 1;
    $bar = [
        'teal' => 'bg-teal-500/70',
        'blue' => 'bg-blue-500/70',
        'emerald' => 'bg-emerald-500/70',
        'amber' => 'bg-amber-500/70',
        'red' => 'bg-red-500/70',
        'zinc' => 'bg-zinc-400/70 dark:bg-zinc-500/70',
    ][$color] ?? 'bg-teal-500/70';
@endphp

<div {{ $attributes->merge(['class' => "flex items-end gap-px {$height}"]) }} aria-hidden="true">
    @forelse ($values as $v)
        <div class="flex-1 rounded-sm {{ $bar }}" style="height: {{ max(8, $v / $max * 100) }}%"></div>
    @empty
        <div class="flex-1"></div>
    @endforelse
</div>
