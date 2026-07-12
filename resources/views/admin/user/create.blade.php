<x-layouts::app :title="__('Tambah Operator')">
    <div class="p-6 max-w-2xl mx-auto">
        <div class="flex items-center gap-4 mb-6">
            <flux:button variant="subtle" icon="arrow-left" :href="route('admin.user.index')" />
            <div>
                <flux:heading size="xl">{{ __('Tambah Operator Baru') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Buat akun operator baru untuk membantu mengelola Portal Ekonomi Desa') }}</flux:text>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl p-6">
            <form action="{{ route('admin.user.store') }}" method="POST" class="flex flex-col gap-6">
                @csrf

                <flux:input 
                    name="name" 
                    :label="__('Nama Lengkap')" 
                    placeholder="Contoh: Ahmad Fauzi" 
                    required 
                    :value="old('name')" 
                />

                <flux:input 
                    name="email" 
                    type="email" 
                    :label="__('Alamat Email')" 
                    placeholder="Contoh: ahmad@tejoasri.desa.id" 
                    required 
                    :value="old('email')" 
                />

                <flux:input 
                    name="password" 
                    type="password" 
                    :label="__('Password')" 
                    placeholder="Minimal 8 karakter" 
                    required 
                />

                <flux:input 
                    name="password_confirmation" 
                    type="password" 
                    :label="__('Konfirmasi Password')" 
                    placeholder="Masukkan kembali password" 
                    required 
                />

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                    <flux:button variant="subtle" :href="route('admin.user.index')">{{ __('Batal') }}</flux:button>
                    <flux:button variant="primary" type="submit" icon="check">{{ __('Simpan Operator') }}</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
