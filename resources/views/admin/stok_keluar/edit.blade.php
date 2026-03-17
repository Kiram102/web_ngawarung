@extends('layout.admin')
@section('content')
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-4xl lg:py-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Edit Stok Keluar</h2>
            <form action="{{ route('admin.stokk.update', $stokKeluar->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                    <div>
                        <label for="produk" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                            Produk</label>
                        <select id="produk" name="produk_id" readonly
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">

                            <option value="{{ $stokKeluar->produk_id }}" selected>
                                {{ $stokKeluar->produk->nama_produk }}

                            </option>
                        </select>

                        @error('produk_id')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="default-datepicker"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Tanggal Keluar</label>

                        <div class="relative w-full">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                                </svg>
                            </div>
                            <input datepicker datepicker-format="yyyy-mm-dd"
                                value="{{ old('tanggal_keluar', $stokKeluar->tanggal_keluar ?? '') }}"
                                name="tanggal_keluar" id="default-datepicker" type="text"
                                class="block w-full ps-9 pe-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-sm  focus:ring-brand focus:border-brand px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="Select date">
                        </div>

                        @error('tanggal_keluar')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="w-full">
                        <label for="quantity"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Quantity</label>
                        <input type="number" name="quantity" value="{{ old('quantity', $stokKeluar->quantity ?? '') }}"
                            id="quantity"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="Masukan Quantity">
                        @error('quantity')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>


                    <div>
                        <label for="jenis_keluar" class="block mb-2.5 text-sm font-medium text-heading">Jenis Keluar</label>
                        <select id="jenis_keluar" name="jenis_keluar"
                            class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-sm focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                            <option selected disabled>Pilih Jenis Keluar</option>
                            <option value="hilang"
                                {{ old('jenis_keluar', $stokKeluar->jenis_keluar) == 'hilang' ? 'selected' : '' }}>hilang
                            </option>
                            <option value="rusak"
                                {{ old('jenis_keluar', $stokKeluar->jenis_keluar) == 'rusak' ? 'selected' : '' }}>rusak
                            </option>
                            <option value="terjual"
                                {{ old('jenis_keluar', $stokKeluar->jenis_keluar) == 'terjual' ? 'selected' : '' }}>terjual
                            </option>
                            <option value="lainnya"
                                {{ old('jenis_keluar', $stokKeluar->jenis_keluar) == 'lainnya' ? 'selected' : '' }}>lainnya
                            </option>
                        </select>
                        @error('jenis_keluar')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="keterangan"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Keterangan</label>
                        <textarea id="keterangan" rows="8" name="keterangan"
                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-sm border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="Masukan Keterangan">{{ old('keterangan', $stokKeluar->keterangan ?? '') }}</textarea>

                        @error('keterangan')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-emerald-700 rounded-sm focus:ring-4 focus:ring-emerald-200 dark:focus:ring-emerald-900 hover:bg-emerald-800">
                    Edit Stok Keluar
                </button>
                <a href="{{ route('admin.stokk.index') }}"
                    class="text-white cursor-pointer bg-warning box-border border border-transparent hover:bg-warning-strong focus:ring-4 focus:ring-warning-medium shadow-xs font-medium leading-5 rounded-sm text-sm px-4 py-2.5 focus:outline-none">Back</a>
            </form>
        </div>
    </section>
@endsection
