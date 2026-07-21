<x-layouts::app :title="__('Pengaturan')">
    <div class="p-2 max-w-4xl mx-auto">
        <div class="mb-6">
            <flux:heading size="xl">{{ __('Pengaturan Website') }}</flux:heading>
            <flux:text class="mt-1">{{ __('Kelola pengaturan global untuk Portal Ekonomi Desa Tejoasri') }}</flux:text>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 rounded-xl text-emerald-800 dark:text-emerald-300 text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl p-6">
            <form action="{{ route('admin.setting.update') }}" method="POST" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input 
                        name="nama_desa" 
                        :label="__('Nama Desa')" 
                        placeholder="Contoh: Tejoasri" 
                        required 
                        :value="old('nama_desa', $setting->nama_desa)" 
                    />

                    <flux:input 
                        name="email_desa" 
                        type="email" 
                        :label="__('Email Resmi Desa')" 
                        placeholder="Contoh: info@tejoasri.desa.id" 
                        required 
                        :value="old('email_desa', $setting->email_desa)" 
                    />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input 
                        name="operator_whatsapp" 
                        :label="__('Nomor WhatsApp Operator')" 
                        placeholder="Contoh: 6281234567890" 
                        required 
                        :value="old('operator_whatsapp', $setting->operator_whatsapp)" 
                    />

                    <flux:input 
                        name="alamat_desa" 
                        :label="__('Alamat Lengkap Desa')" 
                        placeholder="Contoh: Desa Tejoasri, Kec. Laren, Kab. Lamongan" 
                        required 
                        :value="old('alamat_desa', $setting->alamat_desa)" 
                    />
                </div>

                <div>
                    <flux:label>{{ __('Deskripsi Situs') }}</flux:label>
                    <textarea 
                        name="deskripsi_situs" 
                        id="deskripsi_situs"
                        rows="4"
                        class="mt-2 w-full border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 dark:bg-zinc-900 text-sm focus:outline-none focus:ring-2 focus:ring-accent"
                        placeholder="Deskripsi singkat mengenai website..."
                    >{{ old('deskripsi_situs', $setting->deskripsi_situs) }}</textarea>
                </div>

                <div>
                    <flux:label>Template Pesan WhatsApp Produk</flux:label>
                    <p class="text-xs mt-1 mb-2" style="color: var(--color-zinc-500);">
                        Gunakan placeholder berikut yang akan diganti otomatis: 
                        <code class="px-1 py-0.5 bg-zinc-100 dark:bg-zinc-800 rounded text-[11px] font-mono">{nama_usaha}</code> 
                        <code class="px-1 py-0.5 bg-zinc-100 dark:bg-zinc-800 rounded text-[11px] font-mono">{nama_produk}</code>
                    </p>
                    <textarea 
                        name="wa_template_pesan" 
                        id="wa_template_pesan"
                        rows="6"
                        class="mt-1 w-full border border-zinc-200 dark:border-zinc-700 rounded-lg p-3 dark:bg-zinc-900 text-sm focus:outline-none focus:ring-2 focus:ring-accent font-mono"
                        placeholder="{{ \App\Models\Setting::DEFAULT_WA_TEMPLATE }}"
                    >{{ old('wa_template_pesan', $setting->wa_template_pesan) }}</textarea>
                    <p class="text-xs mt-1.5" style="color: var(--color-zinc-500);">
                        Kosongkan untuk menggunakan template bawaan.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                    <flux:button variant="primary" type="submit" icon="check">
                        Simpan Perubahan
                    </flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
