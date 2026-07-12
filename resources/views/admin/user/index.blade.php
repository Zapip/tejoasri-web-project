<x-layouts::app :title="__('Manajemen Operator')">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <flux:heading size="xl">{{ __('Manajemen Operator') }}</flux:heading>
                <flux:text class="mt-1">{{ __('Kelola akun operator untuk mengelola konten portal desa') }}</flux:text>
            </div>
            <flux:button variant="primary" :href="route('admin.user.create')" icon="plus">
                {{ __('Tambah Operator') }}
            </flux:button>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 rounded-xl text-emerald-800 dark:text-emerald-300 text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800 rounded-xl text-rose-800 dark:text-rose-300 text-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 font-medium border-b border-zinc-200 dark:border-zinc-700">
                        <tr>
                            <th class="px-6 py-3">{{ __('Nama') }}</th>
                            <th class="px-6 py-3">{{ __('Email') }}</th>
                            <th class="px-6 py-3">{{ __('Tanggal Dibuat') }}</th>
                            <th class="px-6 py-3 text-right">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($users as $user)
                            <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-zinc-900 dark:text-zinc-100">
                                    {{ $user->name }}
                                    @if ($user->id === auth()->id())
                                        <span class="ml-2 text-xs font-semibold bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 px-2 py-0.5 rounded-full border border-zinc-200 dark:border-zinc-700">
                                            {{ __('Anda') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-zinc-500 dark:text-zinc-400">
                                    {{ $user->email }}
                                </td>
                                <td class="px-6 py-4 text-zinc-500 dark:text-zinc-400">
                                    {{ $user->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <flux:button size="sm" variant="subtle" icon="pencil-square" :href="route('admin.user.edit', $user)">
                                            {{ __('Edit') }}
                                        </flux:button>
                                        
                                        @if ($user->id !== auth()->id())
                                            <flux:modal.trigger name="delete-user-{{ $user->id }}">
                                                <flux:button size="sm" variant="danger" icon="trash">
                                                    {{ __('Hapus') }}
                                                </flux:button>
                                            </flux:modal.trigger>

                                            <flux:modal name="delete-user-{{ $user->id }}" class="md:w-96">
                                                <form action="{{ route('admin.user.destroy', $user) }}" method="POST" class="space-y-6 text-left">
                                                    @csrf
                                                    @method('DELETE')
                                                    
                                                    <div>
                                                        <flux:heading size="lg">{{ __('Konfirmasi Hapus') }}</flux:heading>
                                                        <flux:text class="mt-4">
                                                            {{ __('Apakah Anda yakin ingin menghapus akun operator ini? Tindakan ini tidak dapat dibatalkan.') }}
                                                        </flux:text>
                                                    </div>

                                                    <div class="flex gap-2">
                                                        <flux:spacer />
                                                        
                                                        <flux:modal.close>
                                                            <flux:button variant="ghost">{{ __('Batal') }}</flux:button>
                                                        </flux:modal.close>

                                                        <flux:button type="submit" variant="danger">{{ __('Hapus Operator') }}</flux:button>
                                                    </div>
                                                </form>
                                            </flux:modal>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-zinc-500 dark:text-zinc-400">
                                    {{ __('Belum ada data operator.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($users->hasPages())
                <div class="px-6 py-4 border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800/50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>
