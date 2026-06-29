@props([
    'segments' => [],  // array of ['label'=>, 'value'=>, 'color'=> hex, 'count'=>]
    'total' => 0,
    'centerLabel' => '',
    'centerValue' => '',
])

@php
    $total = (float) $total;
    $stops = [];
    $cursor = 0.0;
    foreach ($segments as $seg) {
        $pct = $total > 0 ? ((float) $seg['value'] / $total) * 100 : 0;
        $start = $cursor;
        $end = $cursor + $pct;
        $stops[] = "{$seg['color']} {$start}% {$end}%";
        $cursor = $end;
    }
    if ($cursor < 100) {
        $stops[] = "#27272a {$cursor}% 100%";
    }
    $gradient = 'conic-gradient('.implode(', ', $stops).')';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col items-center gap-6 sm:flex-row sm:items-center sm:justify-around']) }}>
    <div class="relative size-40 shrink-0">
        <div class="size-full rounded-full" style="background: {{ $gradient }}"></div>
        <div class="absolute inset-[18%] flex flex-col items-center justify-center rounded-full bg-white dark:bg-zinc-900">
            <flux:heading size="lg" class="tabular-nums">{{ $centerValue }}</flux:heading>
            <flux:text class="text-xs text-zinc-500">{{ $centerLabel }}</flux:text>
        </div>
    </div>

    <div class="flex w-full flex-col gap-2 sm:w-auto">
        @foreach ($segments as $seg)
            <div class="flex items-center justify-between gap-6 text-sm">
                <div class="flex items-center gap-2">
                    <span class="size-2.5 rounded-full" style="background: {{ $seg['color'] }}"></span>
                    <span class="text-zinc-600 dark:text-zinc-300">{{ $seg['label'] }}</span>
                </div>
                <div class="flex items-center gap-3 tabular-nums">
                    <span class="font-medium">{{ $total > 0 ? round($seg['value'] / $total * 100, 1) : 0 }}%</span>
                    <span class="w-8 text-right text-zinc-400">{{ $seg['count'] ?? $seg['value'] }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
