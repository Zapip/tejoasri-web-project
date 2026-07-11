<x-layouts::app :title="__('Edit Produk')">
    <div class="p-6 max-w-4xl mx-auto">
        <div class="flex items-center gap-4 mb-6">
            <flux:button variant="subtle" icon="arrow-left" :href="route('admin.usaha.produk.index', $usaha)" />
            <div>
                <flux:heading size="xl">{{ __('Edit Produk') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Perbarui informasi produk') }}</flux:text>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl p-6">
            <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input name="nama_produk" :label="__('Nama Produk')" required :value="old('nama_produk', $produk->nama_produk)" />
                    <flux:input name="harga" type="number" :label="__('Harga (Opsional)')" :value="old('harga', $produk->harga ? (int) $produk->harga : '')" />
                </div>

                <flux:textarea name="deskripsi" :label="__('Deskripsi Produk')" rows="4" :value="old('deskripsi', $produk->deskripsi)" />

                <flux:switch name="is_available" :label="__('Status Tersedia')" :checked="old('is_available', $produk->is_available)" />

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
                    <flux:button variant="subtle" :href="route('admin.usaha.produk.index', $usaha)">{{ __('Batal') }}</flux:button>
                    <flux:button variant="primary" type="submit" icon="check">{{ __('Simpan Perubahan') }}</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
