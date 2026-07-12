<x-layouts::app :title="__('Kegiatan Ekonomi')">
    <div class="p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <flux:heading size="xl">{{ __('Kegiatan Ekonomi & Berita') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Kelola artikel, berita, dan event ekonomi desa') }}</flux:text>
            </div>
            <flux:button variant="primary" :href="route('admin.kegiatan.create')" icon="plus">
                {{ __('Tambah Artikel') }}
            </flux:button>
        </div>

        {{-- Filter & Search Form --}}
        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl p-4 mb-6">
            <form action="{{ route('admin.kegiatan.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end md:items-center">
                <div class="flex-1 w-full">
                    <flux:input name="q" placeholder="{{ __('Cari judul atau isi konten...') }}" 
                        icon="magnifying-glass" :value="request('q')" />
                </div>
                
                <div class="w-full md:w-48">
                    <flux:select name="category" placeholder="{{ __('Semua Kategori') }}">
                        <flux:select.option value="">{{ __('Semua Kategori') }}</flux:select.option>
                        <flux:select.option value="berita" :selected="request('category') === 'berita'">Berita</flux:select.option>
                        <flux:select.option value="event" :selected="request('category') === 'event'">Event</flux:select.option>
                        <flux:select.option value="kegiatan" :selected="request('category') === 'kegiatan'">Kegiatan Ekonomi</flux:select.option>
                    </flux:select>
                </div>

                <div class="flex gap-2 w-full md:w-auto">
                    <flux:button type="submit" variant="filled" class="flex-1 md:flex-initial">{{ __('Filter') }}</flux:button>
                    @if(request()->anyFilled(['q', 'category']))
                        <flux:button :href="route('admin.kegiatan.index')" variant="subtle">{{ __('Reset') }}</flux:button>
                    @endif
                </div>
            </form>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 font-medium border-b border-zinc-200 dark:border-zinc-700">
                        <tr>
                            <th class="px-6 py-3">Judul</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Tanggal Event</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($articles as $article)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100 max-w-xs md:max-w-md truncate">
                                    {{ $article->title }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="badge {{ $article->category === 'berita' ? 'badge-umkm' : ($article->category === 'event' ? 'badge-bumdes' : 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300') }}">
                                        @if($article->category === 'kegiatan')
                                            Kegiatan
                                        @else
                                            {{ ucfirst($article->category) }}
                                        @endif
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-zinc-500 dark:text-zinc-400">
                                    {{ $article->event_date ? $article->event_date->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="badge {{ $article->status === 'published' ? 'badge-success' : 'badge-danger' }}">
                                        {{ strtoupper($article->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <flux:button size="sm" variant="subtle" icon="pencil-square" :href="route('admin.kegiatan.edit', $article)">Edit</flux:button>
                                        
                                        <flux:modal.trigger name="delete-article-{{ $article->id }}">
                                            <flux:button size="sm" variant="danger" icon="trash">Hapus</flux:button>
                                        </flux:modal.trigger>

                                        <flux:modal name="delete-article-{{ $article->id }}" class="md:w-96">
                                            <form action="{{ route('admin.kegiatan.destroy', $article) }}" method="POST" class="space-y-6 text-left">
                                                @csrf
                                                @method('DELETE')
                                                
                                                <div>
                                                    <flux:heading size="lg">Konfirmasi Hapus</flux:heading>
                                                    <flux:text class="mt-4">
                                                        Apakah Anda yakin ingin menghapus artikel "{{ $article->title }}" ini? Tindakan ini tidak dapat dibatalkan.
                                                    </flux:text>
                                                </div>

                                                <div class="flex gap-2">
                                                    <flux:spacer />
                                                    
                                                    <flux:modal.close>
                                                        <flux:button variant="ghost">Batal</flux:button>
                                                    </flux:modal.close>

                                                    <flux:button type="submit" variant="danger">Hapus Artikel</flux:button>
                                                </div>
                                            </form>
                                        </flux:modal>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-zinc-500 dark:text-zinc-400">
                                    Belum ada artikel kegiatan ekonomi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($articles->hasPages())
                <div class="px-6 py-4 border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>
