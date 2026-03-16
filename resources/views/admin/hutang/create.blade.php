@extends('layout.admin')
@section('content')
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-4xl lg:py-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Tambah Hutang</h2>
            <form action="{{ route('admin.hutang.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-4 grid-cols-1 md:grid-cols-2 md:gap-6">
                    <!-- Nama Pelanggan -->
                    <div>
                        <label for="pelanggan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Pelanggan</label>
                        <select id="pelanggan" name="pelanggan_id"
                            class="bg-gray-50 select2 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            <option value="">Pilih Pelanggan</option>
                            @foreach ($pelanggan as $data)
                                <option value="{{ $data->id }}" {{ old('pelanggan_id') == $data->id ? 'selected' : '' }}>{{ $data->nama }} - {{ $data->telepon }}</option>
                            @endforeach
                        </select>
                        @error('pelanggan_id')
                            <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal -->
                    <div>
                        <label for="default-datepicker" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal</label>
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                                </svg>
                            </div>
                            <input datepicker name="tanggal_hutang" datepicker-format="yyyy-mm-dd" id="default-datepicker" type="text" value="{{ old('tanggal_hutang') }}"
                                class="block w-full ps-9 pe-3 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-blue-500 focus:border-blue-500 shadow-sm placeholder:text-gray-400"
                                placeholder="Pilih tanggal">
                        </div>
                        @error('tanggal_hutang')
                            <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Daftar Produk (Dynamic) -->
                    <div class="md:col-span-2">
                        <div class="flex justify-between items-center mb-4">
                            <label class="block text-sm font-medium text-gray-900 dark:text-white">Daftar Produk</label>
                            <button type="button" id="tambahProduk"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-sm hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 disabled:bg-gray-400 disabled:cursor-not-allowed">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Tambah Produk
                            </button>
                        </div>

                        <div id="produkContainer" class="space-y-4">
                            <div class="produk-item border border-gray-300 rounded-sm p-4 bg-gray-50">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-sm font-medium text-gray-700">Produk #1</span>
                                    <button type="button" class="hapus-produk hidden text-red-600 hover:text-red-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Produk</label>
                                        <select name="produk_id[]" class="produk-select select2 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                            <option value="">Pilih Produk</option>
                                            @foreach ($produk as $data)
                                                <option value="{{ $data->id }}" data-harga="{{ $data->harga }}">
                                                    {{ $data->nama_produk }} - Stok: {{ $data->stok }} - Rp {{ number_format($data->harga, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Quantity</label>
                                        <input type="number" name="quantity[]" class="quantity-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                            placeholder="0" min="1" value="1">
                                    </div>
                                </div>

                                <input type="hidden" name="harga_produk[]" class="harga-produk" value="0">

                                <div class="mt-3 text-right">
                                    <span class="text-sm text-gray-600">Subtotal: </span>
                                    <span class="subtotal-text text-lg font-semibold text-gray-900">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        @error('produk_id')
                            <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Total Hutang -->
                    <div class="md:col-span-2">
                        <label for="total_hutang" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Total Hutang</label>
                        <input type="text" readonly name="total_hutang" id="total_hutang" value="Rp 0"
                            class="bg-gray-100 border border-gray-300 text-gray-900 text-lg font-bold rounded-sm focus:ring-blue-500 focus:border-blue-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                            placeholder="Total Hutang">
                        <input type="hidden" name="total_hutang_value" id="total_hutang_value" value="0">
                        @error('total_hutang')
                            <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Keterangan -->
                    <div class="md:col-span-2">
                        <label for="keterangan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Keterangan</label>
                        <textarea id="keterangan" rows="4" name="keterangan"
                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-sm border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                            placeholder="Masukan keterangan (opsional)">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-emerald-600 rounded-sm focus:ring-4 focus:ring-emerald-200 dark:focus:ring-emerald-900 hover:bg-emerald-700">
                    Simpan Hutang
                </button>
                <a href="{{ route('admin.hutang.index') }}"
                    class="text-white cursor-pointer bg-warning box-border border border-transparent hover:bg-warning-strong focus:ring-4 focus:ring-warning-medium shadow-xs font-medium leading-5 rounded-sm text-sm px-4 py-2.5 focus:outline-none">Back</a>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    let produkCounter = 1;
    const maxProduk = {{ count($produk) }};
    const produkData = {!! json_encode($produk) !!};

    document.addEventListener('DOMContentLoaded', function() {
        initializeSelect2();
        cekButtonTambahProduk();

        document.getElementById('tambahProduk').addEventListener('click', function() {
            tambahProdukBaru();
        });

        document.getElementById('produkContainer').addEventListener('click', function(e) {
            if (e.target.closest('.hapus-produk')) {
                const item = e.target.closest('.produk-item');
                item.remove();
                updateNomorProduk();
                hitungTotalHutang();
                cekButtonTambahProduk();
                updateDisabledOptions();
            }
        });

        document.getElementById('produkContainer').addEventListener('input', function(e) {
            if (e.target.classList.contains('quantity-input')) {
                const item = e.target.closest('.produk-item');
                updateSubtotal(item);
            }
        });
    });

    function initializeSelect2() {
        if (!$('#pelanggan').data('select2')) {
            $('#pelanggan').select2({
                placeholder: 'Pilih Pelanggan',
                allowClear: true,
                width: '100%'
            });
        }

        $('.produk-select').each(function() {
            if ($(this).data('select2')) {
                $(this).select2('destroy');
            }
        });

        $('.produk-select').select2({
            placeholder: 'Pilih Produk',
            allowClear: true,
            width: '100%'
        });

        $('.produk-select').off('change').on('change', function() {
            updateHargaProduk(this);
            updateDisabledOptions();
        });
    }

    function getSelectedProdukIds() {
        const selectedIds = [];
        document.querySelectorAll('.produk-select').forEach(select => {
            const value = select.value;
            if (value) selectedIds.push(value);
        });
        return selectedIds;
    }

    function updateDisabledOptions() {
        const selectedIds = getSelectedProdukIds();

        document.querySelectorAll('.produk-select').forEach(select => {
            const currentValue = select.value;
            Array.from(select.options).forEach(option => {
                if (option.value && option.value !== currentValue) {
                    option.disabled = selectedIds.includes(option.value);
                }
            });
        });

        $('.produk-select').each(function() {
            const $this = $(this);
            const currentVal = $this.val();

            if ($this.data('select2')) $this.select2('destroy');

            $this.select2({ placeholder: 'Pilih opsi', allowClear: true, width: '100%' });

            if (currentVal) {
                $this.val(currentVal).trigger('change.select2');
                updateHargaProduk($this[0]);
            }
        });
    }

    function cekButtonTambahProduk() {
        const jumlahProdukItem = document.querySelectorAll('.produk-item').length;
        const button = document.getElementById('tambahProduk');
        if (jumlahProdukItem >= maxProduk) {
            button.disabled = true;
            button.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            button.disabled = false;
            button.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }

    function tambahProdukBaru() {
        const jumlahProdukItem = document.querySelectorAll('.produk-item').length;
        if (jumlahProdukItem >= maxProduk) {
            Swal.fire({ title: 'Perhatian!', text: 'Maksimal produk yang bisa ditambahkan adalah ' + maxProduk, icon: 'warning' });
            return;
        }

        produkCounter++;

        let produkOptions = '<option value="">Pilih Produk</option>';
        if (produkData && produkData.length > 0) {
            produkData.forEach(function(produk) {
                const hargaFormatted = new Intl.NumberFormat('id-ID').format(produk.harga);
                produkOptions += `<option value="${produk.id}" data-harga="${produk.harga}">${produk.nama_produk} - Stok: ${produk.stok} - Rp ${hargaFormatted}</option>`;
            });
        }

        const template = `
            <div class="produk-item border border-gray-300 rounded-sm p-4 bg-gray-50">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-sm font-medium text-gray-700">Produk #${produkCounter}</span>
                    <button type="button" class="hapus-produk text-red-600 hover:text-red-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900">Produk</label>
                        <select name="produk_id[]" class="produk-select select2 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            ${produkOptions}
                        </select>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900">Quantity</label>
                        <input type="number" name="quantity[]" class="quantity-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                            placeholder="0" min="1" value="1">
                    </div>
                </div>
                <input type="hidden" name="harga_produk[]" class="harga-produk" value="0">
                <div class="mt-3 text-right">
                    <span class="text-sm text-gray-600">Subtotal: </span>
                    <span class="subtotal-text text-lg font-semibold text-gray-900">Rp 0</span>
                </div>
            </div>
        `;

        document.getElementById('produkContainer').insertAdjacentHTML('beforeend', template);
        initializeSelect2();
        updateTombolHapus();
        cekButtonTambahProduk();
        updateDisabledOptions();
    }

    function updateHargaProduk(selectElement) {
        const item = selectElement.closest('.produk-item');
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const harga = selectedOption.getAttribute('data-harga') || 0;
        item.querySelector('.harga-produk').value = harga;
        updateSubtotal(item);
    }

    function updateSubtotal(item) {
        const harga = parseFloat(item.querySelector('.harga-produk').value) || 0;
        const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
        const subtotal = harga * quantity;
        item.querySelector('.subtotal-text').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
        hitungTotalHutang();
    }

    function hitungTotalHutang() {
        let total = 0;
        document.querySelectorAll('.produk-item').forEach(item => {
            const harga = parseFloat(item.querySelector('.harga-produk').value) || 0;
            const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
            total += harga * quantity;
        });
        document.getElementById('total_hutang').value = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        document.getElementById('total_hutang_value').value = total;
    }

    function updateNomorProduk() {
        const items = document.querySelectorAll('.produk-item');
        items.forEach((item, index) => {
            item.querySelector('.text-sm.font-medium').textContent = `Produk #${index + 1}`;
        });
        produkCounter = items.length;
        updateTombolHapus();
    }

    function updateTombolHapus() {
        const items = document.querySelectorAll('.produk-item');
        if (items.length > 1) {
            items.forEach(item => item.querySelector('.hapus-produk').classList.remove('hidden'));
        } else if (items.length === 1) {
            items[0].querySelector('.hapus-produk').classList.add('hidden');
        }
    }
</script>
@endpush
