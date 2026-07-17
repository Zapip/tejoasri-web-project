<x-layouts::app :title="__('Manajemen Slide Hero')">
    <div class="p-2">
        <div class="flex items-center justify-between mb-6">
            <div>
                <flux:heading size="xl">{{ __('Slide Hero Halaman Utama') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Kelola gambar, judul, dan tombol slider yang muncul di halaman utama website') }}</flux:text>
            </div>
            <flux:button variant="primary" :href="route('admin.slider.create')" icon="plus">
                {{ __('Tambah Slide') }}
            </flux:button>
        </div>

        @if (session('status'))
            <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 rounded-xl text-emerald-800 dark:text-emerald-300 text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 font-medium border-b border-zinc-200 dark:border-zinc-700">
                        <tr>
                            <th class="px-6 py-3 w-32">{{ __('Gambar') }}</th>
                            <th class="px-6 py-3">{{ __('Info Slide') }}</th>
                            <th class="px-6 py-3 w-24 text-center">{{ __('Urutan') }}</th>
                            <th class="px-6 py-3 w-32 text-center">{{ __('Status') }}</th>
                            <th class="px-6 py-3 text-right w-40">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($sliders as $slider)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($slider->primaryImage)
                                        <img src="{{ Storage::url($slider->primaryImage->file_path) }}" 
                                             class="w-24 h-14 object-cover rounded-lg border border-zinc-200 dark:border-zinc-700 shadow-xs" 
                                             alt="Preview">
                                    @else
                                        <div class="w-24 h-14 bg-zinc-100 dark:bg-zinc-800 rounded-lg flex items-center justify-center border border-zinc-200 dark:border-zinc-700 text-zinc-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                                            </svg>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-zinc-900 dark:text-zinc-100 leading-tight">
                                        {{ $slider->title }}
                                    </div>
                                    <div class="text-xs text-zinc-400 mt-1 uppercase tracking-wider font-semibold">
                                        {{ $slider->label }}
                                    </div>
                                    @if ($slider->description)
                                        <div class="text-xs text-zinc-500 dark:text-zinc-400 mt-1.5 line-clamp-1 max-w-[50ch]">
                                            {{ $slider->description }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center text-zinc-600 dark:text-zinc-300 font-medium">
                                    {{ $slider->sort_order }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($slider->is_active)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            {{ __('Aktif') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 border border-zinc-200 dark:border-zinc-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-zinc-400"></span>
                                            {{ __('Nonaktif') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2" x-data="{}">
                                        <flux:button size="sm" variant="ghost" icon="pencil" :href="route('admin.slider.edit', $slider->id)"></flux:button>
                                        
                                        <flux:modal.trigger :name="'delete-slider-' . $slider->id">
                                            <flux:button size="sm" variant="ghost" icon="trash" class="text-rose-500 hover:text-rose-600 dark:hover:text-rose-400"></flux:button>
                                        </flux:modal.trigger>

                                        <flux:modal :name="'delete-slider-' . $slider->id" class="min-w-88 text-left">
                                            <form method="POST" action="{{ route('admin.slider.destroy', $slider->id) }}" class="space-y-6">
                                                @csrf
                                                @method('DELETE')
                                                <div>
                                                    <flux:heading size="lg">{{ __('Hapus Slide Hero?') }}</flux:heading>
                                                    <flux:text class="mt-2">{{ __('Tindakan ini tidak dapat dibatalkan. Slide ini beserta gambarnya akan dihapus permanen.') }}</flux:text>
                                                </div>
                                                <div class="flex gap-2 justify-end">
                                                    <flux:modal.close>
                                                        <flux:button variant="ghost">{{ __('Batal') }}</flux:button>
                                                    </flux:modal.close>
                                                    <flux:button type="submit" variant="danger">{{ __('Hapus') }}</flux:button>
                                                </div>
                                            </form>
                                        </flux:modal>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-zinc-500 dark:text-zinc-400">
                                    {{ __('Belum ada slide hero yang ditambahkan.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($sliders->hasPages())
                <div class="p-6 border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/40">
                    {{ $sliders->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>
