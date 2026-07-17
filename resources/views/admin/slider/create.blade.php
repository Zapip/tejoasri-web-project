<x-layouts::app :title="__('Tambah Slide Hero')">
    <div class="p-6 max-w-4xl mx-auto">
        <div class="flex items-center gap-4 mb-6">
            <flux:button variant="subtle" icon="arrow-left" :href="route('admin.slider.index')" />
            <div>
                <flux:heading size="xl">{{ __('Tambah Slide Hero Baru') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Masukkan detail teks, link tombol, dan unggah gambar latar belakang slide') }}</flux:text>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl p-6">
            @if ($errors->any())
                <div class="mb-6 p-4 bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-800 dark:text-rose-300 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input name="label" :label="__('Label Kecil (Eyebrow)')" placeholder="Contoh: Inovasi Pertanian" required :value="old('label')" />
                    <flux:input name="title" :label="__('Judul Utama Slide')" placeholder="Contoh: Greenhouse Hidroponik..." required :value="old('title')" />
                </div>

                <flux:textarea 
                    name="description" 
                    :label="__('Deskripsi Slide')" 
                    rows="3"
                    placeholder="Masukkan deskripsi singkat yang menggambarkan slide hero ini..." 
                    required
                >{{ old('description') }}</flux:textarea>

                <div class="border-t border-zinc-100 dark:border-zinc-800 pt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <flux:heading size="lg" class="mb-2">{{ __('Tombol Utama (Kiri)') }}</flux:heading>
                        <flux:text class="mb-4" size="sm">{{ __('Label tombol untuk mengarah ke katalog usaha (/usaha).') }}</flux:text>
                        <div class="space-y-4">
                            <flux:input name="button_primary_label" :label="__('Nama Tombol Utama')" placeholder="Contoh: Jelajahi Direktori Usaha" :value="old('button_primary_label')" />
                            <flux:input name="button_primary_url" :label="__('Link Tombol Utama (Terkunci)')" placeholder="Contoh: /usaha" :value="old('button_primary_url', '/usaha')"disabled />
                        </div>
                    </div>

                    <div>
                        <flux:heading size="lg" class="mb-2">{{ __('Tombol Kedua (Tengah)') }}</flux:heading>
                        <flux:text class="mb-4" size="sm">{{ __('Label tombol untuk mengarah ke katalog produk (/produk).') }}</flux:text>
                        <div class="space-y-4">
                            <flux:input name="button_product_label" :label="__('Nama Tombol Kedua')" placeholder="Contoh: Lihat Produk Unggulan" :value="old('button_product_label')" />
                            <flux:input :label="__('Link Tombol Kedua (Terkunci)')" value="/produk" disabled class="opacity-70" />
                        </div>
                    </div>

                    <div>
                        <flux:heading size="lg" class="mb-2">{{ __('Tombol Ketiga (Kanan)') }}</flux:heading>
                        <flux:text class="mb-4" size="sm">{{ __('Label tombol untuk mengarah ke kegiatan (/kegiatan).') }}</flux:text>
                        <div class="space-y-4">
                            <flux:input name="button_secondary_label" :label="__('Nama Tombol Ketiga')" placeholder="Contoh: Berita Kegiatan" :value="old('button_secondary_label')" />
                            <flux:input name="button_secondary_url" :label="__('Link Tombol Ketiga (Terkunci)')" placeholder="Contoh: /kegiatan" :value="old('button_secondary_url', '/kegiatan')" disabled />
                        </div>
                    </div>
                </div>

                <div class="border-t border-zinc-100 dark:border-zinc-800 pt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <flux:input name="sort_order" type="number" :label="__('Urutan Tampilan')" placeholder="Contoh: 1" :value="old('sort_order', 1)" required />
                        <flux:text class="mt-1" size="sm">{{ __('Urutan tampilan slide (angka lebih kecil muncul lebih dahulu)') }}</flux:text>
                    </div>

                    <div class="flex items-center mt-6">
                        <flux:checkbox name="is_active" :label="__('Aktifkan slide ini langsung di halaman utama')" checked />
                    </div>
                </div>

                <div class="border-t border-zinc-100 dark:border-zinc-800 pt-6">
                    <flux:label>{{ __('Gambar Latar Belakang Slide') }}</flux:label>
                    <flux:text size="sm" class="mb-2">{{ __('Rekomendasi ukuran rasio 16:9 atau resolusi minimal 1920x1080. Format: JPG, PNG, WEBP. Maks: 7MB.') }}</flux:text>
                    <input type="file" name="image" accept="image/*" class="mt-2 block w-full text-sm text-zinc-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-md file:border-0
                        file:text-sm file:font-semibold
                        file:bg-zinc-100 file:text-zinc-700
                        hover:file:bg-zinc-200
                        dark:file:bg-zinc-800 dark:file:text-zinc-300 dark:hover:file:bg-zinc-700
                        cursor-pointer" required>
                </div>

                <div class="flex gap-2 justify-end border-t border-zinc-100 dark:border-zinc-800 pt-6">
                    <flux:button type="submit" variant="primary" class="w-full md:w-auto">{{ __('Simpan Slide') }}</flux:button>
                    <flux:button :href="route('admin.slider.index')" variant="ghost" class="w-full md:w-auto">{{ __('Batal') }}</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
