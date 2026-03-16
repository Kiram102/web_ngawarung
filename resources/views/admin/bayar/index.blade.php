@extends('layout.admin')

@section('content')
<div class="w-full p-4 sm:p-6">
    <h3 class="text-xl sm:text-2xl font-semibold text-gray-800 mb-4">Bayar Hutang</h3>

    <!-- Search & Filter Section -->
    <div class="bg-white shadow-md rounded-lg border border-gray-200 p-4 mb-4">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <form action="{{ route('admin.bayar.index') }}" method="GET" class="flex items-center gap-2">
                <div class="relative flex-1 sm:flex-none">
                    <label for="input-group-1" class="sr-only">Search</label>
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="text" id="input-group-1" name="search" value="{{ request('search') ?? '' }}" class="block w-full sm:w-72 ps-9 pe-3 py-2 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm placeholder:text-gray-500" placeholder="Search">
                </div>
                <button type="submit" class="shrink-0 whitespace-nowrap text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                    Terapkan
                </button>
                <a href="{{ route('admin.bayar.index') }}" class="shrink-0 inline-flex items-center justify-center text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                    Reset
                </a>
            </form>

            <a href="{{ route('admin.bayar.create') }}" class="shrink-0 inline-flex items-center justify-center text-white bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                Bayar Hutang
            </a>
        </div>
    </div>

    <!-- Table Section — Desktop -->
    <div class="hidden sm:block relative overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <thead class="text-sm text-gray-700 bg-gray-50 border-b border-t border-gray-200">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">#</th>
                    <th scope="col" class="px-6 py-3 font-medium">Nama</th>
                    <th scope="col" class="px-6 py-3 font-medium">Type</th>
                    <th scope="col" class="px-6 py-3 font-medium">Hutang Saat Ini</th>
                    <th scope="col" class="px-6 py-3 font-medium">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bayar as $data)
                    <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ ($bayar->currentPage() - 1) * $bayar->perPage() + $loop->iteration }}
                        </td>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ $data->pelanggan->nama }}
                        </th>
                        <td class="px-6 py-4">
                            @if ($data->pelanggan->total_hutang == 0)
                                <span class="px-2 py-1 font-medium rounded-sm text-white bg-green-400">Lunas</span>
                            @else
                                <span class="px-2 py-1 font-medium rounded-sm text-white bg-yellow-400">Menyicil</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if ($data->pelanggan->total_hutang == 0)
                                <span class="px-2 py-1 font-medium rounded-sm text-white bg-purple-400">Tidak Ada Hutang</span>
                            @else
                                <span class="px-2 py-1 font-medium rounded-sm text-white bg-red-400">Rp. {{ number_format($data->pelanggan->total_hutang, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.bayar.show', $data->pelanggan_id) }}" class="font-medium text-blue-600 hover:underline">Show Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center px-6 py-8">
                            <span class="text-gray-500 text-base">Tidak Ada Bayar Hutang</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Card Section — Mobile -->
    <div class="sm:hidden space-y-3">
        @forelse ($bayar as $data)
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-4">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <span class="text-xs text-gray-400 block mb-0.5">#{{ ($bayar->currentPage() - 1) * $bayar->perPage() + $loop->iteration }}</span>
                        <p class="text-sm font-semibold text-gray-800">{{ $data->pelanggan->nama }}</p>
                        <div class="mt-1">
                            @if ($data->pelanggan->total_hutang == 0)
                                <span class="px-2 py-1 text-xs font-medium rounded-sm text-white bg-green-400">Lunas</span>
                            @else
                                <span class="px-2 py-1 text-xs font-medium rounded-sm text-white bg-yellow-400">Menyicil</span>
                            @endif
                        </div>
                    </div>
                    <div class="shrink-0 text-right">
                        @if ($data->pelanggan->total_hutang == 0)
                            <span class="px-2 py-1 text-xs font-medium rounded-sm text-white bg-purple-400">Tidak Ada Hutang</span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium rounded-sm text-white bg-red-400">Rp. {{ number_format($data->pelanggan->total_hutang, 0, ',', '.') }}</span>
                        @endif
                    </div>
                </div>
                <div class="mt-3 border-t border-gray-100 pt-2">
                    <a href="{{ route('admin.bayar.show', $data->pelanggan_id) }}" class="text-sm font-medium text-blue-600 hover:underline">Show Detail</a>
                </div>
            </div>
        @empty
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-8 text-center">
                <span class="text-gray-500 text-base">Tidak Ada Bayar Hutang</span>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $bayar->links() }}
    </div>
</div>
@endsection
