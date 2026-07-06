@php
    $statusClasses = [
        'submitted' => 'border-amber-200 bg-amber-50 text-amber-700',
        'approved' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'rejected' => 'border-rose-200 bg-rose-50 text-rose-700',
        'fulfilled' => 'border-sky-200 bg-sky-50 text-sky-700',
        'confirmed' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'pending' => 'border-slate-200 bg-slate-50 text-slate-700',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Ringkasan operasional</p>
                <h2 class="mt-3 text-3xl font-semibold text-slate-950 lg:text-4xl">
                    Dashboard
                </h2>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">
                    Pantau master data, penjualan, pembelian, dan pemesanan dari satu ruang kerja yang rapi.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('orders.create') }}" class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2.5 text-xs font-semibold uppercase tracking-[0.18em] text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-700">
                    Buat PO
                </a>
                @if (auth()->user()?->isAdministrator() || auth()->user()?->isPegawai())
                    <a href="{{ route('reports.sales.pdf') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold uppercase tracking-[0.18em] text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                        Cetak PDF
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-6">
            @foreach ($stats as $stat)
                <div class="rounded-[1.75rem] border border-slate-200 bg-white p-5 shadow-sm shadow-slate-200/60">
                    <div class="flex items-center justify-between gap-3">
                        <div class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">{{ $stat['label'] }}</div>
                        <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                    </div>
                    <div class="mt-4 text-3xl font-semibold text-slate-950">{{ number_format($stat['value']) }}</div>
                    <div class="mt-2 text-sm leading-6 text-slate-600">{{ $stat['hint'] }}</div>
                </div>
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.35fr_0.95fr]">
            <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-950">Barang terbaru</h3>
                        <p class="mt-1 text-sm text-slate-500">Master data yang paling terakhir ditambahkan atau diperbarui.</p>
                    </div>
                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Master data</span>
                </div>

                <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium">Barang</th>
                                <th class="px-4 py-3 text-left font-medium">Kategori</th>
                                <th class="px-4 py-3 text-left font-medium">Harga jual</th>
                                <th class="px-4 py-3 text-left font-medium">Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse ($recentItems as $item)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-slate-950">{{ $item->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $item->sku }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">{{ $item->category?->name ?: '-' }}</td>
                                    <td class="px-4 py-3 text-slate-600">Rp {{ number_format($item->sale_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                            {{ $item->stock_quantity }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada barang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="space-y-6">
                <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-950">Penjualan terbaru</h3>
                            <p class="mt-1 text-sm text-slate-500">Transaksi penjualan yang baru masuk.</p>
                        </div>
                        <span class="rounded-full border border-sky-200 bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700">Penjualan</span>
                    </div>

                    <div class="mt-5 space-y-3">
                        @forelse ($recentSales as $sale)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="font-semibold text-slate-950">{{ $sale->sale_number }}</div>
                                        <div class="mt-1 text-xs text-slate-500">{{ $sale->sale_date?->format('d M Y') }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-semibold text-slate-950">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</div>
                                        <span class="mt-2 inline-flex rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] {{ $statusClasses[$sale->status] ?? 'border-slate-200 bg-slate-50 text-slate-700' }}">
                                            {{ ucfirst($sale->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">
                                Belum ada penjualan terbaru.
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-950">Pembelian terbaru</h3>
                            <p class="mt-1 text-sm text-slate-500">Pengadaan barang dan restock terakhir.</p>
                        </div>
                        <span class="rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">Pembelian</span>
                    </div>

                    <div class="mt-5 space-y-3">
                        @forelse ($recentPurchases as $purchase)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="font-semibold text-slate-950">{{ $purchase->purchase_number }}</div>
                                        <div class="mt-1 text-xs text-slate-500">{{ $purchase->supplier_name }} · {{ $purchase->purchase_date?->format('d M Y') }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-semibold text-slate-950">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</div>
                                        <span class="mt-2 inline-flex rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] {{ $statusClasses[$purchase->status] ?? 'border-slate-200 bg-slate-50 text-slate-700' }}">
                                            {{ ucfirst($purchase->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">
                                Belum ada pembelian terbaru.
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>

        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-950">Pemesanan terbaru</h3>
                    <p class="mt-1 text-sm text-slate-500">PO customer terakhir yang masuk ke sistem.</p>
                </div>
                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-600">PO</span>
            </div>

            <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium">Nomor</th>
                            <th class="px-4 py-3 text-left font-medium">Customer</th>
                            <th class="px-4 py-3 text-left font-medium">Tanggal</th>
                            <th class="px-4 py-3 text-left font-medium">Total</th>
                            <th class="px-4 py-3 text-left font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-950">{{ $order->order_number }}</div>
                                    <div class="text-xs text-slate-500">PO customer</div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $order->user?->name ?: '-' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $order->order_date?->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-slate-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] {{ $statusClasses[$order->status] ?? 'border-slate-200 bg-slate-50 text-slate-700' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada pemesanan terbaru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
