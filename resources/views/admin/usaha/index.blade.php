<x-layouts::app :title="__('Daftar Usaha')">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <flux:heading size="xl">{{ __('Daftar Usaha') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Kelola unit usaha BUMDes dan UMKM') }}</flux:text>
            </div>
            <flux:button variant="primary" :href="route('admin.usaha.create')" icon="plus">
                {{ __('Tambah Usaha') }}
            </flux:button>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 font-medium border-b border-zinc-200 dark:border-zinc-700">
                        <tr>
                            <th class="px-6 py-3">Nama Usaha</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Pengelola</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($usahas as $usaha)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                                    {{ $usaha->nama_usaha }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="badge {{ $usaha->kategori === 'bumdes' ? 'badge-bumdes' : 'badge-umkm' }}">
                                        {{ strtoupper($usaha->kategori) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-zinc-500 dark:text-zinc-400">
                                    {{ $usaha->pengelola ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <flux:button size="sm" variant="subtle" icon="building-storefront" :href="route('admin.usaha.produk.index', $usaha)">Produk</flux:button>
                                        <flux:button size="sm" variant="subtle" icon="pencil-square" :href="route('admin.usaha.edit', $usaha)">Edit</flux:button>
                                        
                                        <form action="{{ route('admin.usaha.destroy', $usaha) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus usaha ini? Semua produk di dalamnya juga akan terhapus.');" class="inline-block">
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
                                    Belum ada data usaha.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($usahas->hasPages())
                <div class="px-6 py-4 border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50">
                    {{ $usahas->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>
