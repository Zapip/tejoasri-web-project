<x-layouts::app :title="__('Edit Operator')">
    <div class="p-6 max-w-2xl mx-auto">
        <div class="flex items-center gap-4 mb-6">
            <flux:button variant="subtle" icon="arrow-left" :href="route('admin.user.index')" />
            <div>
                <flux:heading size="xl">{{ __('Edit Akun Operator') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Perbarui informasi akun operator atau ubah password') }}</flux:text>
            </div>
        </div>

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl p-6">
            <form action="{{ route('admin.user.update', $user) }}" method="POST" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <flux:input 
                    name="name" 
                    :label="__('Nama Lengkap')" 
                    placeholder="Contoh: Ahmad Fauzi" 
                    required 
                    :value="old('name', $user->name)" 
                />

                <flux:input 
                    name="email" 
                    type="email" 
                    :label="__('Alamat Email')" 
                    placeholder="Contoh: ahmad@tejoasri.desa.id" 
                    required 
                    :value="old('email', $user->email)" 
                />

                <div class="border-t border-zinc-100 dark:border-zinc-800 pt-6">
                    <flux:heading size="md" class="mb-1">{{ __('Ubah Password (Opsional)') }}</flux:heading>
                    <flux:text size="sm" class="mb-4">{{ __('Kosongkan bagian ini jika Anda tidak ingin mengganti password.') }}</flux:text>

                    <div class="flex flex-col gap-6">
                        <flux:input 
                            name="password" 
                            type="password" 
                            :label="__('Password Baru')" 
                            placeholder="Minimal 8 karakter" 
                        />

                        <flux:input 
                            name="password_confirmation" 
                            type="password" 
                            :label="__('Konfirmasi Password Baru')" 
                            placeholder="Masukkan kembali password baru" 
                        />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-700">
                    <flux:button variant="subtle" :href="route('admin.user.index')">{{ __('Batal') }}</flux:button>
                    <flux:button variant="primary" type="submit" icon="check">{{ __('Simpan Perubahan') }}</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
