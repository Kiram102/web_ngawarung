@extends('layout.admin')
@section('content')
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-4xl lg:py-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Edit Keuangan</h2>
            <form action="{{ route('admin.manajemen.update', $manajemen->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid gap-4 grid-cols-1 md:grid-cols-3 md:gap-6">
                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal</label>
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                                </svg>
                            </div>
                            <input datepicker name="tanggal" value="{{ old('tanggal', $manajemen->tanggal ?? '') }}" datepicker-format="yyyy-mm-dd" id="default-datepicker" type="text"
                                class="block w-full ps-9 pe-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="Select date">
                        </div>
                        @error('tanggal')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="type" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Type</label>
                        <select id="type" name="type"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            <option disabled>Select Type</option>
                            <option value="masuk" {{ old('type', $manajemen->type) == 'masuk' ? 'selected' : '' }}>Uang Masuk</option>
                            <option value="keluar" {{ old('type', $manajemen->type) == 'keluar' ? 'selected' : '' }}>Uang Keluar</option>
                        </select>
                        @error('type')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="w-full">
                        <label for="uang" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Uang</label>
                        <input type="number" value="{{ number_format($manajemen->uang ?? 0, 0, ',', '') }}" name="uang" id="uang"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="Masukan Uang">
                        @error('uang')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="w-full md:col-span-3">
                        <label for="message" class="block mb-2.5 text-sm font-medium text-heading">Keterangan</label>
                        <textarea id="message" name="keterangan" rows="4"
                            class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full p-3.5 shadow-xs placeholder:text-body"
                            placeholder="Keterangan Keuangan">{{ old('keterangan', $manajemen->keterangan ?? '') }}</textarea>
                        @error('keterangan')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-emerald-700 rounded-sm focus:ring-4 focus:ring-emerald-200 dark:focus:ring-emerald-900 hover:bg-emerald-800">
                    Edit Keuangan
                </button>
                <a href="{{ route('admin.manajemen.index') }}"
                    class="text-white cursor-pointer bg-warning box-border border border-transparent hover:bg-warning-strong focus:ring-4 focus:ring-warning-medium shadow-xs font-medium leading-5 rounded-sm text-sm px-4 py-2.5 focus:outline-none">Back</a>
            </form>
        </div>
    </section>
@endsection
