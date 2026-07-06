<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Transaksi</p>
                <h2 class="mt-3 text-3xl font-semibold text-slate-950">Buat Pemesanan</h2>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">
                    Buat PO customer dari barang aktif yang tersedia.
                </p>
            </div>
            <a href="{{ route('orders.index') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold uppercase tracking-[0.18em] text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="grid gap-6 xl:grid-cols-[0.95fr_1.05fr]">
        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
            <h3 class="text-lg font-semibold text-slate-950">Panduan singkat</h3>
            <div class="mt-4 space-y-3 text-sm leading-6 text-slate-600">
                <p>Pilih barang aktif dari master data. Harga diambil dari data barang agar konsisten.</p>
                <p>Setelah disimpan, PO akan muncul di daftar pemesanan dengan status submitted.</p>
            </div>

            <div class="mt-6 rounded-[1.75rem] border border-sky-200 bg-sky-50 p-5">
                <div class="text-xs font-semibold uppercase tracking-[0.22em] text-sky-700">Keamanan</div>
                <p class="mt-2 text-sm leading-6 text-sky-800">Harga transaksi dikontrol di server untuk mencegah manipulasi form.</p>
            </div>
        </section>

        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
            @if ($items->isEmpty())
                <div class="rounded-[1.75rem] border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    Belum ada barang aktif untuk dipesan.
                </div>
            @else
                <form method="POST" action="{{ route('orders.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="item_id" value="Barang" />
                        <select id="item_id" name="items[0][item_id]" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}" @selected(old('items.0.item_id') == $item->id)>
                                    {{ $item->name }} - Rp {{ number_format($item->sale_price, 0, ',', '.') }} - Stok {{ $item->stock_quantity }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('items.0.item_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="quantity" value="Jumlah" />
                        <x-text-input id="quantity" name="items[0][quantity]" type="number" min="1" class="mt-1 block w-full" :value="old('items.0.quantity', 1)" required />
                        <x-input-error :messages="$errors->get('items.0.quantity')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="notes" value="Catatan" />
                        <textarea id="notes" name="notes" rows="4" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm focus:border-amber-500 focus:ring-amber-500">{{ old('notes') }}</textarea>
                        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>Buat PO</x-primary-button>
                    </div>
                </form>
            @endif
        </section>
    </div>
</x-app-layout>
