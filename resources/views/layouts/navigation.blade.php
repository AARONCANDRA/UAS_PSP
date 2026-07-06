@php
    $user = Auth::user();
    $canManageOperations = $user?->isAdministrator() || $user?->isPegawai();
    $roleLabel = ucfirst($user?->role ?? '-');
    $initial = strtoupper(substr($user?->name ?? 'U', 0, 1));
@endphp

<div x-data="{ open: false }" class="relative">
    <div class="fixed inset-x-0 top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur lg:hidden">
        <div class="flex h-16 items-center justify-between px-4 sm:px-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-amber-400 text-slate-950 shadow-sm shadow-amber-400/30">
                    <x-application-logo class="h-5 w-5" />
                </span>
                <div class="leading-tight">
                    <div class="text-sm font-semibold text-slate-950">PSP StoreOps</div>
                    <div class="text-xs text-slate-500">Sistem penjualan & pembelian</div>
                </div>
            </a>

            <button
                type="button"
                @click="open = true"
                class="inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm shadow-slate-200/60 transition hover:bg-slate-50"
                aria-label="Buka navigasi"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <aside class="fixed inset-y-0 left-0 z-30 hidden w-72 flex-col border-r border-slate-200 bg-white/95 px-5 py-6 shadow-sm shadow-slate-200/60 backdrop-blur lg:flex">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-400 text-slate-950 shadow-sm shadow-amber-400/30">
                <x-application-logo class="h-6 w-6" />
            </span>
            <div class="leading-tight">
                <div class="text-sm font-semibold text-slate-950">PSP StoreOps</div>
                <div class="text-xs text-slate-500">Sistem penjualan & pembelian</div>
            </div>
        </a>

        <div class="mt-6 rounded-[1.75rem] border border-slate-200 bg-slate-50 p-4">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900 text-sm font-semibold text-white">
                    {{ $initial }}
                </div>
                <div class="min-w-0">
                    <div class="truncate text-sm font-semibold text-slate-950">{{ $user?->name }}</div>
                    <div class="truncate text-xs text-slate-500">{{ $user?->email }}</div>
                </div>
            </div>
            <div class="mt-3 inline-flex rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-700">
                {{ $roleLabel }}
            </div>
        </div>

        <div class="mt-6 flex-1 space-y-5 overflow-y-auto pr-1">
            <section>
                <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-400">Utama</p>
                <div class="mt-2 space-y-1">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                        Pemesanan
                    </x-nav-link>
                </div>
            </section>

            @if ($user?->isAdministrator())
                <section>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-400">Master</p>
                    <div class="mt-2 space-y-1">
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                            User
                        </x-nav-link>
                        <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
                            Kategori
                        </x-nav-link>
                        <x-nav-link :href="route('items.index')" :active="request()->routeIs('items.*')">
                            Barang
                        </x-nav-link>
                    </div>
                </section>
            @endif

            @if ($canManageOperations)
                <section>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-400">Transaksi</p>
                    <div class="mt-2 space-y-1">
                        <x-nav-link :href="route('sales.index')" :active="request()->routeIs('sales.*')">
                            Penjualan
                        </x-nav-link>
                        <x-nav-link :href="route('purchases.index')" :active="request()->routeIs('purchases.*')">
                            Pembelian
                        </x-nav-link>
                        <x-nav-link :href="route('reports.sales.pdf')" :active="request()->routeIs('reports.sales.pdf')">
                            Laporan PDF
                        </x-nav-link>
                    </div>
                </section>
            @endif
        </div>

        <div class="mt-6 space-y-3 border-t border-slate-200 pt-4">
            <a href="{{ route('profile.edit') }}" class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                <span>Profil</span>
                <span class="text-xs text-slate-400">Akun</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center justify-between rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                    <span>Keluar</span>
                    <span class="text-xs text-rose-400">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div x-show="open" x-transition.opacity class="fixed inset-0 z-50 lg:hidden" style="display: none;">
        <button type="button" class="absolute inset-0 bg-slate-900/35" @click="open = false" aria-label="Tutup navigasi"></button>

        <aside
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-x-6"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 -translate-x-6"
            class="relative flex h-full w-[20rem] max-w-[88vw] flex-col border-r border-slate-200 bg-white px-5 py-6 shadow-2xl shadow-slate-900/20"
        >
            <div class="flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3" @click="open = false">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-400 text-slate-950 shadow-sm shadow-amber-400/30">
                        <x-application-logo class="h-6 w-6" />
                    </span>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold text-slate-950">PSP StoreOps</div>
                        <div class="text-xs text-slate-500">Sistem penjualan & pembelian</div>
                    </div>
                </a>

                <button type="button" @click="open = false" class="inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm shadow-slate-200/60 transition hover:bg-slate-50" aria-label="Tutup navigasi">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mt-6 rounded-[1.75rem] border border-slate-200 bg-slate-50 p-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900 text-sm font-semibold text-white">
                        {{ $initial }}
                    </div>
                    <div class="min-w-0">
                        <div class="truncate text-sm font-semibold text-slate-950">{{ $user?->name }}</div>
                        <div class="truncate text-xs text-slate-500">{{ $user?->email }}</div>
                    </div>
                </div>
                <div class="mt-3 inline-flex rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-700">
                    {{ $roleLabel }}
                </div>
            </div>

            <div class="mt-6 flex-1 space-y-5 overflow-y-auto pr-1">
                <section>
                    <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-400">Utama</p>
                    <div class="mt-2 space-y-1">
                        <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" @click="open = false">
                            Dashboard
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')" @click="open = false">
                            Pemesanan
                        </x-responsive-nav-link>
                    </div>
                </section>

                @if ($user?->isAdministrator())
                    <section>
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-400">Master</p>
                        <div class="mt-2 space-y-1">
                            <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" @click="open = false">
                                User
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')" @click="open = false">
                                Kategori
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('items.index')" :active="request()->routeIs('items.*')" @click="open = false">
                                Barang
                            </x-responsive-nav-link>
                        </div>
                    </section>
                @endif

                @if ($canManageOperations)
                    <section>
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-400">Transaksi</p>
                        <div class="mt-2 space-y-1">
                            <x-responsive-nav-link :href="route('sales.index')" :active="request()->routeIs('sales.*')" @click="open = false">
                                Penjualan
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('purchases.index')" :active="request()->routeIs('purchases.*')" @click="open = false">
                                Pembelian
                            </x-responsive-nav-link>
                            <x-responsive-nav-link :href="route('reports.sales.pdf')" :active="request()->routeIs('reports.sales.pdf')" @click="open = false">
                                Laporan PDF
                            </x-responsive-nav-link>
                        </div>
                    </section>
                @endif
            </div>

            <div class="mt-6 space-y-3 border-t border-slate-200 pt-4">
                <a href="{{ route('profile.edit') }}" @click="open = false" class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                    <span>Profil</span>
                    <span class="text-xs text-slate-400">Akun</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-between rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                        <span>Keluar</span>
                        <span class="text-xs text-rose-400">Logout</span>
                    </button>
                </form>
            </div>
        </aside>
    </div>
</div>
