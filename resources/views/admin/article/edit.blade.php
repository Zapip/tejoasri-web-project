<x-layouts::app :title="__('Edit Artikel')">
    <div class="p-6 max-w-4xl mx-auto">
        <div class="flex items-center gap-4 mb-6">
            <flux:button variant="subtle" icon="arrow-left" :href="route('admin.kegiatan.index')" />
            <div>
                <flux:heading size="xl">{{ __('Edit Artikel') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Perbarui berita, event, atau kegiatan ekonomi desa') }}</flux:text>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl p-6">
            <form action="{{ route('admin.kegiatan.update', $kegiatan) }}" method="POST" enctype="multipart/form-data"
                class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <flux:input name="title" :label="__('Judul Artikel')" placeholder="Contoh: Panen Raya Melon Desa Tejoasri Berjalan Sukses"
                    required :value="old('title', $kegiatan->title)" />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <flux:select name="category" :label="__('Kategori')" required>
                        <flux:select.option value="kegiatan" :selected="old('category', $kegiatan->category) === 'kegiatan'">Kegiatan Ekonomi</flux:select.option>
                        <flux:select.option value="berita" :selected="old('category', $kegiatan->category) === 'berita'">Berita Desa</flux:select.option>
                        <flux:select.option value="event" :selected="old('category', $kegiatan->category) === 'event'">Event Ekonomi</flux:select.option>
                    </flux:select>

                    <flux:input name="event_date" type="date" :label="__('Tanggal Event (Opsional)')"
                        :value="old('event_date', $kegiatan->event_date ? $kegiatan->event_date->format('Y-m-d') : '')" />

                    <flux:select name="status" :label="__('Status Publikasi')" required>
                        <flux:select.option value="draft" :selected="old('status', $kegiatan->status) === 'draft'">Draft (Arsip)</flux:select.option>
                        <flux:select.option value="published" :selected="old('status', $kegiatan->status) === 'published'">Published (Tampil)</flux:select.option>
                    </flux:select>
                </div>

                <div>
                    <flux:label>{{ __('Isi Konten Artikel') }}</flux:label>
                    <textarea name="content" id="content_editor"
                        class="mt-2 w-full border-zinc-200 dark:border-zinc-700 rounded-lg dark:bg-zinc-900 text-sm">{!! old('content', $kegiatan->content) !!}</textarea>
                </div>

                {{-- Kelola Foto Gallery yang Sudah Ada --}}
                @if($kegiatan->gallery->isNotEmpty())
                    <div>
                        <flux:label>{{ __('Foto Dokumentasi Saat Ini') }}</flux:label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-4 mt-2">
                            @foreach($kegiatan->gallery as $media)
                                <div class="relative group rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700 aspect-square bg-zinc-50 dark:bg-zinc-800">
                                    <img src="{{ Storage::url($media->file_path) }}" alt="Galeri" class="w-full h-full object-cover">
                                    
                                    {{-- Delete Button Overlay --}}
                                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <flux:modal.trigger name="delete-media-{{ $media->id }}">
                                            <flux:button size="sm" variant="danger" icon="trash">{{ __('Hapus') }}</flux:button>
                                        </flux:modal.trigger>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <flux:label>{{ __('Tambah Foto Baru') }}</flux:label>
                    <input type="file" name="images[]" multiple accept="image/*" class="mt-2 block w-full text-sm text-zinc-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-md file:border-0
                        file:text-sm file:font-semibold
                        file:bg-zinc-100 file:text-zinc-700
                        hover:file:bg-zinc-200
                        dark:file:bg-zinc-800 dark:file:text-zinc-300 dark:hover:file:bg-zinc-700
                    " />
                    <flux:text class="mt-1 text-xs">
                        {{ __('Foto lama tidak akan terhapus jika Anda mengunggah foto baru dari sini.') }}</flux:text>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                    <flux:button variant="subtle" :href="route('admin.kegiatan.index')">{{ __('Batal') }}</flux:button>
                    <flux:button variant="primary" type="submit" icon="check">{{ __('Simpan Perubahan') }}</flux:button>
                </div>
            </form>
        </div>
    </div>

    {{-- Render Modals di Luar Form --}}
    @foreach($kegiatan->gallery as $media)
        <flux:modal name="delete-media-{{ $media->id }}" class="md:w-96">
            <form action="{{ route('admin.media.destroy', $media) }}" method="POST" class="space-y-6 text-left">
                @csrf
                @method('DELETE')
                
                <div>
                    <flux:heading size="lg">Hapus Foto</flux:heading>
                    <flux:text class="mt-4">
                        Apakah Anda yakin ingin menghapus foto ini secara permanen dari galeri dokumentasi artikel?
                    </flux:text>
                </div>

                <div class="flex gap-2">
                    <flux:spacer />
                    
                    <flux:modal.close>
                        <flux:button variant="ghost">Batal</flux:button>
                    </flux:modal.close>

                    <flux:button type="submit" variant="danger">Hapus Foto</flux:button>
                </div>
            </form>
        </flux:modal>
    @endforeach

    @push('scripts')
        <script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
        <script>
            ClassicEditor
                .create(document.querySelector('#content_editor'), {
                    toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo']
                })
                .catch(error => {
                    console.error(error);
                });
        </script>
    @endpush
</x-layouts::app>
