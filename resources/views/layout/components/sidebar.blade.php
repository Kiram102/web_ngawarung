<aside id="top-bar-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-full transition-transform -translate-x-full sm:translate-x-0"
    aria-label="Sidebar">
    <div class="h-full px-3 py-4 overflow-y-auto bg-neutral-primary-soft border-e border-default">
        <a href="https://flowbite.com/" class="flex items-center ps-2.5 mb-5">
            <span class="self-center text-lg text-heading font-semibold whitespace-nowrap">Ngawarung</span>
        </a>
        <ul class="space-y-2 font-medium">

            <li>
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center p-2 text-gray-900 rounded-sm dark:text-white {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-100 dark:bg-emerald-700' : 'hover:bg-emerald-100 dark:hover:bg-emerald-700' }} group transition-colors duration-200">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white' }} transition duration-75"
                        aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                        <path
                            d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z" />
                        <path
                            d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z" />
                    </svg>
                    <span class="ml-3">Dashboard</span>
                </a>
            </li>

            <li>
                <button type="button"
                    class="flex items-center w-full justify-between p-2 text-gray-900 rounded-sm dark:text-white {{ request()->routeIs('admin.kategori.*') || request()->routeIs('admin.produk.*') ? 'bg-emerald-100 dark:bg-emerald-700' : 'hover:bg-emerald-100 dark:hover:bg-emerald-700' }} group transition-colors duration-200"
                    aria-controls="dropdown-master-data" data-collapse-toggle="dropdown-master-data">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.kategori.*') || request()->routeIs('admin.produk.*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white' }} transition duration-75"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path d="M5 5V.13a2.96 2.96 0 0 0-1.293.749L.879 3.707A2.96 2.96 0 0 0 .13 5H5Z" />
                            <path
                                d="M6.737 11.061a2.961 2.961 0 0 1 .81-1.515l6.117-6.116A4.839 4.839 0 0 1 16 2.141V2a1.97 1.97 0 0 0-1.933-2H7v5a2 2 0 0 1-2 2H0v11a1.969 1.969 0 0 0 1.933 2h12.134A1.97 1.97 0 0 0 16 18v-3.093l-1.546 1.546c-.413.413-.94.695-1.513.81l-3.4.679a2.947 2.947 0 0 1-1.85-.227 2.96 2.96 0 0 1-1.635-3.257l.681-3.397Z" />
                            <path
                                d="M8.961 16a.93.93 0 0 0 .189-.019l3.4-.679a.961.961 0 0 0 .49-.263l6.118-6.117a2.884 2.884 0 0 0-4.079-4.078l-6.117 6.117a.96.96 0 0 0-.263.491l-.679 3.4A.961.961 0 0 0 8.961 16Zm7.477-9.8a.958.958 0 0 1 .68-.281.961.961 0 0 1 .682 1.644l-.315.315-1.36-1.36.313-.318Zm-5.911 5.911 4.236-4.236 1.359 1.359-4.236 4.237-1.7.339.341-1.699Z" />
                        </svg>
                        <span class="flex-1 ml-3 text-left rtl:text-right whitespace-nowrap">Master Data</span>
                    </div>
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m19 9-7 7-7-7" />
                    </svg>
                </button>
                <ul id="dropdown-master-data" class="hidden py-2 space-y-2">
                    <li>
                        <a href="{{ route('admin.kategori.index') }}"
                            class="flex items-center pl-11 pr-2 py-1.5 text-gray-900 rounded-sm dark:text-white {{ request()->routeIs('admin.kategori.*') ? 'bg-emerald-50 dark:bg-emerald-800' : 'hover:bg-emerald-50 dark:hover:bg-emerald-800' }} transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2 {{ request()->routeIs('admin.kategori.*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 18 18">
                                <path
                                    d="M6.143 0H1.857A1.857 1.857 0 0 0 0 1.857v4.286C0 7.169.831 8 1.857 8h4.286A1.857 1.857 0 0 0 8 6.143V1.857A1.857 1.857 0 0 0 6.143 0Zm10 0h-4.286A1.857 1.857 0 0 0 10 1.857v4.286C10 7.169 10.831 8 11.857 8h4.286A1.857 1.857 0 0 0 18 6.143V1.857A1.857 1.857 0 0 0 16.143 0Zm-10 10H1.857A1.857 1.857 0 0 0 0 11.857v4.286C0 17.169.831 18 1.857 18h4.286A1.857 1.857 0 0 0 8 16.143v-4.286A1.857 1.857 0 0 0 6.143 10Zm10 0h-4.286A1.857 1.857 0 0 0 10 11.857v4.286c0 1.026.831 1.857 1.857 1.857h4.286A1.857 1.857 0 0 0 18 16.143v-4.286A1.857 1.857 0 0 0 16.143 10Z" />
                            </svg>
                            Kategori
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.produk.index') }}"
                            class="flex items-center pl-11 pr-2 py-1.5 text-gray-900 rounded-sm dark:text-white {{ request()->routeIs('admin.produk.*') ? 'bg-emerald-50 dark:bg-emerald-800' : 'hover:bg-emerald-50 dark:hover:bg-emerald-800' }} transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2 {{ request()->routeIs('admin.produk.*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path
                                    d="M19.728 10.686c-2.38 2.256-6.153 3.381-9.875 3.381-3.722 0-7.4-1.126-9.571-3.371L0 10.437V18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-7.6l-.272.286Z" />
                                <path
                                    d="m.135 7.847 1.542 1.417c3.6 3.712 12.747 3.7 16.635.01L19.605 7.9A.98.98 0 0 1 20 7.652V6a2 2 0 0 0-2-2h-3V3a3 3 0 0 0-3-3H8a3 3 0 0 0-3 3v1H2a2 2 0 0 0-2 2v1.765c.047.024.092.051.135.082ZM10 10.25a1.25 1.25 0 1 1 0-2.5 1.25 1.25 0 0 1 0 2.5ZM7 3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1H7V3Z" />
                            </svg>
                            Produk
                        </a>
                    </li>
                </ul>
            </li>

