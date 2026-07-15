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
        
        {{-- Filter & Search Form --}}
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl p-4 mb-6">
            <form action="{{ route('admin.usaha.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end md:items-center">
                <div class="flex-1 w-full">
                    <flux:input name="q" placeholder="{{ __('Cari nama usaha, pengelola, alamat...') }}" 
                        icon="magnifying-glass" :value="request('q')" />
                </div>
                
                <div class="w-full md:w-48">
                    <flux:select name="category" placeholder="{{ __('Semua Kategori') }}">
                        <flux:select.option value="">{{ __('Semua Kategori') }}</flux:select.option>
                        <flux:select.option value="bumdes" :selected="request('category') === 'bumdes'">BUMDes</flux:select.option>
                        <flux:select.option value="umkm" :selected="request('category') === 'umkm'">UMKM</flux:select.option>
                        <flux:select.option value="keramba_individu" :selected="request('category') === 'keramba_individu'">Keramba Perorangan</flux:select.option>
                        <flux:select.option value="keramba_desa" :selected="request('category') === 'keramba_desa'">Keramba Desa</flux:select.option>
                    </flux:select>
                </div>

                <div class="flex gap-2 w-full md:w-auto">
                    <flux:button type="submit" variant="filled" class="flex-1 md:flex-initial">{{ __('Filter') }}</flux:button>
                    @if(request()->anyFilled(['q', 'category']))
                        <flux:button :href="route('admin.usaha.index')" variant="subtle">{{ __('Reset') }}</flux:button>
                    @endif
                </div>
            </form>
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
                                    @if($usaha->kategori === 'bumdes')
                                        <span class="badge badge-bumdes">BUMDes</span>
                                    @elseif($usaha->kategori === 'umkm')
                                        <span class="badge badge-umkm">UMKM</span>
                                    @elseif($usaha->kategori === 'keramba_individu')
                                        <span class="badge badge-keramba-individu">Keramba Perorangan</span>
                                    @elseif($usaha->kategori === 'keramba_desa')
                                        <span class="badge badge-keramba-desa">Keramba Desa</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-zinc-500 dark:text-zinc-400">
                                    {{ $usaha->pengelola ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <flux:button size="sm" variant="subtle" icon="building-storefront" :href="route('admin.usaha.produk.index', $usaha)">Produk</flux:button>
                                        <flux:button size="sm" variant="subtle" icon="pencil-square" :href="route('admin.usaha.edit', $usaha)">Edit</flux:button>
                                        <flux:modal.trigger name="delete-usaha-{{ $usaha->id }}">
                                            <flux:button size="sm" variant="danger" icon="trash">Hapus</flux:button>
                                        </flux:modal.trigger>

                                        <flux:modal name="delete-usaha-{{ $usaha->id }}" class="md:w-96">
                                            <form action="{{ route('admin.usaha.destroy', $usaha) }}" method="POST" class="space-y-6 text-left">
                                                @csrf
                                                @method('DELETE')
                                                
                                                <div>
                                                    <flux:heading size="lg">Konfirmasi Hapus</flux:heading>
                                                    <flux:text class="mt-4">
                                                        Apakah Anda yakin ingin menghapus usaha ini? Semua produk di dalamnya juga akan terhapus secara permanen.
                                                    </flux:text>
                                                </div>

                                                <div class="flex gap-2">
                                                    <flux:spacer />
                                                    
                                                    <flux:modal.close>
                                                        <flux:button variant="ghost">Batal</flux:button>
                                                    </flux:modal.close>

                                                    <flux:button type="submit" variant="danger">Hapus Usaha</flux:button>
                                                </div>
                                            </form>
                                        </flux:modal>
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
