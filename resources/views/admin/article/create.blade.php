<x-layouts::app :title="__('Tambah Artikel')">
    <div class="p-2 max-w-4xl mx-auto">
        <div class="flex items-center gap-4 mb-6">
            <flux:button variant="subtle" icon="arrow-left" :href="route('admin.kegiatan.index')" />
            <div>
                <flux:heading size="xl">{{ __('Tambah Artikel Baru') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Tulis berita, event, atau kegiatan ekonomi desa') }}</flux:text>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl p-6">
            <form action="{{ route('admin.kegiatan.store') }}" method="POST" enctype="multipart/form-data"
                class="flex flex-col gap-6">
                @csrf

                <flux:input name="title" :label="__('Judul Artikel')" placeholder="Contoh: Panen Raya Melon Desa Tejoasri Berjalan Sukses"
                    required :value="old('title')" />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <flux:select name="category" :label="__('Kategori')" required>
                        <flux:select.option value="kegiatan" :selected="old('category') === 'kegiatan'">Kegiatan Ekonomi</flux:select.option>
                        <flux:select.option value="berita" :selected="old('category') === 'berita'">Berita Desa</flux:select.option>
                        <flux:select.option value="event" :selected="old('category') === 'event'">Event Ekonomi</flux:select.option>
                    </flux:select>

                    <flux:input name="event_date" type="date" :label="__('Tanggal Event (Opsional)')"
                        :value="old('event_date')" />

                    <flux:select name="status" :label="__('Status Publikasi')" required>
                        <flux:select.option value="draft" :selected="old('status') === 'draft'">Draft (Arsip)</flux:select.option>
                        <flux:select.option value="published" :selected="old('status') === 'published'">Published (Tampil)</flux:select.option>
                    </flux:select>
                </div>

                <div>
                    <flux:label>{{ __('Isi Konten Artikel') }}</flux:label>
                    <textarea name="content" id="content_editor"
                        class="mt-2 w-full border-zinc-200 dark:border-zinc-700 rounded-lg dark:bg-zinc-900 text-sm">{!! old('content') !!}</textarea>
                </div>

                <div>
                    <flux:label>{{ __('Foto Dokumentasi / Galeri') }}</flux:label>
                    <input type="file" name="images[]" multiple accept="image/*" class="mt-2 block w-full text-sm text-zinc-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-md file:border-0
                        file:text-sm file:font-semibold
                        file:bg-zinc-100 file:text-zinc-700
                        hover:file:bg-zinc-200
                        dark:file:bg-zinc-800 dark:file:text-zinc-300 dark:hover:file:bg-zinc-700
                    " />
                    <flux:text class="mt-1 text-xs">
                        {{ __('Bisa memilih lebih dari 1 foto. Format: JPG, PNG, WEBP. Maks: 7MB per foto.') }}</flux:text>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                    <flux:button variant="subtle" :href="route('admin.kegiatan.index')">{{ __('Batal') }}</flux:button>
                    <flux:button variant="primary" type="submit" icon="check">{{ __('Simpan Artikel') }}</flux:button>
                </div>
            </form>
        </div>
    </div>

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
