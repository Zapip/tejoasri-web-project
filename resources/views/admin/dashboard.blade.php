<x-layouts::app :title="__('Dashboard Operator')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-2">
        
        {{-- Header --}}
        <div>
            <flux:heading size="xl">{{ __('Dashboard Operator') }}</flux:heading>
            <flux:text class="mt-1">{{ __('Ringkasan real-time dan statistik data ekonomi Desa Tejoasri') }}</flux:text>
        </div>

        {{-- Stat Cards Grid --}}
        <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5">
            
            {{-- Card BUMDes --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 border-l-4 border-[#fed65b] border-y border-r border-zinc-200 dark:border-zinc-800" style="box-shadow: 0px 4px 12px rgba(27, 94, 59, 0.02);">
                <div class="flex items-center justify-between">
                    <flux:text class="text-sm font-semibold text-zinc-500 uppercase tracking-wider">{{ __('Usaha BUMDes') }}</flux:text>
                    <span class="p-2 rounded-lg bg-amber-50 dark:bg-amber-950/30 text-[#735c00]">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-house-icon lucide-house"><path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                    </span>
                </div>
                <flux:heading size="xl" class="mt-4 font-bold text-zinc-900 dark:text-zinc-100">{{ $totalBumdes }}</flux:heading>
                <flux:text class="text-xs mt-1 text-zinc-400">Unit Usaha Milik Desa</flux:text>
            </div>

            {{-- Card UMKM --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 border-l-4 border-[#1b5e3b] border-y border-r border-zinc-200 dark:border-zinc-800" style="box-shadow: 0px 4px 12px rgba(27, 94, 59, 0.02);">
                <div class="flex items-center justify-between">
                    <flux:text class="text-sm font-semibold text-zinc-500 uppercase tracking-wider">{{ __('UMKM Warga') }}</flux:text>
                    <span class="p-2 rounded-lg bg-emerald-50 dark:bg-emerald-950/30 text-[#1b5e3b]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.5a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75h-3.5a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                        </svg>
                    </span>
                </div>
                <flux:heading size="xl" class="mt-4 font-bold text-zinc-900 dark:text-zinc-100">{{ $totalUmkm }}</flux:heading>
                <flux:text class="text-xs mt-1 text-zinc-400">Usaha Mikro Swasta Warga</flux:text>
            </div>

            {{-- Card Keramba --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 border-l-4 border-blue-400 border-y border-r border-zinc-200 dark:border-zinc-800" style="box-shadow: 0px 4px 12px rgba(27, 94, 59, 0.02);">
                <div class="flex items-center justify-between">
                    <flux:text class="text-sm font-semibold text-zinc-500 uppercase tracking-wider">{{ __('Petani Keramba') }}</flux:text>
                    <span class="p-2 rounded-lg bg-sky-50 dark:bg-sky-950/30 text-sky-600">
                       <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-fish-icon lucide-fish"><path d="M6.5 12c.94-3.46 4.94-6 8.5-6 3.56 0 6.06 2.54 7 6-.94 3.47-3.44 6-7 6s-7.56-2.53-8.5-6Z"/><path d="M18 12v.5"/><path d="M16 17.93a9.77 9.77 0 0 1 0-11.86"/><path d="M7 10.67C7 8 5.58 5.97 2.73 5.5c-1 1.5-1 5 .23 6.5-1.24 1.5-1.24 5-.23 6.5C5.58 18.03 7 16 7 13.33"/><path d="M10.46 7.26C10.2 5.88 9.17 4.24 8 3h5.8a2 2 0 0 1 1.98 1.67l.23 1.4"/><path d="m16.01 17.93-.23 1.4A2 2 0 0 1 13.8 21H9.5a5.96 5.96 0 0 0 1.49-3.98"/></svg>
                    </span>
                </div>
                <flux:heading size="xl" class="mt-4 font-bold text-zinc-900 dark:text-zinc-100">{{ $totalKeramba }}</flux:heading>
                <flux:text class="text-xs mt-1 text-zinc-400">Budidaya Ikan Air Tawar</flux:text>
            </div>

            {{-- Card Produk --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 border-l-4 border-blue-500 border-y border-r border-zinc-200 dark:border-zinc-800" style="box-shadow: 0px 4px 12px rgba(27, 94, 59, 0.02);">
                <div class="flex items-center justify-between">
                    <flux:text class="text-sm font-semibold text-zinc-500 uppercase tracking-wider">{{ __('Total Produk') }}</flux:text>
                    <span class="p-2 rounded-lg bg-blue-50 dark:bg-blue-950/30 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    </span>
                </div>
                <flux:heading size="xl" class="mt-4 font-bold text-zinc-900 dark:text-zinc-100">{{ $totalProduk }}</flux:heading>
                <flux:text class="text-xs mt-1 text-zinc-400">Total Komoditas & Jasa</flux:text>
            </div>

            {{-- Card Artikel --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 border-l-4 border-indigo-500 border-y border-r border-zinc-200 dark:border-zinc-800" style="box-shadow: 0px 4px 12px rgba(27, 94, 59, 0.02);">
                <div class="flex items-center justify-between">
                    <flux:text class="text-sm font-semibold text-zinc-500 uppercase tracking-wider">{{ __('Artikel Kegiatan') }}</flux:text>
                    <span class="p-2 rounded-lg bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                        </svg>
                    </span>
                </div>
                <flux:heading size="xl" class="mt-4 font-bold text-zinc-900 dark:text-zinc-100">{{ $totalArtikel }}</flux:heading>
                <flux:text class="text-xs mt-1 text-zinc-400">Kabar Desa, Berita & Event</flux:text>
            </div>
        </div>

        {{-- Mid Grid: Visual Charts & Recent Activities --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            {{-- Column 1: Visual Stats (Comparative Bar) --}}
            <div class="md:col-span-1 bg-white dark:bg-zinc-900 rounded-xl p-6 border border-zinc-200 dark:border-zinc-800 flex flex-col justify-between">
                <div>
                    <flux:heading size="lg" class="font-bold">{{ __('Komposisi Sektor Usaha') }}</flux:heading>
                    <flux:text class="text-xs mt-1">{{ __('Perbandingan komposisi seluruh sektor unit usaha di Desa') }}</flux:text>
                    
                    {{-- Stacked Progress Bar --}}
                    <div class="mt-8">
                        <div class="flex items-center justify-between text-xs font-semibold mb-2">
                            <span class="text-zinc-500">Rasio Distribusi</span>
                            <span class="text-zinc-800 dark:text-zinc-200">{{ $totalUsaha }} Unit Usaha</span>
                        </div>
                        
                        <div class="h-4 w-full rounded-full bg-zinc-100 dark:bg-zinc-800 overflow-hidden flex">
                            @if($totalUsaha > 0)
                                <div class="bg-[#fed65b] h-full" style="width: {{ $pctBumdes }}%" title="BUMDes ({{ $pctBumdes }}%)"></div>
                                <div class="bg-[#1b5e3b] h-full" style="width: {{ $pctUmkm }}%" title="UMKM ({{ $pctUmkm }}%)"></div>
                                <div class="bg-[#3b82f6] h-full" style="width: {{ $pctKerambaIndividu }}%" title="Keramba Perorangan ({{ $pctKerambaIndividu }}%)"></div>
                                <div class="bg-[#4f46e5] h-full" style="width: {{ $pctKerambaDesa }}%" title="Keramba Desa ({{ $pctKerambaDesa }}%)"></div>
                            @else
                                <div class="bg-zinc-200 h-full w-full"></div>
                            @endif
                        </div>

                        <div class="mt-6 space-y-3">
                            <div class="flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 pb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-[#fed65b] inline-block"></span>
                                    <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">BUMDes (Desa)</span>
                                </div>
                                <span class="text-sm font-bold text-zinc-900 dark:text-zinc-100">{{ $totalBumdes }} Unit ({{ $pctBumdes }}%)</span>
                            </div>
                            <div class="flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 pb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-[#1b5e3b] inline-block"></span>
                                    <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">UMKM (Warga)</span>
                                </div>
                                <span class="text-sm font-bold text-zinc-900 dark:text-zinc-100">{{ $totalUmkm }} Unit ({{ $pctUmkm }}%)</span>
                            </div>
                            <div class="flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 pb-2">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-[#3b82f6] inline-block"></span>
                                    <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Keramba Perorangan</span>
                                </div>
                                <span class="text-sm font-bold text-zinc-900 dark:text-zinc-100">{{ $totalKerambaIndividu }} Unit ({{ $pctKerambaIndividu }}%)</span>
                            </div>
                            <div class="flex items-center justify-between pb-1">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-[#4f46e5] inline-block"></span>
                                    <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Keramba Desa (BUMDes)</span>
                                </div>
                                <span class="text-sm font-bold text-zinc-900 dark:text-zinc-100">{{ $totalKerambaDesa }} Unit ({{ $pctKerambaDesa }}%)</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="mt-8 pt-6 border-t border-zinc-200 dark:border-zinc-800">
                    <flux:heading size="md" class="font-bold mb-4">{{ __('Akses Cepat Admin') }}</flux:heading>
                    <div class="grid grid-cols-2 gap-3">
                        <flux:button size="sm" variant="subtle" icon="plus" :href="route('admin.usaha.create')" class="justify-start">Usaha</flux:button>
                        <flux:button size="sm" variant="subtle" icon="newspaper" :href="route('admin.kegiatan.create')" class="justify-start">Artikel</flux:button>
                        <flux:button size="sm" variant="subtle" icon="cog-6-tooth" :href="route('admin.setting.edit')" class="col-span-2 justify-start">Pengaturan Web</flux:button>
                    </div>
                </div>
            </div>

            {{-- Column 2 & 3: Recent Articles --}}
            <div class="md:col-span-2 bg-white dark:bg-zinc-900 rounded-xl p-6 border border-zinc-200 dark:border-zinc-800">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <flux:heading size="lg" class="font-bold">{{ __('Artikel & Kegiatan Terbaru') }}</flux:heading>
                        <flux:text class="text-xs mt-1">{{ __('Artikel kegiatan ekonomi desa yang terakhir diterbitkan') }}</flux:text>
                    </div>
                    <flux:button size="sm" variant="subtle" :href="route('admin.kegiatan.index')">{{ __('Lihat Semua') }}</flux:button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 font-semibold border-b border-zinc-200 dark:border-zinc-700">
                            <tr>
                                <th class="px-4 py-3">Judul Kegiatan</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @forelse($recentArticles as $art)
                                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                                    <td class="px-4 py-3 font-medium text-zinc-900 dark:text-zinc-100 max-w-xs truncate">{{ $art->title }}</td>
                                    <td class="px-4 py-3 text-xs">
                                        <span class="badge {{ $art->category === 'berita' ? 'badge-umkm' : ($art->category === 'event' ? 'badge-bumdes' : 'bg-blue-100 text-blue-800') }}">
                                            {{ ucfirst($art->category) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        <span class="badge {{ $art->status === 'published' ? 'badge-success' : 'badge-danger' }}">
                                            {{ strtoupper($art->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <flux:button size="sm" variant="ghost" icon="pencil-square" :href="route('admin.kegiatan.edit', $art)" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-zinc-400 dark:text-zinc-500">Belum ada artikel kegiatan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        {{-- Bottom Grid: Recent Usaha & Recent Products --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            {{-- Box Usaha Terbaru --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 border border-zinc-200 dark:border-zinc-800">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <flux:heading size="lg" class="font-bold">{{ __('Pendaftaran Usaha Terbaru') }}</flux:heading>
                        <flux:text class="text-xs mt-1">{{ __('Daftar unit usaha BUMDes / UMKM yang baru ditambahkan') }}</flux:text>
                    </div>
                    <flux:button size="sm" variant="subtle" :href="route('admin.usaha.index')">{{ __('Lihat Semua') }}</flux:button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 font-semibold border-b border-zinc-200 dark:border-zinc-700">
                            <tr>
                                <th class="px-4 py-3">Nama Usaha</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Pengelola</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @forelse($recentUsahas as $u)
                                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                                    <td class="px-4 py-3 font-medium text-zinc-900 dark:text-zinc-100 truncate max-w-[150px]">{{ $u->nama_usaha }}</td>
                                    <td class="px-4 py-3 text-xs">
                                        @if($u->kategori === 'bumdes')
                                            <span class="badge badge-bumdes">BUMDes</span>
                                        @elseif($u->kategori === 'umkm')
                                            <span class="badge badge-umkm">UMKM</span>
                                        @elseif($u->kategori === 'keramba_individu')
                                            <span class="badge badge-keramba-individu">Keramba Perorangan</span>
                                        @elseif($u->kategori === 'keramba_desa')
                                            <span class="badge badge-keramba-desa">Keramba Desa</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400 truncate max-w-[100px]">{{ $u->pengelola ?: '-' }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <flux:button size="sm" variant="ghost" icon="pencil-square" :href="route('admin.usaha.edit', $u)" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-zinc-400 dark:text-zinc-500">Belum ada data usaha.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Box Produk Terbaru --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 border border-zinc-200 dark:border-zinc-800">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <flux:heading size="lg" class="font-bold">{{ __('Produk Ekonomi Terbaru') }}</flux:heading>
                        <flux:text class="text-xs mt-1">{{ __('Daftar produk/komoditas yang baru dimasukkan') }}</flux:text>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 font-semibold border-b border-zinc-200 dark:border-zinc-700">
                            <tr>
                                <th class="px-4 py-3">Nama Produk</th>
                                <th class="px-4 py-3">Nama Usaha</th>
                                <th class="px-4 py-3">Harga</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @forelse($recentProducts as $prod)
                                <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                                    <td class="px-4 py-3 font-medium text-zinc-900 dark:text-zinc-100 truncate max-w-[150px]">{{ $prod->nama_produk }}</td>
                                    <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400 truncate max-w-[120px]">{{ $prod->usaha->nama_usaha }}</td>
                                    <td class="px-4 py-3 font-semibold text-zinc-800 dark:text-zinc-300">
                                        @if($prod->harga)
                                            Rp {{ number_format($prod->harga, 0, ',', '.') }}
                                        @else
                                            Hubungi WA
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <flux:button size="sm" variant="ghost" icon="pencil-square" :href="route('admin.produk.edit', $prod)" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-zinc-400 dark:text-zinc-500">Belum ada data produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</x-layouts::app>