<li>
    <button type="button"
        class="flex items-center w-full justify-between p-2 text-gray-900 rounded-sm dark:text-white {{ request()->routeIs('admin.pelanggan.*') || request()->routeIs('admin.hutang.*') || request()->routeIs('admin.bayar.*') ? 'bg-emerald-100 dark:bg-emerald-700' : 'hover:bg-emerald-100 dark:hover:bg-emerald-700' }} group transition-colors duration-200"
        aria-controls="dropdown-pelanggan" data-collapse-toggle="dropdown-pelanggan">
        <div class="flex items-center">
            <!-- Icon Dropdown: Users Group -->
            <svg class="w-5 h-5 {{ request()->routeIs('admin.pelanggan.*') || request()->routeIs('admin.hutang.*') || request()->routeIs('admin.bayar.*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white' }} transition duration-75"
                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                viewBox="0 0 20 18">
                <path
                    d="M14 2a3.963 3.963 0 0 0-1.4.267 6.439 6.439 0 0 1-1.331 6.638A4 4 0 1 0 14 2Zm1 9h-1.264A6.957 6.957 0 0 1 15 15v2a2.97 2.97 0 0 1-.184 1H19a1 1 0 0 0 1-1v-1a5.006 5.006 0 0 0-5-5ZM6.5 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9ZM8 10H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z" />
            </svg>
            <span class="flex-1 ml-3 text-left rtl:text-right whitespace-nowrap">Data Pelanggan</span>
        </div>
        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m19 9-7 7-7-7" />
        </svg>
    </button>
    <ul id="dropdown-pelanggan" class="hidden py-2 space-y-2">
        <!-- PELANGGAN - Icon: Single User -->
        <li>
            <a href="{{ route('admin.pelanggan.index') }}"
                class="flex items-center pl-11 pr-2 py-1.5 text-gray-900 rounded-sm dark:text-white {{ request()->routeIs('admin.pelanggan.*') ? 'bg-emerald-50 dark:bg-emerald-800' : 'hover:bg-emerald-50 dark:hover:bg-emerald-800' }} transition-colors duration-200">
                <svg class="w-4 h-4 mr-2 {{ request()->routeIs('admin.pelanggan.*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}"
                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                    viewBox="0 0 14 18">
                    <path d="M7 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm2 1H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z"/>
                </svg>
                Pelanggan
            </a>
        </li>

        <!-- HUTANG PELANGGAN - Icon: Clipboard List / Document with Minus -->
        <li>
            <a href="{{ route('admin.hutang.index') }}"
                class="flex items-center pl-11 pr-2 py-1.5 text-gray-900 rounded-sm dark:text-white {{ request()->routeIs('admin.hutang.*') ? 'bg-emerald-50 dark:bg-emerald-800' : 'hover:bg-emerald-50 dark:hover:bg-emerald-800' }} transition-colors duration-200">
                <svg class="w-4 h-4 mr-2 {{ request()->routeIs('admin.hutang.*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}"
                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                    viewBox="0 0 18 20">
                    <path d="M16 1h-3.278A1.992 1.992 0 0 0 11 0H7a1.993 1.993 0 0 0-1.722 1H2a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2ZM7 2h4v3H7V2Zm5.7 8.289-3.975 3.857a1 1 0 0 1-1.393 0L5.3 12.182a1.002 1.002 0 1 1 1.4-1.436l1.328 1.289 3.28-3.181a1 1 0 1 1 1.392 1.435Z"/>
                </svg>
                Hutang Pelanggan
            </a>
        </li>

        <!-- BAYAR HUTANG - Icon: Cash Money / Banknote -->
        <li>
            <a href="{{ route('admin.bayar.index') }}"
                class="flex items-center pl-11 pr-2 py-1.5 text-gray-900 rounded-sm dark:text-white {{ request()->routeIs('admin.bayar.*') ? 'bg-emerald-50 dark:bg-emerald-800' : 'hover:bg-emerald-50 dark:hover:bg-emerald-800' }} transition-colors duration-200">
                <svg class="w-4 h-4 mr-2 {{ request()->routeIs('admin.bayar.*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}"
                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                    viewBox="0 0 20 16">
                    <path d="M18 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2ZM6.5 3a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3.014 13.021l.157-.625A3.427 3.427 0 0 1 6.5 9.571a3.426 3.426 0 0 1 3.322 2.805l.159.622-6.967.023ZM16 12h-3a1 1 0 0 1 0-2h3a1 1 0 0 1 0 2Zm0-3h-3a1 1 0 1 1 0-2h3a1 1 0 1 1 0 2Zm0-3h-3a1 1 0 1 1 0-2h3a1 1 0 1 1 0 2Z"/>
                </svg>
                Bayar Hutang
            </a>
        </li>
    </ul>
