@extends('layout.admin')

@section('content')
<div class="w-full p-4 sm:p-6">
    <h3 class="text-xl sm:text-2xl font-semibold text-gray-800 mb-4">Stok Masuk</h3>

    <!-- Filter Section -->
    <div class="bg-white shadow-md rounded-lg border border-gray-200 p-4 mb-4">
        <form action="" method="GET">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                    <div id="date-range-picker" date-rangepicker class="flex flex-col sm:flex-row sm:items-center gap-2">
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                                </svg>
                            </div>
                            <input id="datepicker-range-start" name="start" type="text" value="{{ request('start') }}" class="block w-full ps-9 pe-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" placeholder="Tanggal mulai">
                        </div>
                        <span class="hidden sm:inline text-body text-sm">to</span>
                        <div class="relative">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                                </svg>
                            </div>
                            <input id="datepicker-range-end" name="end" type="text" value="{{ request('end') }}" class="block w-full ps-9 pe-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" placeholder="Tanggal akhir">
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit" class="shrink-0 whitespace-nowrap text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                            Terapkan
                        </button>
                        <a href="{{ route('admin.stokm.index') }}" class="shrink-0 inline-flex items-center justify-center text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                            Reset
                        </a>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.pdf-stok_masuk', ['start' => request('start'), 'end' => request('end')]) }}" class="flex-1 sm:flex-none inline-flex items-center justify-center text-white bg-purple-500 hover:bg-purple-600 focus:ring-4 focus:ring-purple-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                        Print PDF
                    </a>
                    <a href="{{ route('admin.stokm.create') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center text-white bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                        Add Stok Masuk
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Table Section — Desktop -->
    <div class="hidden sm:block relative overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-sm text-gray-700 bg-gray-50 border-b border-t border-gray-200">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">#</th>
                    <th scope="col" class="px-6 py-3 font-medium">Tanggal</th>
                    <th scope="col" class="px-6 py-3 font-medium">Nama Produk</th>
                    <th scope="col" class="px-6 py-3 font-medium">Quantity</th>
                    <th scope="col" class="px-6 py-3 font-medium">Harga Beli</th>
                    <th scope="col" class="px-6 py-3 font-medium">Total Harga</th>
                    <th scope="col" class="px-6 py-3 font-medium">Keterangan</th>
                    <th scope="col" class="px-6 py-3 font-medium">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stokMasuk as $data)
                    <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ ($stokMasuk->currentPage() - 1) * $stokMasuk->perPage() + $loop->iteration }}
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $data->tanggal_masuk }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $data->produk->nama_produk }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $data->quantity }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">Rp. {{ number_format($data->harga_beli, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">Rp. {{ number_format($data->total_harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-gray-900">
                            @if ($data->keterangan == null)
                                <span class="px-2 py-1 font-medium rounded-sm text-white bg-yellow-400">Tidak Ada Keterangan</span>
                            @else
                                {{ Str::limit($data->keterangan, 20) }}
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.stokm.edit', $data->id) }}" class="font-medium text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.stokm.destroy', $data->id) }}" method="POST" class="inline">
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
                            <span class="text-gray-500 text-base">Tidak Ada Stok Masuk</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Card Section — Mobile -->
    <div class="sm:hidden space-y-3">
        @forelse ($stokMasuk as $data)
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-4">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <span class="text-xs text-gray-400 block mb-0.5">#{{ ($stokMasuk->currentPage() - 1) * $stokMasuk->perPage() + $loop->iteration }} · {{ $data->tanggal_masuk }}</span>
                        <p class="text-sm font-semibold text-gray-800">{{ $data->produk->nama_produk }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">Qty: {{ $data->quantity }}</p>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="text-xs font-semibold text-gray-700">Rp. {{ number_format($data->harga_beli, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-500">Total: Rp. {{ number_format($data->total_harga, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="mt-1">
                    @if ($data->keterangan == null)
                        <span class="px-2 py-1 text-xs font-medium rounded-sm text-white bg-yellow-400">Tidak Ada Keterangan</span>
                    @else
                        <p class="text-xs text-gray-500">{{ Str::limit($data->keterangan, 40) }}</p>
                    @endif
                </div>
                <div class="mt-3 flex items-center gap-3 border-t border-gray-100 pt-2">
                    <a href="{{ route('admin.stokm.edit', $data->id) }}" class="text-sm font-medium text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.stokm.destroy', $data->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure??')" class="text-sm font-medium text-red-600 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-8 text-center">
                <span class="text-gray-500 text-base">Tidak Ada Stok Masuk</span>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $stokMasuk->links() }}
    </div>
</div>
@endsection
