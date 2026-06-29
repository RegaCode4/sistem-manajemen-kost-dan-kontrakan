@props([
    'icon' => 'inbox',
    'title' => 'Belum ada data',
    'message' => null,
])

<div class="flex flex-col items-center justify-center gap-2 px-6 py-12 text-center">
    <span class="flex size-12 items-center justify-center rounded-full bg-zinc-100 text-zinc-400 dark:bg-zinc-700/60 dark:text-zinc-500">
        <flux:icon :name="$icon" variant="outline" class="size-6" />
    </span>
    <flux:heading size="sm" class="mt-1">{{ $title }}</flux:heading>
    @if ($message)
        <flux:text class="max-w-sm text-sm text-zinc-500 dark:text-zinc-400">{{ $message }}</flux:text>
    @endif
    @if (isset($action))
        <div class="mt-2">{{ $action }}</div>
    @endif
</div>
