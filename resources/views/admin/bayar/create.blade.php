@extends('layout.admin')
@section('content')
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-4xl lg:py-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Bayar Hutang</h2>
            <form action="{{ route('admin.bayar.store') }}" method="post">
                @csrf
                <div class="grid gap-4 grid-cols-1 md:grid-cols-2 md:gap-6">
                    <div class="md:col-span-2">
                        <label for="pelanggan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Pelanggan</label>
                        <select id="pelanggan" name="pelanggan_id"
                            class="bg-gray-50 border select2 border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            <option selected disabled>Select Pelanggan</option>
                            @foreach ($pelanggan as $data)
                                <option value="{{ $data->id }}"
                                    data-hutang="{{ $data->total_hutang }}"
                                    {{ old('pelanggan_id') == $data->id ? 'selected' : '' }}>
                                    {{ $data->nama }} - {{ $data->telepon }} - Hutang: Rp {{ number_format($data->total_hutang, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('pelanggan_id')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="default-datepicker" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal Bayar</label>
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                                </svg>
                            </div>
                            <input datepicker name="tanggal_bayar" datepicker-format="yyyy-mm-dd" id="default-datepicker" type="text" value="{{ old('tanggal_bayar') }}"
                                class="block w-full ps-9 pe-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-sm focus:ring-brand focus:border-brand px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="Select date">
                        </div>
                        @error('tanggal_bayar')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="w-full">
                        <label for="total_hutang" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Total Hutang</label>
                        <input type="number" step="1" readonly name="total_hutang_display" id="total_hutang" value="{{ old('total_hutang_display') }}"
                            class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-sm block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white cursor-not-allowed"
                            placeholder="Total Hutang">
                    </div>

                    <div class="w-full">
                        <label for="bayar" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jumlah Bayar</label>
                        <input type="number" step="1" name="bayar" id="bayar" value="{{ old('bayar') }}"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="Masukan Jumlah Bayar">
                        @error('bayar')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="w-full">
                        <label for="sisa_hutang" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Sisa Hutang</label>
                        <input type="number" step="1" readonly name="sisa_hutang" id="sisa_hutang" value="{{ old('sisa_hutang') }}"
                            class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-sm block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white cursor-not-allowed"
                            placeholder="Sisa Hutang">
                        @error('sisa_hutang')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <input type="hidden" name="type" id="type" value="menyicil">

                    <div class="md:col-span-2">
                        <div id="status-pembayaran" class="hidden p-4 rounded-sm">
                            <p class="text-sm font-medium"></p>
                        </div>
                    </div>
                </div>

                <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-emerald-700 rounded-sm focus:ring-4 focus:ring-emerald-200 dark:focus:ring-emerald-900 hover:bg-emerald-800">
                    Bayar Hutang
                </button>
                <a href="{{ route('admin.bayar.index') }}"
                    class="text-white cursor-pointer bg-warning box-border border border-transparent hover:bg-warning-strong focus:ring-4 focus:ring-warning-medium shadow-xs font-medium leading-5 rounded-sm text-sm px-4 py-2.5 focus:outline-none">Back</a>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#pelanggan').select2({
            placeholder: 'Pilih Pelanggan',
            allowClear: false,
            width: '100%'
        });

        const totalHutangInput = document.getElementById('total_hutang');
        const bayarInput = document.getElementById('bayar');
        const sisaHutangInput = document.getElementById('sisa_hutang');
        const typeInput = document.getElementById('type');
        const statusPembayaran = document.getElementById('status-pembayaran');

        $('#pelanggan').on('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const totalHutang = parseFloat(selectedOption.getAttribute('data-hutang')) || 0;
            totalHutangInput.value = Math.floor(totalHutang);
            sisaHutangInput.value = Math.floor(totalHutang);
            bayarInput.value = '';
            updateStatus();
        });

        bayarInput.addEventListener('input', function() {
            hitungSisaHutang();
        });

        function hitungSisaHutang() {
            const totalHutang = parseFloat(totalHutangInput.value) || 0;
            const bayar = parseFloat(bayarInput.value) || 0;
            const sisa = totalHutang - bayar;

            sisaHutangInput.value = Math.floor(Math.max(0, sisa));

            if (sisa <= 0) {
                typeInput.value = 'lunas';
            } else {
                typeInput.value = 'menyicil';
            }

            updateStatus();
        }

        function updateStatus() {
            const totalHutang = parseFloat(totalHutangInput.value) || 0;
            const bayar = parseFloat(bayarInput.value) || 0;
            const sisa = totalHutang - bayar;

            if (bayar > 0) {
                if (sisa <= 0) {
                    statusPembayaran.classList.remove('hidden', 'bg-yellow-50', 'border-yellow-200');
                    statusPembayaran.classList.add('bg-green-50', 'border', 'border-green-200');
                    statusPembayaran.querySelector('p').className = 'text-sm font-medium text-green-800';
                    statusPembayaran.querySelector('p').textContent = '✓ Hutang akan LUNAS setelah pembayaran ini';
                } else {
                    statusPembayaran.classList.remove('hidden', 'bg-green-50', 'border-green-200');
                    statusPembayaran.classList.add('bg-yellow-50', 'border', 'border-yellow-200');
                    statusPembayaran.querySelector('p').className = 'text-sm font-medium text-yellow-800';
                    statusPembayaran.querySelector('p').textContent = 'ⓘ Pembayaran MENYICIL - Sisa hutang: Rp ' + new Intl.NumberFormat('id-ID').format(sisa);
                }
            } else {
                statusPembayaran.classList.add('hidden');
            }
        }

        bayarInput.addEventListener('blur', function() {
            const totalHutang = parseFloat(totalHutangInput.value) || 0;
            const bayar = parseFloat(this.value) || 0;

            if (bayar > totalHutang) {
                alert('Jumlah bayar tidak boleh melebihi total hutang!');
                this.value = totalHutang;
                hitungSisaHutang();
            }
        });
    });
</script>
@endpush
