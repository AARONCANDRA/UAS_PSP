<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Transaksi</p>
                <h2 class="mt-3 text-3xl font-semibold text-slate-950">Tambah Pembelian</h2>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">
                    Input pembelian barang dari supplier untuk restock stok gudang.
                </p>
            </div>
            <a href="{{ route('purchases.index') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold uppercase tracking-[0.18em] text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
            <h3 class="text-lg font-semibold text-slate-950">Panduan singkat</h3>
            <div class="mt-4 space-y-3 text-sm leading-6 text-slate-600">
                <p>Isi nama supplier, pilih barang, lalu tentukan qty dan harga beli.</p>
                <p>Data ini membantu tim mengetahui kapan stok masuk dan berapa biaya pembelian.</p>
            </div>

            <div class="mt-6 rounded-[1.75rem] border border-amber-200 bg-amber-50 p-5">
                <div class="text-xs font-semibold uppercase tracking-[0.22em] text-amber-700">Catatan</div>
                <p class="mt-2 text-sm leading-6 text-amber-800">Pembelian akan menambah stok dan tersimpan sebagai riwayat restock.</p>
            </div>
        </section>

        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
            <form method="POST" action="{{ route('purchases.store') }}" class="space-y-5">
                @csrf
                <div>
                    <x-input-label for="purchase_date" value="Tanggal" />
                    <x-text-input id="purchase_date" name="purchase_date" type="date" class="mt-1 block w-full" :value="now()->toDateString()" />
                </div>
                <div>
                    <x-input-label for="supplier_name" value="Supplier" />
                    <x-text-input id="supplier_name" name="supplier_name" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="item_id" value="Barang" />
                    <select id="item_id" name="items[0][item_id]" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <x-input-label for="quantity" value="Qty" />
                        <x-text-input id="quantity" name="items[0][quantity]" type="number" min="1" class="mt-1 block w-full" value="1" />
                    </div>
                    <div>
                        <x-input-label for="unit_price" value="Harga" />
                        <x-text-input id="unit_price" name="items[0][unit_price]" type="number" min="0" class="mt-1 block w-full" />
                    </div>
                </div>
                <div>
                    <x-input-label for="notes" value="Catatan" />
                    <textarea id="notes" name="notes" rows="4" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-amber-500 focus:ring-amber-500">{{ old('notes') }}</textarea>
                </div>
                <div class="flex justify-end">
                    <x-primary-button>Simpan pembelian</x-primary-button>
                </div>
            </form>
        </section>
    </div>
</x-app-layout>
