<x-layouts::app :title="__('Daftar Produk')">
    <div class="p-6">
        <div class="flex items-center gap-4 mb-6">
            <flux:button variant="subtle" icon="arrow-left" :href="route('admin.usaha.index')" />
            <div>
                <flux:heading size="xl">{{ __('Produk - ' . $usaha->nama_usaha) }}</flux:heading>
                <flux:text class="mt-1">{{ __('Kelola daftar produk untuk usaha ini') }}</flux:text>
            </div>
            <div class="ml-auto">
                <flux:button variant="primary" :href="route('admin.usaha.produk.create', $usaha)" icon="plus">
                    {{ __('Tambah Produk') }}
                </flux:button>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 font-medium border-b border-zinc-200 dark:border-zinc-700">
                        <tr>
                            <th class="px-6 py-3">Nama Produk</th>
                            <th class="px-6 py-3">Harga</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($produks as $produk)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                                    {{ $produk->nama_produk }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $produk->harga ? 'Rp ' . number_format($produk->harga, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="badge {{ $produk->is_available ? 'badge-success' : 'badge-danger' }}">
                                        {{ $produk->is_available ? 'TERSEDIA' : 'KOSONG' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <flux:button size="sm" variant="subtle" icon="pencil-square" :href="route('admin.produk.edit', $produk)">Edit</flux:button>
                                        
                                        <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <flux:button size="sm" variant="danger" icon="trash" type="submit">Hapus</flux:button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-zinc-500 dark:text-zinc-400">
                                    Belum ada produk untuk usaha ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($produks->hasPages())
                <div class="px-6 py-4 border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50">
                    {{ $produks->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>
