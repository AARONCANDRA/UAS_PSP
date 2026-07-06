<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Master barang</p>
                <h2 class="mt-3 text-3xl font-semibold text-slate-950">Kategori</h2>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">
                    Kelola kategori untuk memudahkan pengelompokan barang, stok, dan laporan.
                </p>
            </div>
            <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-slate-600">
                Klasifikasi barang
            </span>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-950">Tambah kategori</h3>
                    <p class="mt-1 text-sm text-slate-500">Gunakan slug yang stabil untuk kebutuhan pencarian dan integrasi.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('categories.store') }}" class="mt-6 grid gap-4 md:grid-cols-3">
                @csrf
                <div>
                    <x-input-label for="name" value="Nama" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="slug" value="Slug" />
                    <x-text-input id="slug" name="slug" class="mt-1 block w-full" />
                </div>
                <div>
                    <x-input-label for="description" value="Deskripsi" />
                    <x-text-input id="description" name="description" class="mt-1 block w-full" />
                </div>
                <div class="md:col-span-3 flex justify-end">
                    <x-primary-button>Simpan kategori</x-primary-button>
                </div>
            </form>
        </section>

        <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-950">Daftar kategori</h3>
                    <p class="mt-1 text-sm text-slate-500">Seluruh kategori yang aktif di sistem.</p>
                </div>
                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $categories->total() }} data</span>
            </div>

            <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium">Nama</th>
                            <th class="px-4 py-3 text-left font-medium">Slug</th>
                            <th class="px-4 py-3 text-left font-medium">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($categories as $category)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-950">{{ $category->name }}</div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $category->slug }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $category->description ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-slate-500">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-app-layout>
