<x-layouts::app :title="__('Tambah Usaha')">
    <div class="p-6 max-w-4xl mx-auto">
        <div class="flex items-center gap-4 mb-6">
            <flux:button variant="subtle" icon="arrow-left" :href="route('admin.usaha.index')" />
            <div>
                <flux:heading size="xl">{{ __('Tambah Usaha Baru') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Masukkan detail informasi usaha BUMDes atau UMKM') }}</flux:text>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl p-6">
            <form action="{{ route('admin.usaha.store') }}" method="POST" enctype="multipart/form-data"
                class="flex flex-col gap-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input name="nama_usaha" :label="__('Nama Usaha')" placeholder="Contoh: Kripik Tempe Makmur"
                        required :value="old('nama_usaha')" class="md:col-span-2" />

                    <flux:select name="kategori" :label="__('Kategori')" required>
                        <flux:select.option value="umkm" :selected="old('kategori') === 'umkm'">UMKM (Warga)</flux:select.option>
                        <flux:select.option value="bumdes" :selected="old('kategori') === 'bumdes'">BUMDes (Desa)</flux:select.option>
                        <flux:select.option value="keramba_individu" :selected="old('kategori') === 'keramba_individu'">Petani Keramba (Perorangan)</flux:select.option>
                        <flux:select.option value="keramba_desa" :selected="old('kategori') === 'keramba_desa'">Petani Keramba Desa (Bumdes)</flux:select.option>
                    </flux:select>

                    <flux:select name="dusun" :label="__('Dusun (Opsional)')">
                        <flux:select.option value="">-- Pilih Dusun --</flux:select.option>
                        <flux:select.option value="pilang" :selected="old('dusun') === 'pilang'">Pilang</flux:select.option>
                        <flux:select.option value="tejo" :selected="old('dusun') === 'tejo'">Tejo</flux:select.option>
                        <flux:select.option value="rengin" :selected="old('dusun') === 'rengin'">Rengin</flux:select.option>
                        <flux:select.option value="bungkawak" :selected="old('dusun') === 'bungkawak'">Bungkawak</flux:select.option>
                    </flux:select>
                </div>

                <div>
                    <flux:label>{{ __('Deskripsi Usaha') }}</flux:label>
                    <textarea name="deskripsi" id="deskripsi"
                        class="mt-2 w-full border-zinc-200 dark:border-zinc-700 rounded-lg dark:bg-zinc-900 text-sm">{!! old('deskripsi') !!}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input name="pengelola" :label="__('Nama Pengelola / Pemilik')" placeholder="Contoh: Bpk. Budi"
                        :value="old('pengelola')" required />
                    <flux:input name="kontak_wa" :label="__('Kontak WhatsApp')" placeholder="Contoh: 081234567890" type="number"
                        :value="old('kontak_wa')" required />
                </div>

                <flux:input name="alamat" :label="__('Alamat Lengkap')" placeholder="Contoh: Dusun Krajan RT 01 RW 02"
                    :value="old('alamat')" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input name="map_url" :label="__('Link Google Maps (Opsional)')"
                        placeholder="https://maps.google.com/..." type="url" :value="old('map_url')" />

                    <flux:input name="toko_online_url" :label="__('Link Toko Online (Opsional)')"
                        placeholder="Contoh: https://shopee.co.id/..." type="url" :value="old('toko_online_url')" />
                </div>

                <div>
                    <flux:label>{{ __('Foto Usaha / Produk Andalan') }}</flux:label>
                    <input type="file" name="images[]" multiple accept="image/*" class="mt-2 block w-full text-sm text-zinc-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-md file:border-0
                        file:text-sm file:font-semibold
                        file:bg-zinc-100 file:text-zinc-700
                        hover:file:bg-zinc-200
                        dark:file:bg-zinc-800 dark:file:text-zinc-300 dark:hover:file:bg-zinc-700
                    " />
                    <flux:text class="mt-1 text-xs">
                        {{ __('Bisa memilih lebih dari 1 foto. Format: JPG, PNG, WEBP. Maks: 7MB.') }}</flux:text>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                    <flux:button variant="subtle" :href="route('admin.usaha.index')">{{ __('Batal') }}</flux:button>
                    <flux:button variant="primary" type="submit" icon="check">{{ __('Simpan Usaha') }}</flux:button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
        <script>
            ClassicEditor
                .create(document.querySelector('#deskripsi'), {
                    toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', '|', 'undo', 'redo']
                })
                .catch(error => {
                    console.error(error);
                });
        </script>
    @endpush
</x-layouts::app>