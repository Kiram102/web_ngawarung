@extends('layout.admin')
@section('content')
    <section class="bg-white dark:bg-gray-900">
        <div class="py-8 px-4 mx-auto max-w-4xl lg:py-6">
            <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">Edit Bayar Hutang</h2>
            <form action="{{ route('admin.bayar.update', $bayar->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                    <div class="sm:col-span-2">
                        <label for="pelanggan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                            Pelanggan</label>
                        <select id="pelanggan" name="pelanggan_id" disabled
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                            <option value="{{ $bayar->pelanggan_id }}" selected>
                                {{ $bayar->pelanggan->nama }}  - {{$bayar->pelanggan->telepon}}
                            </option>
                        </select>
                        <input type="hidden" name="pelanggan_id" value="{{ $bayar->pelanggan_id }}">

                        @error('pelanggan_id')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="default-datepicker"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Tanggal Bayar</label>

                        <div class="relative w-full">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                                </svg>
                            </div>
                            <input datepicker name="tanggal_bayar" datepicker-format="yyyy-mm-dd" id="default-datepicker" type="text" value="{{old('tanggal_bayar', $bayar->tanggal_bayar)}}"
                                class="block w-full ps-9 pe-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-sm focus:ring-brand focus:border-brand px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="Select date">
                        </div>

                        @error('tanggal_bayar')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="w-full">
                        <label for="total_hutang_saat_bayar"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Total Hutang Saat Bayar</label>
                        <input type="number" step="1" readonly id="total_hutang_saat_bayar" value="{{ old('total_hutang_saat_bayar', $bayar->bayar + $bayar->sisa_hutang) }}"
                            class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-sm block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white cursor-not-allowed"
                            placeholder="Total Hutang Saat Bayar">
                    </div>

                    <div class="w-full">
                        <label for="bayar"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jumlah Bayar</label>
                        <input type="number" step="1" name="bayar" id="bayar" value="{{old('bayar', $bayar->bayar)}}"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-sm focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                            placeholder="Masukan Jumlah Bayar">
                        @error('bayar')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="w-full">
                        <label for="sisa_hutang"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Sisa Hutang</label>
                        <input type="number" step="1" readonly name="sisa_hutang" id="sisa_hutang" value="{{old('sisa_hutang', $bayar->sisa_hutang)}}"
                            class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-sm block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:text-white cursor-not-allowed"
                            placeholder="Sisa Hutang">
                        @error('sisa_hutang')
                            <div class="text-red-600 mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Hidden input untuk type -->
                    <input type="hidden" name="type" id="type" value="{{ $bayar->type }}">

                    <div class="sm:col-span-2">
                        <div id="status-pembayaran" class="hidden p-4 rounded-sm">
                            <p class="text-sm font-medium"></p>
                        </div>
                    </div>
                </div>
                <button type="submit"
                    class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-emerald-700 rounded-sm focus:ring-4 focus:ring-emerald-200 dark:focus:ring-emerald-900 hover:bg-emerald-800">
                    Update Pembayaran
                </button>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const totalHutangSaatBayar = document.getElementById('total_hutang_saat_bayar');
        const bayarInput = document.getElementById('bayar');
        const sisaHutangInput = document.getElementById('sisa_hutang');
        const typeInput = document.getElementById('type');
        const statusPembayaran = document.getElementById('status-pembayaran');

        // Event listener untuk jumlah bayar
        bayarInput.addEventListener('input', function() {
            hitungSisaHutang();
        });

        // Fungsi menghitung sisa hutang
        function hitungSisaHutang() {
            const totalHutang = parseFloat(totalHutangSaatBayar.value) || 0;
            const bayar = parseFloat(bayarInput.value) || 0;
            const sisa = totalHutang - bayar;

            sisaHutangInput.value = Math.floor(Math.max(0, sisa));

            // Update type otomatis
            if (sisa <= 0) {
                typeInput.value = 'lunas';
            } else {
                typeInput.value = 'menyicil';
            }

            updateStatus();
        }

        // Update status pembayaran
        function updateStatus() {
            const totalHutang = parseFloat(totalHutangSaatBayar.value) || 0;
            const bayar = parseFloat(bayarInput.value) || 0;
            const sisa = totalHutang - bayar;

            if (bayar > 0) {
                if (sisa <= 0) {
                    statusPembayaran.classList.remove('hidden', 'bg-yellow-50', 'border-yellow-200');
                    statusPembayaran.classList.add('bg-green-50', 'border', 'border-green-200');
                    statusPembayaran.querySelector('p').className = 'text-sm font-medium text-green-800';
                    statusPembayaran.querySelector('p').textContent = '✓ Hutang akan LUNAS setelah update pembayaran ini';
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

        // Validasi saat input bayar
        bayarInput.addEventListener('blur', function() {
            const totalHutang = parseFloat(totalHutangSaatBayar.value) || 0;
            const bayar = parseFloat(this.value) || 0;

            if (bayar > totalHutang) {
                alert('Jumlah bayar tidak boleh melebihi total hutang!');
                this.value = totalHutang;
                hitungSisaHutang();
            }
        });

        // Trigger perhitungan awal
        updateStatus();
    });
</script>
@endpush
