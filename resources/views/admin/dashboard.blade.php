@extends('layout.admin')
@section('content')
    <div class="w-full p-4 md:p-2">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6 flex items-center">
            Dashboard
        </h2>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

        <div
            class="group relative bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div
                class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-emerald-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div
                            class="p-4 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-lg group-hover:shadow-emerald-500/25 transition-all duration-300">
                            <svg viewBox="0 0 24 24" class="h-8 w-8 text-white" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="8" r="3" stroke="currentColor" stroke-width="2" />
                                <path
                                    d="M12 2V3M12 13V14M17.66 5.34L17 6M7 6L6.34 5.34M20 8H19M5 8H4M17.66 10.66L17 10M7 10L6.34 10.66"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                <path
                                    d="M8 16L12 14L16 16M7 20C7 20 8 18 12 18C16 18 17 20 17 20V21C17 21.5523 16.5523 22 16 22H8C7.44772 22 7 21.5523 7 21V20Z"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-600 tracking-wide uppercase">Uang Masuk Hari Ini</h3>
                            <p class="text-2xl font-bold text-gray-900 mt-1">Rp. {{number_format($data['masukH'],0,',','.')}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div
            class="group relative bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div
                class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-emerald-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div
                            class="p-4 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-lg group-hover:shadow-emerald-500/25 transition-all duration-300">
                            <svg viewBox="0 0 24 24" class="h-8 w-8 text-white" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="3" y="6" width="18" height="15" rx="2" stroke="currentColor"
                                    stroke-width="2" />
                                <path d="M3 10H21M7 3V6M17 3V6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" />
                                <path d="M12 14L12 12M12 12L10 13.5M12 12L14 13.5" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <circle cx="12" cy="17" r="1.5" fill="currentColor" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-600 tracking-wide uppercase">Uang Masuk Bulan Ini</h3>
                            <p class="text-2xl font-bold text-gray-900 mt-1">Rp. {{number_format($data['masukB'],0,',','.')}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div
            class="group relative bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div
                class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-emerald-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div
                            class="p-4 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-lg group-hover:shadow-emerald-500/25 transition-all duration-300">
                            <svg viewBox="0 0 24 24" class="h-8 w-8 text-white" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 17L9 11L13 15L21 7M21 7H15M21 7V13" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M3 21H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-600 tracking-wide uppercase">Uang Masuk Tahun Ini</h3>
                            <p class="text-2xl font-bold text-gray-900 mt-1">Rp. {{number_format($data['masukT'],0,',','.')}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div
            class="group relative bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div
                class="absolute inset-0 bg-gradient-to-br from-red-500/5 to-red-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div
                            class="p-4 bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg group-hover:shadow-red-500/25 transition-all duration-300">
                            <svg viewBox="0 0 24 24" class="h-8 w-8 text-white" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="8" r="3" stroke="currentColor" stroke-width="2" />
                                <path
                                    d="M12 2V3M12 13V14M17.66 5.34L17 6M7 6L6.34 5.34M20 8H19M5 8H4M17.66 10.66L17 10M7 10L6.34 10.66"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                <path
                                    d="M12 18L8 20L16 20L12 18ZM7 20C7 20 7 21.5 7 21.5C7 21.7761 7.22386 22 7.5 22H16.5C16.7761 22 17 21.7761 17 21.5V20"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-600 tracking-wide uppercase">Uang Keluar Hari Ini</h3>
                            <p class="text-2xl font-bold text-gray-900 mt-1">Rp. {{number_format($data['keluarH'],0,',','.')}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="group relative bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div
                class="absolute inset-0 bg-gradient-to-br from-red-500/5 to-red-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div
                            class="p-4 bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg group-hover:shadow-red-500/25 transition-all duration-300">
                            <svg viewBox="0 0 24 24" class="h-8 w-8 text-white" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect x="3" y="6" width="18" height="15" rx="2" stroke="currentColor"
                                    stroke-width="2" />
                                <path d="M3 10H21M7 3V6M17 3V6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" />
                                <path d="M12 12L12 14M12 14L10 12.5M12 14L14 12.5" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <circle cx="12" cy="17" r="1.5" fill="currentColor" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-600 tracking-wide uppercase">Uang Keluar Bulan Ini</h3>
                            <p class="text-2xl font-bold text-gray-900 mt-1">Rp. {{number_format($data['keluarB'],0,',','.')}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div
            class="group relative bg-gradient-to-br from-white to-gray-50 border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
            <div
                class="absolute inset-0 bg-gradient-to-br from-red-500/5 to-red-600/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div
                            class="p-4 bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg group-hover:shadow-red-500/25 transition-all duration-300">
                            <svg viewBox="0 0 24 24" class="h-8 w-8 text-white" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 7L9 13L13 9L21 17M21 17H15M21 17V11" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M3 21H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-600 tracking-wide uppercase">Uang Keluar Tahun Ini</h3>
                            <p class="text-2xl font-bold text-gray-900 mt-1">Rp. {{number_format($data['keluarT'],0,',','.')}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
