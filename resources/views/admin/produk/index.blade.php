@extends('layout.admin')

@section('content')
<div class="w-full p-4 sm:p-6">
    <h3 class="text-xl sm:text-2xl font-semibold text-gray-800 mb-4">Produk</h3>

    <!-- Search & Action Section -->
<!-- Search & Action Section -->
    <div class="bg-white shadow-md rounded-lg border border-gray-200 p-4 mb-4">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <!-- Search + Reset -->
            <div class="flex items-center gap-2">
                <form action="{{ route('admin.produk.index') }}" method="GET" class="flex-1 sm:flex-none">
                    <label for="input-group-1" class="sr-only">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                            </svg>
                        </div>
                        <input type="text" id="input-group-1" name="search" value="{{ request('search') ?? '' }}" class="block w-full sm:w-72 ps-9 pe-3 py-2 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm placeholder:text-gray-500" placeholder="Search">
                    </div>
                </form>
                <a href="{{ route('admin.produk.index') }}" class="shrink-0 inline-flex items-center justify-center text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                    Reset
                </a>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.barcodeall') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center text-white bg-purple-500 hover:bg-purple-600 focus:ring-4 focus:ring-purple-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                    Print All Barcode
                </a>
                <a href="{{ route('admin.produk.create') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center text-white bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                    + Add Produk
                </a>
            </div>
        </div>
    </div>

    <!-- Table Section — Desktop -->
    <div class="hidden sm:block relative overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-sm text-gray-700 bg-gray-50 border-b border-t border-gray-200">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">#</th>
                    <th scope="col" class="px-6 py-3 font-medium">Gambar</th>
                    <th scope="col" class="px-6 py-3 font-medium">Produk</th>
                    <th scope="col" class="px-6 py-3 font-medium">Kategori</th>
                    <th scope="col" class="px-6 py-3 font-medium">Barcode</th>
                    <th scope="col" class="px-6 py-3 font-medium">Stok</th>
                    <th scope="col" class="px-6 py-3 font-medium">Harga</th>
                    <th scope="col" class="px-6 py-3 font-medium">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produk as $data)
                    <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ ($produk->currentPage() - 1) * $produk->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-6 py-4">
                            <img class="w-10 h-10 rounded-full object-cover" src="{{ asset('storage/' . $data->gambar) }}" alt="{{ $data->nama_produk }}">
                        </td>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ $data->nama_produk }}
                        </th>
                        <td class="px-6 py-4 text-gray-900">{{ $data->kategori->nama_kategori }}</td>
                        <td class="px-6 py-4 text-gray-900">{{ $data->barcode }}</td>
                        <td class="px-6 py-4 text-gray-900">
                            @if ($data->stok == 0)
                                <span class="px-2 py-1 font-medium rounded-sm text-white bg-red-400">Stok Kosong</span>
                            @else
                                <span class="px-2 py-1 font-medium rounded-sm text-white bg-green-400">{{ $data->stok }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-900">Rp. {{ number_format($data->harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.produk.edit', $data->id) }}" class="font-medium text-blue-600 hover:underline">Edit</a>
                                <a href="{{ route('admin.barcodesingle', $data->id) }}" class="font-medium text-purple-600 hover:underline">Print</a>
                                <form action="{{ route('admin.produk.destroy', $data->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure??')" class="font-medium text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center px-6 py-8">
                            <span class="text-gray-500 text-base">Tidak Ada Produk</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Card Section — Mobile -->
    <div class="sm:hidden space-y-3">
        @forelse ($produk as $data)
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-4">
                <div class="flex items-start gap-3">
                    <!-- Gambar -->
                    <img class="w-14 h-14 rounded-lg object-cover shrink-0" src="{{ asset('storage/' . $data->gambar) }}" alt="{{ $data->nama_produk }}">

                    <!-- Info -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="text-xs text-gray-400">#{{ ($produk->currentPage() - 1) * $produk->perPage() + $loop->iteration }}</span>
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ $data->nama_produk }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $data->kategori->nama_kategori }}</p>
                            </div>
                            @if ($data->stok == 0)
                                <span class="shrink-0 px-2 py-1 text-xs font-medium rounded-sm text-white bg-red-400">Stok Kosong</span>
                            @else
                                <span class="shrink-0 px-2 py-1 text-xs font-medium rounded-sm text-white bg-green-400">Stok: {{ $data->stok }}</span>
                            @endif
                        </div>

                        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-gray-500">
                            <span>🔖 {{ $data->barcode }}</span>
                            <span class="font-semibold text-gray-700">Rp. {{ number_format($data->harga, 0, ',', '.') }}</span>
                        </div>

                        <!-- Actions -->
                        <div class="mt-3 flex items-center gap-3 border-t border-gray-100 pt-2">
                            <a href="{{ route('admin.produk.edit', $data->id) }}" class="text-sm font-medium text-blue-600 hover:underline">Edit</a>
                            <a href="{{ route('admin.barcodesingle', $data->id) }}" class="text-sm font-medium text-purple-600 hover:underline">Print</a>
                            <form action="{{ route('admin.produk.destroy', $data->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure??')" class="text-sm font-medium text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-8 text-center">
                <span class="text-gray-500 text-base">Tidak Ada Produk</span>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $produk->links() }}
    </div>
</div>
@endsection
