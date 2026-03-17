<div>
    <div class="flex flex-col lg:flex-row bg-gray-50 p-3 sm:p-4 gap-3 sm:gap-4 min-h-screen">

        @if (session()->has('success'))
            <div wire:key="success-{{ now() }}"
                class="fixed top-4 left-4 z-60 bg-emerald-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 max-w-md animate-slide-in-out">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div wire:key="error-{{ now() }}"
                class="fixed top-4 left-4 z-60 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 max-w-md animate-slide-in-out">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Kiri: Produk -->
        <div class="flex-1 flex flex-col min-w-0 bg-white rounded-lg shadow-sm lg:overflow-hidden">

            <!-- Header -->
            <div class="px-4 sm:px-6 py-4 flex-shrink-0 flex items-center justify-between">
                <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Ngawarung</h1>
                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span class="hidden sm:inline">Admin</span>
                </a>
            </div>

            <!-- Search -->
            <div class="px-4 sm:px-6 pb-4 flex-shrink-0">
                <div class="flex gap-2">
                    <div class="relative flex-1 bg-white rounded-lg border border-gray-200 shadow-sm">
                        <input type="text" wire:model.live.debounce.250ms="search" placeholder="Cari produk..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 border-0 text-sm">
                        <svg class="absolute left-3 top-3 w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <div class="relative flex-1 bg-white rounded-lg border border-gray-200 shadow-sm">
                        <input type="text" wire:model.live.debounce.250ms="barcode" placeholder="Cari barcode..."
                            class="w-full pl-10 pr-4 py-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 border-0 text-sm">
                        <svg class="absolute left-3 top-3 w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                    </div>

                    <button id="toggleScanner"
                        class="flex-shrink-0 w-10 h-10 sm:w-12 sm:h-12 bg-emerald-500 hover:bg-emerald-600 rounded-lg flex items-center justify-center text-white transition-colors shadow-sm"
                        title="Scan dengan Kamera">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Kategori -->
            <div class="px-4 sm:px-6 pb-4 flex-shrink-0">
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-3">
                    <div class="flex gap-2 overflow-x-auto">
                        <button wire:click="selectKategori(null)"
                            class="px-3 sm:px-4 py-2 rounded-lg text-xs sm:text-sm font-medium whitespace-nowrap transition-colors {{ $selectedKategori == null ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            Semua
                        </button>
                        @foreach ($kategori as $data)
                            <button wire:click="selectKategori({{ $data->id }})"
                                class="px-3 sm:px-4 py-2 rounded-lg text-xs sm:text-sm font-medium cursor-pointer whitespace-nowrap transition-colors {{ $selectedKategori == $data->id ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                {{ $data->nama_kategori }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Produk Grid -->
            <div class="lg:flex-1 lg:overflow-y-auto p-4 sm:p-6">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4">
                    @forelse ($produk as $data)
                        <div wire:click="addToCart({{ $data->id }})"
                            class="bg-white rounded-lg border border-gray-200 cursor-pointer p-3 sm:p-4 hover:shadow-lg transition-shadow">
                            <div class="aspect-square bg-gray-100 rounded-lg mb-2 sm:mb-3 overflow-hidden">
                                <img src="{{ Storage::url($data->gambar) }}" alt="{{ $data->nama_produk }}"
                                    class="w-full h-full object-cover">
                            </div>
                            <h3 class="font-medium text-gray-800 text-xs sm:text-sm mb-1 line-clamp-2">
                                {{ $data->nama_produk }}</h3>
                            <p class="text-emerald-600 font-bold text-sm sm:text-base">Rp
                                {{ number_format($data->harga, 0, ',', '.') }}</p>
                            @if ($data->stok == 0)
                                <p class="text-red-500 text-xs mt-1">Stok Habis</p>
                            @else
                                <p class="text-gray-500 text-xs mt-1">Stok: {{ $data->stok }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <p class="text-gray-500 text-lg font-medium">Belum ada produk</p>
                        </div>
                    @endforelse
                </div>
                <div class="mt-6">
                    {{ $produk->links('vendor.pagination.simple-tailwind') }}
                </div>
            </div>
        </div>

        <!-- Mobile: Tombol toggle keranjang -->
        <div class="lg:hidden sticky bottom-3 z-40">
            <button id="toggleCart"
                class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 rounded-lg flex items-center justify-center gap-2 transition-colors shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Keranjang ({{ $cart->count() }} item) — Rp {{ number_format($cart->sum('subtotal'), 0, ',', '.') }}
            </button>
        </div>

        <!-- Keranjang Panel -->
        <div id="cartPanel"
            class="hidden lg:flex w-full lg:w-96 bg-white rounded-lg shadow-sm flex-col lg:flex-shrink-0 lg:overflow-hidden">

            <div class="bg-emerald-500 px-6 py-4 flex-shrink-0 rounded-t-lg flex items-center justify-between">
                <h2 class="text-white text-xl font-bold">Keranjang</h2>
                <button id="closeCart" class="lg:hidden text-white hover:bg-white/20 rounded-lg p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="lg:flex-1 lg:overflow-y-auto p-4">
                <div class="space-y-2">
                    @forelse ($cart as $data)
                        <div class="bg-white rounded-lg p-3 border border-gray-200 shadow-sm">
                            <div class="flex items-start gap-3 mb-3">
                                <img src="{{ Storage::url($data->produk->gambar) }}" alt="{{ $data->nama_produk }}"
                                    class="w-12 h-12 sm:w-14 sm:h-14 object-cover rounded-lg flex-shrink-0">
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-medium text-gray-800 text-sm mb-1">{{ $data->nama_produk }}</h4>
                                    <p class="text-emerald-600 font-bold text-sm">Rp
                                        {{ number_format($data->harga, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <button wire:click="updateQty({{ $data->id }}, 'decrement')"
                                        class="w-7 h-7 rounded-md cursor-pointer bg-white border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-50 flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 12H4" />
                                        </svg>
                                    </button>
                                    <span
                                        class="w-10 text-center font-semibold text-gray-800">{{ $data->qty }}</span>
                                    <button wire:click="updateQty({{ $data->id }}, 'increment')"
                                        class="w-7 h-7 rounded-md cursor-pointer bg-white border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-50 flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-gray-800 text-sm">Rp
                                        {{ number_format($data->subtotal, 0, ',', '.') }}</span>
                                    <button wire:click="removeFromCart({{ $data->id }})"
                                        class="text-red-500 hover:text-red-700 flex-shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500">Keranjang masih kosong</div>
                    @endforelse
                </div>
            </div>

            <div class="px-6 py-4 flex-shrink-0 bg-gray-50 rounded-b-lg">
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($cart->sum('subtotal'), 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-xl font-bold">
                        <span>Total</span>
                        <span class="text-emerald-600">Rp
                            {{ number_format($cart->sum('subtotal'), 0, ',', '.') }}</span>
                    </div>
                </div>

                <button wire:click="checkout" {{ $cart->isEmpty() ? 'disabled' : '' }}
                    class="w-full font-bold py-3 rounded-lg transition-colors flex items-center justify-center gap-2
                    {{ $cart->isEmpty() ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-emerald-500 hover:bg-emerald-600 text-white cursor-pointer' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Checkout
                </button>
            </div>
        </div>

        <!-- Scanner Modal -->
        <div id="scannerModal" class="fixed inset-0 bg-black/70 flex items-center justify-center z-50 p-4 hidden">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg transform transition-all">
                <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 px-6 py-5 rounded-t-2xl">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-bold text-white">Scan Barcode</h3>
                        <button id="closeScanner"
                            class="text-white hover:bg-white hover:text-black hover:bg-opacity-20 rounded-lg p-1 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <div id="reader" class="rounded-lg overflow-hidden"></div>
                    <p class="text-center text-gray-600 mt-4 text-sm">Arahkan kamera ke barcode produk</p>
                </div>
            </div>
        </div>

        <!-- Payment Modal -->
        @if ($openModal)
            <div
                class="fixed inset-0 bg-black/10 bg-opacity-10 flex items-center justify-center z-50 p-4 backdrop-blur-sm">
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all">
                    <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 px-6 py-5 rounded-t-2xl">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-white">Pembayaran</h3>
                            <button wire:click="CloseModal"
                                class="text-white hover:bg-white hover:bg-opacity-20 rounded-lg p-1 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="p-6 space-y-5">
                        <div>
                            <label class="block text-gray-600 text-sm font-semibold mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Total Belanja
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-gray-500 font-semibold">Rp</span>
                                </div>
                                <input type="text" value="{{ number_format($total, 0, ',', '.') }}"
                                    class="w-full pl-12 pr-4 py-3.5 rounded-xl border-2 border-gray-200 bg-gray-50 font-bold text-gray-800 text-lg"
                                    readonly>
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-600 text-sm font-semibold mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Uang Bayar
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-emerald-600 font-semibold">Rp</span>
                                </div>
                                <input type="number" wire:model.live="uangBayar" placeholder="0"
                                    class="w-full pl-12 pr-4 py-3.5 rounded-xl border-2 border-emerald-300 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-100 outline-none font-bold text-gray-800 text-lg transition-all"
                                    autofocus>
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-600 text-sm font-semibold mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                </svg>
                                Kembalian
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span
                                        class="{{ $kembalian < 0 ? 'text-red-600' : 'text-green-600' }} font-semibold">Rp</span>
                                </div>
                                <input type="text" value="{{ number_format(abs($kembalian), 0, ',', '.') }}"
                                    class="w-full pl-12 pr-4 py-3.5 rounded-xl border-2 {{ $kembalian < 0 ? 'border-red-300 bg-red-50 text-red-700' : 'border-green-300 bg-green-50 text-green-700' }} font-bold text-lg"
                                    readonly>
                                @if ($kembalian < 0)
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                        <span
                                            class="text-red-600 text-xs font-semibold bg-red-100 px-2 py-1 rounded">KURANG</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-4 gap-2">
                            <button wire:click="$set('uangBayar', {{ $total }})"
                                class="px-3 py-2 bg-gray-100 hover:bg-emerald-100 hover:text-emerald-700 rounded-lg text-xs font-semibold transition-colors">Pas</button>
                            <button wire:click="$set('uangBayar', 50000)"
                                class="px-3 py-2 bg-gray-100 hover:bg-emerald-100 hover:text-emerald-700 rounded-lg text-xs font-semibold transition-colors">50K</button>
                            <button wire:click="$set('uangBayar', 100000)"
                                class="px-3 py-2 bg-gray-100 hover:bg-emerald-100 hover:text-emerald-700 rounded-lg text-xs font-semibold transition-colors">100K</button>
                            <button wire:click="$set('uangBayar', 200000)"
                                class="px-3 py-2 bg-gray-100 hover:bg-emerald-100 hover:text-emerald-700 rounded-lg text-xs font-semibold transition-colors">200K</button>
                        </div>
                    </div>

                    <div class="px-6 pb-6 flex gap-3">
                        <button wire:click="CloseModal"
                            class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3.5 rounded-xl transition-all flex items-center justify-center gap-2">
                            Batal
                        </button>
                        <button wire:click="payOnline" wire:loading.attr="disabled"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl transition-all shadow-lg flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                            Online
                        </button>
                        <button wire:click="Pay"
                            class="flex-1 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white font-bold py-3.5 rounded-xl transition-all shadow-lg flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Bayar Tunai
                        </button>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

@script
    <script>
        // Toggle cart panel on mobile
        document.getElementById('toggleCart')?.addEventListener('click', function() {
            const panel = document.getElementById('cartPanel');
            panel.classList.remove('hidden');
            panel.classList.add('flex');
            panel.scrollIntoView({
                behavior: 'smooth'
            });
        });

        document.getElementById('closeCart')?.addEventListener('click', function() {
            const panel = document.getElementById('cartPanel');
            panel.classList.add('hidden');
            panel.classList.remove('flex');
        });

        let html5Qrcode = null;
        let isScanning = false;

        let beepSound = null;

        function playBeep() {
            const audioCtx = new(window.AudioContext || window.webkitAudioContext)();
            const source = audioCtx.createBufferSource();
            const gainNode = audioCtx.createGain();

            gainNode.gain.value = 3.0;

            fetch('/sounds/shound.mp3')
                .then(res => res.arrayBuffer())
                .then(buffer => audioCtx.decodeAudioData(buffer))
                .then(decoded => {
                    source.buffer = decoded;
                    source.connect(gainNode);
                    gainNode.connect(audioCtx.destination);
                    source.start(0);
                })
                .catch(err => console.warn('Sound error:', err));
        }

        async function stopScanner() {
            if (html5Qrcode && isScanning) {
                try {
                    await html5Qrcode.stop();
                } catch (err) {
                    console.error('Stop error:', err);
                }
            }
            isScanning = false;
            html5Qrcode = null;
        }

        async function startScanner() {
            if (isScanning) return;
            try {
                html5Qrcode = new Html5Qrcode("reader");
                const config = {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    },
                    aspectRatio: 1.0,
                    formatsToSupport: [
                        Html5QrcodeSupportedFormats.EAN_13,
                        Html5QrcodeSupportedFormats.EAN_8,
                        Html5QrcodeSupportedFormats.CODE_128,
                        Html5QrcodeSupportedFormats.CODE_39,
                        Html5QrcodeSupportedFormats.CODE_93,
                        Html5QrcodeSupportedFormats.UPC_A,
                        Html5QrcodeSupportedFormats.UPC_E
                    ]
                };
                await html5Qrcode.start({
                    facingMode: "environment"
                }, config, onScanSuccess, onScanFailure);
                isScanning = true;
            } catch (err) {
                alert('Tidak bisa mengakses kamera!\n\n' + err.message);
                isScanning = false;
                html5Qrcode = null;
            }
        }

        function onScanSuccess(decodedText) {
            playBeep();
            stopScanner();
            document.getElementById('scannerModal')?.classList.add('hidden');
            if (typeof $wire !== 'undefined') {
                $wire.call('handleBarcodeScanned', decodedText);
                $wire.dispatch('updateCart');
            }
        }

        function onScanFailure(error) {}

        document.addEventListener('click', function(e) {
            if (e.target.id === 'toggleScanner' || e.target.closest('#toggleScanner')) {
                e.preventDefault();
                const modal = document.getElementById('scannerModal');
                if (modal) {
                    modal.classList.remove('hidden');
                    setTimeout(() => startScanner(), 400);
                }
            }
            if (e.target.id === 'closeScanner' || e.target.closest('#closeScanner')) {
                e.preventDefault();
                stopScanner().then(() => document.getElementById('scannerModal')?.classList.add('hidden'));
            }
        });

        document.getElementById('scannerModal')?.addEventListener('click', function(e) {
            if (e.target === this) stopScanner().then(() => this.classList.add('hidden'));
        });

        window.addEventListener('beforeunload', () => {
            if (html5Qrcode && isScanning) html5Qrcode.stop().catch(() => {});
        });
        document.addEventListener('visibilitychange', () => {
            if (document.hidden && isScanning) stopScanner();
        });

        $wire.on('openMidtrans', (event) => {
            snap.pay(event.snapToken, {
                onSuccess: function(result) {
                    $wire.call('clearCartAfterPayment');
                },
                onPending: function(result) {
                    alert("Silahkan selesaikan pembayaran Anda.");
                },
                onError: function(result) {
                    alert("Pembayaran Gagal!");
                },
                onClose: function() {
                    console.log('User menutup popup');
                }
            });
        });
    </script>
@endscript