</li>

            <li>
                <button type="button"
                    class="flex items-center w-full justify-between p-2 text-gray-900 rounded-sm dark:text-white {{ request()->routeIs('admin.stokm.*') || request()->routeIs('admin.stokk.*') ? 'bg-emerald-100 dark:bg-emerald-700' : 'hover:bg-emerald-100 dark:hover:bg-emerald-700' }} group transition-colors duration-200"
                    aria-controls="dropdown-stok" data-collapse-toggle="dropdown-stok">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 {{ request()->routeIs('admin.stokm.*') || request()->routeIs('admin.stokk.*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white' }} transition duration-75"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            viewBox="0 0 20 16">
                            <path
                                d="M18 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2ZM2 4h16v9H2V4Zm7.5 5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Z" />
                        </svg>
                        <span class="flex-1 ml-3 text-left rtl:text-right whitespace-nowrap">Manajemen Stok</span>
                    </div>
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m19 9-7 7-7-7" />
                    </svg>
                </button>
                <ul id="dropdown-stok" class="hidden py-2 space-y-2">
                    <li>
                        <a href="{{ route('admin.stokm.index') }}"
                            class="flex items-center pl-11 pr-2 py-1.5 text-gray-900 rounded-sm dark:text-white {{ request()->routeIs('admin.stokm.*') ? 'bg-emerald-50 dark:bg-emerald-800' : 'hover:bg-emerald-50 dark:hover:bg-emerald-800' }} transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2 {{ request()->routeIs('admin.stokm.*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 16 20">
                                <path d="M5 5V.13a2.96 2.96 0 0 0-1.293.749L.879 3.707A2.96 2.96 0 0 0 .13 5H5Z" />
                                <path
                                    d="M14.066 0H7v5a2 2 0 0 1-2 2H0v11a1.97 1.97 0 0 0 1.934 2h12.132A1.97 1.97 0 0 0 16 18V2a1.97 1.97 0 0 0-1.934-2Zm-2.359 10.707-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L7 12.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                            </svg>
                            Stok Masuk
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.stokk.index') }}"
                            class="flex items-center pl-11 pr-2 py-1.5 text-gray-900 rounded-sm dark:text-white {{ request()->routeIs('admin.stokk.*') ? 'bg-emerald-50 dark:bg-emerald-800' : 'hover:bg-emerald-50 dark:hover:bg-emerald-800' }} transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2 {{ request()->routeIs('admin.stokk.*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400' }}"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 16 20">
                                <path d="M5 5V.13a2.96 2.96 0 0 0-1.293.749L.879 3.707A2.96 2.96 0 0 0 .13 5H5Z" />
                                <path
                                    d="M14.066 0H7v5a2 2 0 0 1-2 2H0v11a1.97 1.97 0 0 0 1.934 2h12.132A1.97 1.97 0 0 0 16 18V2a1.97 1.97 0 0 0-1.934-2ZM6.5 5a.5.5 0 1 1 0 1H5v1.5a.5.5 0 1 1-1 0V6H2.5a.5.5 0 1 1 0-1H4V3.5a.5.5 0 1 1 1 0V5h1.5Z" />
                            </svg>
                            Stok Keluar
                        </a>
                    </li>
                </ul>
            </li>

            <li>
                <a href="{{ route('admin.manajemen.index') }}"
                    class="flex items-center p-2 text-gray-900 rounded-sm dark:text-white {{ request()->routeIs('admin.manajemen.*') ? 'bg-emerald-100 dark:bg-emerald-700' : 'hover:bg-emerald-100 dark:hover:bg-emerald-700' }} group transition-colors duration-200">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.manajemen.*') ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white' }} transition duration-75"
                        aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path
                            d="M11.074 4 8.442.408A.95.95 0 0 0 7.014.254L2.926 4h8.148ZM9 13v-1a4 4 0 0 1 4-4h6V6a1 1 0 0 0-1-1H1a1 1 0 0 0-1 1v13a1 1 0 0 0 1 1h17a1 1 0 0 0 1-1v-2h-6a4 4 0 0 1-4-4Z" />
                        <path
                            d="M19 10h-6a2 2 0 0 0-2 2v1a2 2 0 0 0 2 2h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1Zm-4.5 3.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2ZM12.62 4h2.78L12.539.41a1.086 1.086 0 1 0-1.7 1.352L12.62 4Z" />
                    </svg>
                    <span class="ml-3">Manajemen Keuangan</span>
                </a>
            </li>


        </ul>
    </div>
</aside>
