@props([
    'label' => '',
    'value' => '',
    'icon' => 'chart-bar',
    'sub' => null,
    'color' => 'zinc',
    'trend' => null, // 'up' | 'down' | null — colors the sub text
])

@php
    $iconTones = [
        'zinc' => 'bg-zinc-100 text-zinc-600 dark:bg-zinc-700/60 dark:text-zinc-300',
        'teal' => 'bg-teal-100 text-teal-700 dark:bg-teal-500/15 dark:text-teal-300',
        'emerald' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
        'green' => 'bg-green-100 text-green-700 dark:bg-green-500/15 dark:text-green-300',
        'blue' => 'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300',
        'amber' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
        'red' => 'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-300',
    ];
    $iconTone = $iconTones[$color] ?? $iconTones['zinc'];
    $trendTone = match ($trend) {
        'up' => 'text-emerald-600 dark:text-emerald-400',
        'down' => 'text-red-600 dark:text-red-400',
        default => 'text-zinc-500 dark:text-zinc-400',
    };
@endphp

<flux:card class="group flex flex-col gap-3 transition-shadow duration-200 hover:shadow-md">
    <div class="flex items-start justify-between gap-3">
        <flux:text class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $label }}</flux:text>
        <span class="flex size-9 shrink-0 items-center justify-center rounded-lg {{ $iconTone }}">
            <flux:icon :name="$icon" variant="mini" />
        </span>
    </div>
    <flux:heading size="xl" class="tabular-nums tracking-tight">{{ $value }}</flux:heading>
    @if ($sub)
        <flux:text class="flex items-center gap-1 text-xs font-medium {{ $trendTone }}">
            @if ($trend === 'up')
                <flux:icon name="arrow-trending-up" variant="micro" />
            @elseif ($trend === 'down')
                <flux:icon name="arrow-trending-down" variant="micro" />
            @endif
            {{ $sub }}
        </flux:text>
    @endif
</flux:card>
