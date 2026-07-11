<x-layouts::app :title="__('Edit Usaha')">
    <div class="p-6 max-w-4xl mx-auto">
        <div class="flex items-center gap-4 mb-6">
            <flux:button variant="subtle" icon="arrow-left" :href="route('admin.usaha.index')" />
            <div>
                <flux:heading size="xl">{{ __('Edit Usaha') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Perbarui detail informasi usaha') }}</flux:text>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl p-6">
            <form action="{{ route('admin.usaha.update', $usaha) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input name="nama_usaha" :label="__('Nama Usaha')" required :value="old('nama_usaha', $usaha->nama_usaha)" />
                    
                    <flux:select name="kategori" :label="__('Kategori')" required>
                        <flux:select.option value="umkm" :selected="old('kategori', $usaha->kategori) === 'umkm'">UMKM (Warga)</flux:select.option>
                        <flux:select.option value="bumdes" :selected="old('kategori', $usaha->kategori) === 'bumdes'">BUMDes (Desa)</flux:select.option>
                    </flux:select>
                </div>

                <flux:textarea name="deskripsi" :label="__('Deskripsi Usaha')" rows="4" :value="old('deskripsi', $usaha->deskripsi)" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input name="pengelola" :label="__('Nama Pengelola / Pemilik')" :value="old('pengelola', $usaha->pengelola)" />
                    <flux:input name="kontak_wa" :label="__('Kontak WhatsApp')" :value="old('kontak_wa', $usaha->kontak_wa)" />
                </div>

                <flux:input name="alamat" :label="__('Alamat Lengkap')" :value="old('alamat', $usaha->alamat)" />
                
                <flux:input name="map_url" :label="__('Link Google Maps (Opsional)')" type="url" :value="old('map_url', $usaha->map_url)" />

                <div>
                    <flux:label>{{ __('Tambah Foto Baru') }}</flux:label>
                    <input type="file" name="images[]" multiple accept="image/*" class="mt-2 block w-full text-sm text-zinc-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-md file:border-0
                        file:text-sm file:font-semibold
                        file:bg-zinc-100 file:text-zinc-700
                        hover:file:bg-zinc-200
                        dark:file:bg-zinc-800 dark:file:text-zinc-300 dark:hover:file:bg-zinc-700
                    "/>
                    <flux:text class="mt-1 text-xs">{{ __('Foto lama tidak akan terhapus jika Anda mengunggah foto baru dari sini.') }}</flux:text>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                    <flux:button variant="subtle" :href="route('admin.usaha.index')">{{ __('Batal') }}</flux:button>
                    <flux:button variant="primary" type="submit" icon="check">{{ __('Simpan Perubahan') }}</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
