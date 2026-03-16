@extends('layout.admin')
@section('content')
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-4xl lg:py-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Edit Pelanggan</h2>
            <form action="{{ route('admin.pelanggan.update',$pelanggan->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="grid gap-4 grid-cols-1 md:grid-cols-2 md:gap-6">
                    <div>
                        <label for="nama" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Pelanggan</label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $pelanggan->nama ?? '') }}"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="Masukan Nama">
                        @error('nama')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="w-full">
                        <label for="telepon" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Telepon Pelanggan</label>
                        <input type="number" name="telepon" id="telepon" value="{{ old('telepon', $pelanggan->telepon ?? '') }}"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="Nomor Telepon">
                        @error('telepon')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="alamat" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Alamat</label>
                        <textarea id="alamat" rows="8" name="alamat"
                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-sm border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="Masukan alamat">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
                        @error('alamat')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-emerald-700 rounded-sm focus:ring-4 focus:ring-emerald-200 dark:focus:ring-emerald-900 hover:bg-emerald-800">
                    Edit Pelanggan
                </button>
                <a href="{{ route('admin.pelanggan.index') }}"
                    class="text-white cursor-pointer bg-warning box-border border border-transparent hover:bg-warning-strong focus:ring-4 focus:ring-warning-medium shadow-xs font-medium leading-5 rounded-sm text-sm px-4 py-2.5 focus:outline-none">Back</a>
            </form>
        </div>
    </section>
@endsection
