@extends('layout.admin')

@section('content')
<div class="w-full p-4 sm:p-6">
    <h3 class="text-xl sm:text-2xl font-semibold text-gray-800 mb-4">Hutang</h3>

    <!-- Search & Filter Section -->
<!-- Search & Filter Section -->
    <div class="bg-white shadow-md rounded-lg border border-gray-200 p-4 mb-4">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
            <form action="{{ route('admin.hutang.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2 flex-wrap">
                <!-- Date Range Picker -->
                <div id="date-range-picker" date-rangepicker class="flex flex-col sm:flex-row sm:items-center gap-2">
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                            </svg>
                        </div>
                        <input id="datepicker-range-start" name="start" type="text" value="{{ request('start') }}" class="block w-full ps-9 pe-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Select date start">
                    </div>

                    <span class="hidden sm:inline mx-2 text-body">to</span>

                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                            </svg>
                        </div>
                        <input id="datepicker-range-end" name="end" type="text" value="{{ request('end') }}" class="block w-full ps-9 pe-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="Select date end">
                    </div>
                </div>

                <!-- Search -->
                <div class="relative">
                    <label for="input-group-1" class="sr-only">Search</label>
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="text" id="input-group-1" name="search" value="{{ request('search') ?? '' }}" class="block w-full max-w-96 ps-9 pe-3 py-2 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm placeholder:text-gray-500" placeholder="Search">
                </div>

                <!-- Apply & Reset -->
                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 sm:flex-none whitespace-nowrap text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                        Terapkan
                    </button>
                    <a href="{{ route('admin.hutang.index') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                        Reset
                    </a>
                </div>
            </form>

            <!-- Add Button -->
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.hutang.create') }}" class="w-full sm:w-auto shrink-0 inline-flex items-center justify-center text-white bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                    Add Hutang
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
                    <th scope="col" class="px-6 py-3 font-medium">Tanggal</th>
                    <th scope="col" class="px-6 py-3 font-medium">Nama</th>
                    <th scope="col" class="px-6 py-3 font-medium">Nama Produk</th>
                    <th scope="col" class="px-6 py-3 font-medium">Quantity</th>
                    <th scope="col" class="px-6 py-3 font-medium">Total Hutang</th>
                    <th scope="col" class="px-6 py-3 font-medium">Keterangan</th>
                    <th scope="col" class="px-6 py-3 font-medium">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($hutang as $data)
                    <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ ($hutang->currentPage() - 1) * $hutang->perPage() + $loop->iteration }}
                        </td>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $data->tanggal_hutang }}</th>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $data->pelanggan->nama }}</th>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $data->nama_produk }}</th>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            <span class="px-2 py-1 font-medium rounded-sm text-white bg-green-400">{{ $data->quantity }}</span>
                        </th>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            <span class="px-2 py-1 font-medium rounded-sm text-white bg-red-400">Rp. {{ number_format($data->total_hutang, 0, ',', '.') }}</span>
                        </th>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            @if ($data->keterangan == null)
                                <span class="px-2 py-1 font-medium rounded-sm text-white bg-yellow-400">Tidak Ada Keterangan</span>
                            @else
                                {{ Str::limit($data->keterangan, 20) }}
                            @endif
                        </th>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.hutang.edit', $data->id) }}" class="font-medium text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.hutang.destroy', $data->id) }}" method="POST" class="inline">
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
                            <span class="text-gray-500 text-base">Tidak Ada Hutang</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Card Section — Mobile -->
    <div class="sm:hidden space-y-3">
        @forelse ($hutang as $data)
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-4">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <span class="text-xs text-gray-400 block mb-0.5">#{{ ($hutang->currentPage() - 1) * $hutang->perPage() + $loop->iteration }} · {{ $data->tanggal_hutang }}</span>
                        <p class="text-sm font-semibold text-gray-800">{{ $data->pelanggan->nama }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $data->nama_produk }}</p>
                    </div>
                    <span class="shrink-0 px-2 py-1 text-xs font-medium rounded-sm text-white bg-red-400">
                        Rp. {{ number_format($data->total_hutang, 0, ',', '.') }}
                    </span>
                </div>

                <div class="mt-2 flex items-center gap-2 flex-wrap">
                    <span class="px-2 py-1 text-xs font-medium rounded-sm text-white bg-green-400">Qty: {{ $data->quantity }}</span>
                    @if ($data->keterangan == null)
                        <span class="px-2 py-1 text-xs font-medium rounded-sm text-white bg-yellow-400">Tidak Ada Keterangan</span>
                    @else
                        <span class="text-xs text-gray-500">{{ Str::limit($data->keterangan, 30) }}</span>
                    @endif
                </div>

                <div class="mt-3 flex items-center gap-3 border-t border-gray-100 pt-2">
                    <a href="{{ route('admin.hutang.edit', $data->id) }}" class="text-sm font-medium text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.hutang.destroy', $data->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure??')" class="text-sm font-medium text-red-600 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-8 text-center">
                <span class="text-gray-500 text-base">Tidak Ada Hutang</span>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $hutang->links() }}
    </div>
</div>
@endsection
