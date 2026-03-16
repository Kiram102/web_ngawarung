@extends('layout.admin')

@section('content')
<div class="w-full p-4 sm:p-6">
    <h3 class="text-xl sm:text-2xl font-semibold text-gray-800 mb-4">Pelanggan</h3>

    <!-- Search & Filter Section -->
    <div class="bg-white shadow-md rounded-lg border border-gray-200 p-4 mb-4">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <!-- Search + Filter + Reset -->
            <form action="{{ route('admin.pelanggan.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                <div class="flex items-center gap-2">
                    <label for="input-group-1" class="sr-only">Search</label>
                    <div class="relative flex-1 sm:flex-none">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                            </svg>
                        </div>
                        <input type="text" id="input-group-1" name="search" value="{{ request('search') ?? '' }}" class="block w-full sm:w-48 ps-9 pe-3 py-2 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm placeholder:text-gray-500" placeholder="Search">
                    </div>

                    <a href="{{ route('admin.pelanggan.index') }}" class="shrink-0 inline-flex items-center justify-center text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                        Reset
                    </a>
                </div>

                <div class="flex items-center gap-2">
                    <select name="hutang" class="flex-1 sm:flex-none block pl-2 pr-8 py-2 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                        <option value="">Semua Status</option>
                        <option value="ada" {{ request('hutang') == 'ada' ? 'selected' : '' }}>Punya Hutang</option>
                        <option value="lunas" {{ request('hutang') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>

                    <button type="submit" class="shrink-0 inline-flex items-center justify-center text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                        Filter
                    </button>
                </div>
            </form>

            <!-- Action Buttons -->
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.pdf-pelanggan',['search' => request('search'), 'hutang' => request('hutang')]) }}" class="flex-1 sm:flex-none inline-flex items-center justify-center text-white bg-purple-500 hover:bg-purple-600 focus:ring-4 focus:ring-purple-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                    Print PDF
                </a>
                <a href="{{ route('admin.pelanggan.create') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center text-white bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 font-medium rounded-sm text-sm px-3 py-2 focus:outline-none">
                    Add Pelanggan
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
                    <th scope="col" class="px-6 py-3 font-medium">Nama</th>
                    <th scope="col" class="px-6 py-3 font-medium">Telepon</th>
                    <th scope="col" class="px-6 py-3 font-medium">Alamat</th>
                    <th scope="col" class="px-6 py-3 font-medium">Total Hutang</th>
                    <th scope="col" class="px-6 py-3 font-medium">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelanggan as $data)
                    <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ ($pelanggan->currentPage() - 1) * $pelanggan->perPage() + $loop->iteration }}
                        </td>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $data->nama }}</th>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $data->telepon }}</th>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $data->alamat }}</th>
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            @if ($data->total_hutang == 0)
                                <span class="px-2 py-1 font-medium rounded-sm text-white bg-green-400">Tidak Ada Hutang</span>
                            @else
                                <span class="px-2 py-1 font-medium rounded-sm text-white bg-red-400">Rp. {{ number_format($data->total_hutang, 0, ',', '.') }}</span>
                            @endif
                        </th>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.pelanggan.edit', $data->id) }}" class="font-medium text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.pelanggan.destroy', $data->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure??')" class="font-medium text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center px-6 py-8">
                            <span class="text-gray-500 text-base">Tidak Ada Pelanggan</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Card Section — Mobile -->
    <div class="sm:hidden space-y-3">
        @forelse ($pelanggan as $data)
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-4">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <span class="text-xs text-gray-400 block mb-0.5">#{{ ($pelanggan->currentPage() - 1) * $pelanggan->perPage() + $loop->iteration }}</span>
                        <p class="text-sm font-semibold text-gray-800">{{ $data->nama }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $data->telepon }}</p>
                        <p class="text-xs text-gray-500 mt-0.5 truncate">{{ $data->alamat }}</p>
                    </div>
                    <div class="shrink-0">
                        @if ($data->total_hutang == 0)
                            <span class="px-2 py-1 text-xs font-medium rounded-sm text-white bg-green-400">Lunas</span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium rounded-sm text-white bg-red-400">Rp. {{ number_format($data->total_hutang, 0, ',', '.') }}</span>
                        @endif
                    </div>
                </div>
                <div class="mt-3 flex items-center gap-3 border-t border-gray-100 pt-2">
                    <a href="{{ route('admin.pelanggan.edit', $data->id) }}" class="text-sm font-medium text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.pelanggan.destroy', $data->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure??')" class="text-sm font-medium text-red-600 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-8 text-center">
                <span class="text-gray-500 text-base">Tidak Ada Pelanggan</span>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $pelanggan->links() }}
    </div>
</div>
@endsection
