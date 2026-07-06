<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PSP StoreOps') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="relative min-h-screen overflow-hidden bg-[radial-gradient(circle_at_top_left,_rgba(245,158,11,0.10),transparent_24%),radial-gradient(circle_at_top_right,_rgba(14,165,233,0.08),transparent_20%),linear-gradient(180deg,_#f8fafc_0%,_#eef2ff_100%)]">
            <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(rgba(15,23,42,0.04)_1px,transparent_1px),linear-gradient(90deg,rgba(15,23,42,0.04)_1px,transparent_1px)] bg-[size:72px_72px] opacity-35"></div>

            <div class="relative grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
                <section class="hidden flex-col justify-between px-10 py-10 lg:flex">
                    <div class="max-w-xl">
                        <a href="/" class="inline-flex items-center gap-3 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm shadow-slate-200/60">
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-amber-400 text-slate-950 shadow-sm shadow-amber-400/30">
                                <x-application-logo class="h-5 w-5" />
                            </span>
                            <span>PSP StoreOps</span>
                        </a>

                        <h1 class="mt-10 text-5xl font-semibold leading-tight text-slate-950">
                            Kelola penjualan, pembelian, PO, dan stok dari satu ruang kerja.
                        </h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                            Login untuk mengelola master data, upload gambar barang, transaksi, dan laporan PDF dalam tampilan yang lebih rapi dan standar bisnis.
                        </p>

                        <div class="mt-10 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60">
                                <div class="text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-400">Role access</div>
                                <div class="mt-2 text-lg font-semibold text-slate-950">Administrator, pegawai, customer</div>
                            </div>
                            <div class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60">
                                <div class="text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-400">Security</div>
                                <div class="mt-2 text-lg font-semibold text-slate-950">Validasi, policy, upload aman</div>
                            </div>
                        </div>
                    </div>

                    <div class="text-sm text-slate-500">
                        Dibuat untuk alur operasional harian yang jelas, cepat, dan mudah diaudit.
                    </div>
                </section>

                <section class="relative flex items-center justify-center px-4 py-10 sm:px-6 lg:px-10">
                    <div class="w-full max-w-md">
                        <div class="mb-6 text-center lg:hidden">
                            <div class="inline-flex items-center gap-3 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm shadow-slate-200/60">
                                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-amber-400 text-slate-950 shadow-sm shadow-amber-400/30">
                                    <x-application-logo class="h-5 w-5" />
                                </span>
                                <span>PSP StoreOps</span>
                            </div>
                            <p class="mt-4 text-sm text-slate-500">
                                Kelola penjualan, pembelian, PO, dan stok dari satu ruang kerja.
                            </p>
                        </div>

                        <div class="rounded-[2rem] border border-slate-200 bg-white/95 p-8 shadow-xl shadow-slate-200/70 backdrop-blur">
                            {{ $slot }}
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </body>
</html>
