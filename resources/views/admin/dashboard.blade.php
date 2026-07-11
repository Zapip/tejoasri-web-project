<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-6">
        {{-- Header --}}
        <div>
            <flux:heading size="xl">{{ __('Dashboard') }}</flux:heading>
            <flux:text class="mt-1">{{ __('Ringkasan data ekonomi Desa Tejoasri') }}</flux:text>
        </div>

        {{-- Stat Cards Placeholder --}}
        <div class="grid gap-4 md:grid-cols-4">
            @foreach (['Unit BUMDes', 'UMKM', 'Produk', 'Kegiatan'] as $label)
                <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
                    <flux:text class="text-sm">{{ $label }}</flux:text>
                    <flux:heading size="xl" class="mt-2">0</flux:heading>
                </div>
            @endforeach
        </div>

        {{-- Chart & Recent Activity Placeholder --}}
        <div class="grid gap-4 md:grid-cols-2">
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 flex items-center justify-center">
                <flux:text class="text-neutral-400">{{ __('Grafik distribusi usaha — Fase 4.4') }}</flux:text>
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 flex items-center justify-center">
                <flux:text class="text-neutral-400">{{ __('Kegiatan terbaru — Fase 4.4') }}</flux:text>
            </div>
        </div>
    </div>
</x-layouts::app>
