@extends('layouts.app')

@section('content')
<x-common.page-breadcrumb pageTitle="Data Barang" />

<div
    class="space-y-6"
    x-data="{
        createModalOpen: false,
        editModalOpen: false,
        editForm: {
            id: null,
            kode: '',
            nama: '',
            stok: 0,
            action: ''
        },
        openCreateModal() {
            this.createModalOpen = true;
        },
        openEditModal(item) {
            this.editForm = {
                id: item.id,
                kode: item.kode,
                nama: item.nama,
                stok: item.stok,
                action: `{{ url('barang') }}/${item.id}`
            };
            this.editModalOpen = true;
        }
    }"
>
    @if (session('success'))
    <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-400">
        {{ session('success') }}
    </div>
    @endif

    @if ($errors->any())
    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="rounded-2xl border border-gray-200 bg-white pt-4 dark:border-gray-800 dark:bg-white/[0.03]">
        <!-- Header -->
        <div class="mb-4 flex flex-col gap-3 px-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">Data Barang</h3>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <form method="GET" action="{{ route('barang.index') }}" class="flex items-center gap-2">
                    <div class="relative">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari kode atau nama barang..."
                            class="h-[42px] w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:border-blue-300 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 xl:w-[260px]"
                        />
                    </div>
                    <button type="submit" class="h-[42px] rounded-lg border border-gray-300 px-3 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                        Cari
                    </button>
                </form>

                <button
                    type="button"
                    @click="openCreateModal()"
                    class="inline-flex h-[42px] items-center justify-center rounded-lg bg-blue-600 px-4 text-sm font-medium text-white hover:bg-blue-700"
                >
                    + Tambah Barang
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-hidden">
            <div class="max-w-full overflow-x-auto px-5">
                <table class="w-full min-w-full">
                    <thead>
                        <tr class="border-y border-gray-200 dark:border-gray-700">
                            
                            <th scope="col" class="px-4 py-3 text-start text-theme-sm font-normal text-gray-500 dark:text-gray-400">Kode Barang</th>
                            <th scope="col" class="px-4 py-3 text-start text-theme-sm font-normal text-gray-500 dark:text-gray-400">Nama Barang</th>
                            
                            <th scope="col" class="px-4 py-3 text-start text-theme-sm font-normal text-gray-500 dark:text-gray-400">Stok</th>
                            <th scope="col" class="px-4 py-3 text-center text-theme-sm font-normal text-gray-500 dark:text-gray-400">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($barangs as $item)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $item->kode }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    {{ $item->nama }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <span @class([
                                        'inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold leading-5',
                                        'bg-red-50 text-red-600 dark:bg-red-500/15 dark:text-red-500' => (int) $item->stok === 0,
                                        'bg-yellow-50 text-yellow-600 dark:bg-yellow-500/15 dark:text-orange-400' => (int) $item->stok > 0 && (int) $item->stok <= 10,
                                        'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500' => (int) $item->stok > 10,
                                    ])>
                                        {{ $item->stok }} pcs
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-center text-sm font-medium">
                                    <div class="relative flex justify-center">
                                        <x-common.table-dropdown>
                                            <x-slot name="button">
                                                <button type="button" class="text-gray-500 dark:text-gray-400">
                                                    <svg class="fill-current" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.99902 10.245C6.96552 10.245 7.74902 11.0285 7.74902 11.995V12.005C7.74902 12.9715 6.96552 13.755 5.99902 13.755C5.03253 13.755 4.24902 12.9715 4.24902 12.005V11.995C4.24902 11.0285 5.03253 10.245 5.99902 10.245ZM17.999 10.245C18.9655 10.245 19.749 11.0285 19.749 11.995V12.005C19.749 12.9715 18.9655 13.755 17.999 13.755C17.0325 13.755 16.249 12.9715 16.249 12.005V11.995C16.249 11.0285 17.0325 10.245 17.999 10.245ZM13.749 11.995C13.749 11.0285 12.9655 10.245 11.999 10.245C11.0325 10.245 10.249 11.0285 10.249 11.995V12.005C10.249 12.9715 11.0325 13.755 11.999 13.755C12.9655 13.755 13.749 12.9715 13.749 12.005V11.995Z" fill="currentColor" />
                                                    </svg>
                                                </button>
                                            </x-slot>

                                            <x-slot name="content">
                                                <button
                                                    type="button"
                                                    data-id="{{ $item->id }}"
                                                    data-kode="{{ $item->kode }}"
                                                    data-nama="{{ $item->nama }}"
                                                    data-stok="{{ $item->stok }}"
                                                    @click="openEditModal({
                                                        id: Number($el.dataset.id),
                                                        kode: $el.dataset.kode,
                                                        nama: $el.dataset.nama,
                                                        stok: Number($el.dataset.stok)
                                                    })"
                                                    class="flex w-full rounded-lg px-3 py-2 text-start text-theme-xs font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-white/5 dark:hover:text-gray-300"
                                                    role="menuitem"
                                                >
                                                    Update
                                                </button>

                                                <form action="{{ route('barang.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="flex w-full rounded-lg px-3 py-2 text-start text-theme-xs font-medium text-red-500 hover:bg-red-50 hover:text-red-600 dark:text-red-400 dark:hover:bg-red-500/10 dark:hover:text-red-400"
                                                        role="menuitem"
                                                    >
                                                        Delete
                                                    </button>
                                                </form>
                                            </x-slot>
                                        </x-common.table-dropdown>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Data barang tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Laravel -->
        <div class="border-t border-gray-200 px-6 py-4 dark:border-white/[0.05]">
            {{ $barangs->links() }}
        </div>
    </div>

    <!-- Modal Input Barang -->
    <div
        x-show="createModalOpen"
        x-cloak
        @keydown.escape.window="createModalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div @click.outside="createModalOpen = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-lg dark:border-gray-800 dark:bg-gray-900">
            <div class="mb-4 flex items-center justify-between">
                <h4 class="text-lg font-semibold text-gray-800 dark:text-white">Tambah Barang</h4>
                <button type="button" @click="createModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">✕</button>
            </div>

            <form action="{{ route('barang.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Kode Barang</label>
                    <input type="text" name="kode" value="{{ old('kode') }}" required class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Barang</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>
                
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Stok</label>
                    <input type="number" name="stok" min="0" value="{{ old('stok', 0) }}" required class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="createModalOpen = false" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-300">Batal</button>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Update Barang -->
    <div
        x-show="editModalOpen"
        x-cloak
        @keydown.escape.window="editModalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
    >
        <div @click.outside="editModalOpen = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-lg dark:border-gray-800 dark:bg-gray-900">
            <div class="mb-4 flex items-center justify-between">
                <h4 class="text-lg font-semibold text-gray-800 dark:text-white">Update Barang</h4>
                <button type="button" @click="editModalOpen = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">✕</button>
            </div>

            <form :action="editForm.action" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Kode Barang</label>
                    <input type="text" name="kode" x-model="editForm.kode" required class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Barang</label>
                    <input type="text" name="nama" x-model="editForm.nama" required class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Stok</label>
                    <input type="number" name="stok" min="0" x-model="editForm.stok" required class="h-10 w-full rounded-lg border border-gray-300 px-3 text-sm dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editModalOpen = false" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:text-gray-300">Batal</button>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection