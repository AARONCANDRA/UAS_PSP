<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PSP StoreOps</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900">
    <div class="relative min-h-screen overflow-hidden bg-[radial-gradient(circle_at_top_left,_rgba(245,158,11,0.10),transparent_24%),radial-gradient(circle_at_top_right,_rgba(14,165,233,0.08),transparent_20%),linear-gradient(180deg,_#f8fafc_0%,_#eef2ff_100%)]">
        <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(rgba(15,23,42,0.04)_1px,transparent_1px),linear-gradient(90deg,rgba(15,23,42,0.04)_1px,transparent_1px)] bg-[size:72px_72px] opacity-30"></div>

        <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col px-4 py-6 sm:px-6 lg:px-8">
            <header class="flex items-center justify-between gap-4 rounded-[1.75rem] border border-slate-200 bg-white/95 px-5 py-4 shadow-sm shadow-slate-200/60 backdrop-blur">
                <a href="{{ route('login') }}" class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-400 text-slate-950 shadow-sm shadow-amber-400/30">
                        <x-application-logo class="h-6 w-6" />
                    </span>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold text-slate-950">PSP StoreOps</div>
                        <div class="text-xs text-slate-500">Sistem penjualan & pembelian</div>
                    </div>
                </a>

                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-700">
                        Daftar
                    </a>
                </div>
            </header>

            <main class="flex flex-1 items-center">
                <div class="grid w-full gap-10 py-10 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
                    <div class="max-w-3xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-400">Aplikasi penjualan</p>
                        <h1 class="mt-4 text-5xl font-semibold leading-tight text-slate-950 sm:text-6xl">
                            Satu sistem untuk master data, transaksi, PO, dan laporan.
                        </h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                            Kelola user, barang, kategori, upload gambar, penjualan, pembelian, pemesanan, dan laporan PDF dengan role administrator, pegawai, dan customer.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ route('login') }}" class="inline-flex items-center rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-700">
                                Masuk ke sistem
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                                Buat akun
                            </a>
                        </div>

                        <div class="mt-10 grid gap-4 md:grid-cols-3">
                            <div class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60">
                                <div class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Master data</div>
                                <div class="mt-2 text-lg font-semibold text-slate-950">User, barang, kategori</div>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Struktur data inti yang mudah dikelola dan dibatasi sesuai role.</p>
                            </div>
                            <div class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60">
                                <div class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Transaksi</div>
                                <div class="mt-2 text-lg font-semibold text-slate-950">Penjualan, pembelian, PO</div>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Alur transaksi harian yang terpisah jelas dan mudah dipantau.</p>
                            </div>
                            <div class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60">
                                <div class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Laporan</div>
                                <div class="mt-2 text-lg font-semibold text-slate-950">Cetak PDF penjualan</div>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Laporan penjualan dapat dicetak langsung dari sistem.</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4">
                        <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/70">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Fitur inti</p>
                                    <h2 class="mt-2 text-2xl font-semibold text-slate-950">Dirancang seperti sistem operasional toko</h2>
                                </div>
                                <span class="rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">Live</span>
                            </div>

                            <div class="mt-6 space-y-3">
                                <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                                    <span class="text-sm font-medium text-slate-700">Role-based access</span>
                                    <span class="text-sm font-semibold text-slate-950">Administrator / Pegawai / Customer</span>
                                </div>
                                <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                                    <span class="text-sm font-medium text-slate-700">Upload media</span>
                                    <span class="text-sm font-semibold text-slate-950">Foto barang & profil</span>
                                </div>
                                <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                                    <span class="text-sm font-medium text-slate-700">Laporan</span>
                                    <span class="text-sm font-semibold text-slate-950">PDF penjualan</span>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
                            <div class="text-sm font-semibold uppercase tracking-[0.22em] text-slate-400">Mulai</div>
                            <p class="mt-2 text-base leading-7 text-slate-600">
                                Masuk untuk membuka dashboard, master data, transaksi, dan laporan dalam satu alur yang jelas.
                            </p>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
