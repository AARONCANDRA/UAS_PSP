@php
    $statusStyles = [
        'submitted' => 'border-amber-200 bg-amber-50 text-amber-700',
        'approved' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'rejected' => 'border-rose-200 bg-rose-50 text-rose-700',
        'fulfilled' => 'border-sky-200 bg-sky-50 text-sky-700',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Detail transaksi</p>
                <h2 class="mt-3 text-3xl font-semibold text-slate-950">Order Detail</h2>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">
                    Periksa detail pesanan, item, dan status pemrosesan PO.
                </p>
            </div>
            <a href="{{ route('orders.index') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold uppercase tracking-[0.18em] text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">{{ $order->order_number }}</div>
                    <h3 class="mt-3 text-2xl font-semibold text-slate-950">{{ $order->user?->name ?: 'Customer' }}</h3>
                    <p class="mt-2 text-sm text-slate-500">{{ $order->order_date?->format('d M Y') }}</p>
                </div>

                <div class="text-right">
                    <div class="text-sm font-medium text-slate-500">Total transaksi</div>
                    <div class="mt-1 text-3xl font-semibold text-slate-950">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                    <span class="mt-3 inline-flex rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] {{ $statusStyles[$order->status] ?? 'border-slate-200 bg-slate-50 text-slate-700' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            @if (Auth::user()?->isAdministrator() || Auth::user()?->isPegawai())
                <form method="POST" action="{{ route('orders.status.update', $order) }}" class="mt-6 grid gap-4 rounded-[1.75rem] border border-slate-200 bg-slate-50 p-4 md:grid-cols-[1fr_auto] md:items-end">
                    @csrf
                    @method('PATCH')

                    <div>
                        <x-input-label for="status" value="Update Status" />
                        <select id="status" name="status" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                            <option value="approved" @selected($order->status === 'approved')>Approved</option>
                            <option value="rejected" @selected($order->status === 'rejected')>Rejected</option>
                            <option value="fulfilled" @selected($order->status === 'fulfilled')>Fulfilled</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <x-primary-button>Simpan status</x-primary-button>
                </form>
            @endif
        </section>

        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-950">Item pesanan</h3>
                    <p class="mt-1 text-sm text-slate-500">Rincian barang yang termasuk dalam PO ini.</p>
                </div>
            </div>

            <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium">Barang</th>
                            <th class="px-4 py-3 text-left font-medium">Qty</th>
                            <th class="px-4 py-3 text-left font-medium">Harga</th>
                            <th class="px-4 py-3 text-left font-medium">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($order->items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-950">{{ $item->item?->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->item?->sku }}</div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-slate-600">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-slate-600">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-slate-500">Tidak ada item pada pesanan ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
