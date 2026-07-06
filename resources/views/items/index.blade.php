@php
    $statusStyles = [
        'active' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'inactive' => 'border-slate-200 bg-slate-50 text-slate-600',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Master barang</p>
                <h2 class="mt-3 text-3xl font-semibold text-slate-950">Barang</h2>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">
                    Kelola SKU, harga jual dan beli, stok, kategori, dan foto barang dalam satu halaman.
                </p>
            </div>
            <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-slate-600">
                Inventory
            </span>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-950">Tambah barang</h3>
                    <p class="mt-1 text-sm text-slate-500">Upload foto barang untuk mempermudah identifikasi di transaksi.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-4 md:grid-cols-2">
                @csrf
                <div>
                    <x-input-label for="category_id" value="Kategori" />
                    <select id="category_id" name="category_id" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="sku" value="SKU" />
                    <x-text-input id="sku" name="sku" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="name" value="Nama barang" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="sale_price" value="Harga jual" />
                    <x-text-input id="sale_price" name="sale_price" type="number" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="purchase_price" value="Harga beli" />
                    <x-text-input id="purchase_price" name="purchase_price" type="number" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="stock_quantity" value="Stok" />
                    <x-text-input id="stock_quantity" name="stock_quantity" type="number" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="photo" value="Foto barang" />
                    <input id="photo" name="photo" type="file" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm file:mr-4 file:rounded-full file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-xs file:font-semibold file:uppercase file:tracking-[0.18em] file:text-white hover:file:bg-slate-700" />
                </div>
                <div>
                    <x-input-label for="description" value="Deskripsi" />
                    <x-text-input id="description" name="description" class="mt-1 block w-full" />
                </div>
                <div class="md:col-span-2 flex justify-end">
                    <x-primary-button>Simpan barang</x-primary-button>
                </div>
            </form>
        </section>

        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-950">Daftar barang</h3>
                    <p class="mt-1 text-sm text-slate-500">Barang aktif dan stok yang tersedia di sistem.</p>
                </div>
                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $items->total() }} data</span>
            </div>

            <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium">Foto</th>
                            <th class="px-4 py-3 text-left font-medium">SKU</th>
                            <th class="px-4 py-3 text-left font-medium">Nama</th>
                            <th class="px-4 py-3 text-left font-medium">Kategori</th>
                            <th class="px-4 py-3 text-left font-medium">Harga jual</th>
                            <th class="px-4 py-3 text-left font-medium">Stok</th>
                            <th class="px-4 py-3 text-left font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                                        @if ($item->photo_path)
                                            <img src="{{ asset('storage/' . $item->photo_path) }}" alt="{{ $item->name }}" class="h-full w-full object-cover" />
                                        @else
                                            <span class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">No photo</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->sku }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-950">{{ $item->name }}</div>
                                    <div class="truncate text-xs text-slate-500">{{ $item->description ?: '-' }}</div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->category?->name ?: '-' }}</td>
                                <td class="px-4 py-3 text-slate-600">Rp {{ number_format($item->sale_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $item->stock_quantity }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] {{ $statusStyles[$item->status] ?? 'border-slate-200 bg-slate-50 text-slate-700' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada barang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
