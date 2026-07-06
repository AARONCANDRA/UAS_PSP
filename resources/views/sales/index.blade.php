@php
    $statusStyles = [
        'confirmed' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'draft' => 'border-slate-200 bg-slate-50 text-slate-600',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Transaksi</p>
                <h2 class="mt-3 text-3xl font-semibold text-slate-950">Penjualan</h2>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">
                    Catat transaksi penjualan dan pantau statusnya dari daftar utama.
                </p>
            </div>
            <a href="{{ route('sales.create') }}" class="inline-flex items-center rounded-full bg-slate-900 px-4 py-2.5 text-xs font-semibold uppercase tracking-[0.18em] text-white shadow-sm shadow-slate-900/10 transition hover:bg-slate-700">
                Tambah penjualan
            </a>
        </div>
    </x-slot>

    <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-semibold text-slate-950">Daftar penjualan</h3>
                <p class="mt-1 text-sm text-slate-500">Transaksi penjualan yang sudah tersimpan di sistem.</p>
            </div>
            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $sales->total() }} data</span>
        </div>

        <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Nomor</th>
                        <th class="px-4 py-3 text-left font-medium">Tanggal</th>
                        <th class="px-4 py-3 text-left font-medium">Operator</th>
                        <th class="px-4 py-3 text-left font-medium">Total</th>
                        <th class="px-4 py-3 text-left font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($sales as $sale)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-950">{{ $sale->sale_number }}</div>
                                <div class="text-xs text-slate-500">Penjualan</div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $sale->sale_date?->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $sale->user?->name ?: '-' }}</td>
                            <td class="px-4 py-3 text-slate-600">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] {{ $statusStyles[$sale->status] ?? 'border-slate-200 bg-slate-50 text-slate-700' }}">
                                    {{ ucfirst($sale->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada data penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
