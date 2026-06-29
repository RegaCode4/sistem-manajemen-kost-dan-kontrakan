@props([
    'title' => '',
    'subtitle' => null,
    'icon' => null,
])

<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex items-center gap-3">
        @if ($icon)
            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-teal-700 dark:bg-teal-500/15 dark:text-teal-300">
                <flux:icon :name="$icon" variant="outline" class="size-5" />
            </span>
        @endif
        <div>
            <flux:heading size="xl" class="tracking-tight">{{ $title }}</flux:heading>
            @if ($subtitle)
                <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">{{ $subtitle }}</flux:text>
            @endif
        </div>
    </div>

    @if (isset($actions))
        <div class="flex items-center gap-2">
            {{ $actions }}
        </div>
    @endif
</div>
