@extends('layouts.admin')

@php
    $title = "Kasir — Yan's Food";
@endphp

@section('content')
<style>
    @media print {
        @page {
            size: 58mm auto;
            margin: 0;
        }
        html, body {
            width: 58mm !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
        }
        nav, header, footer, aside, #sidebar, #sidebar-backdrop, .space-y-4 > div:not(#receipt-modal), .print\:hidden {
            display: none !important;
        }
        #receipt-modal {
            position: static !important;
            background: transparent !important;
            padding: 0 !important;
            display: block !important;
        }
        #receipt-modal > div {
            box-shadow: none !important;
            border: none !important;
            max-width: 58mm !important;
            width: 58mm !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        #receipt-modal-body {
            max-height: none !important;
            overflow: visible !important;
            padding: 0 !important;
        }
        #printable-receipt {
            width: 58mm !important;
            max-width: 58mm !important;
            margin: 0 !important;
            padding: 3mm 2mm !important;
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
            display: block !important;
        }
        #receipt-modal .bg-emerald-600,
        #receipt-modal .bg-stone-50 {
            display: none !important;
        }
    }
</style>
<div class="space-y-4">
    {{-- PAGE HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-stone-900 font-serif flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-orange-100 text-[#C1440E]">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/></svg>
                </span>
                <span>Kasir POS</span>
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
                Panel kasir penjualan langsung &amp; cetak struk pesanan Yan's Food.
            </p>
        </div>
    </div>

    {{-- SESSION ALERTS --}}
    @if(session('success'))
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-emerald-600">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 text-xs font-bold">✕</button>
        </div>
    @endif
    @if(session('error'))
        <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-rose-600">error</span>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900 text-xs font-bold">✕</button>
        </div>
    @endif
    @if(session('info'))
        <div class="p-3.5 rounded-2xl bg-sky-50 border border-sky-200 text-sky-800 text-xs font-semibold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-sky-600">info</span>
                <span>{{ session('info') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-sky-700 hover:text-sky-900 text-xs font-bold">✕</button>
        </div>
    @endif

    {{-- POS MAIN GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {{-- LEFT COLUMN: PRODUCT SELECTION & CATALOG (7 or 8 COLS) --}}
        <div class="lg:col-span-7 xl:col-span-8 space-y-4">
            {{-- SEARCH & FILTER BAR --}}
            <div class="bg-white p-4 rounded-2xl shadow-xs border border-stone-200/90 space-y-3">
                <div class="flex items-center gap-2.5">
                    {{-- SEARCH INPUT --}}
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                            <span class="material-symbols-outlined text-[20px]">search</span>
                        </span>
                        <input 
                            type="text" 
                            id="search-input"
                            placeholder="Ketik untuk mencari menu secara otomatis..." 
                            class="w-full pl-10 pr-9 py-2.5 rounded-xl border border-stone-300 bg-stone-50/70 text-stone-900 text-sm focus:bg-white focus:ring-2 focus:ring-[#C1440E] focus:outline-none transition shadow-inner placeholder:text-stone-400"
                        >
                        <button 
                            type="button" 
                            id="btn-clear-search" 
                            onclick="clearSearch()" 
                            class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-stone-400 hover:text-stone-600"
                        >
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>

                    {{-- TOMBOL REFRESH (§1.1) --}}
                    <button 
                        type="button" 
                        id="btn-refresh-pos" 
                        onclick="refreshPosFilter(this)" 
                        title="Refresh & Tampilkan Semua Menu" 
                        class="px-3.5 py-2.5 rounded-xl border border-stone-300 bg-stone-50 hover:bg-stone-100 text-stone-600 hover:text-stone-900 font-bold text-xs flex items-center justify-center gap-1.5 transition active:scale-95 shadow-xs shrink-0 cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-[18px]">refresh</span>
                        <span class="hidden sm:inline">Refresh</span>
                    </button>
                </div>

                {{-- CATEGORY PILLS --}}
                <div class="flex items-center gap-2 overflow-x-auto pt-1 pb-3.5 sm:pb-2.5 text-xs admin-filter-scroll" id="category-pills">
                    <button 
                        type="button"
                        onclick="filterCategory('all', this)"
                        class="category-btn active px-3.5 py-1.5 rounded-xl font-bold whitespace-nowrap transition bg-[#C1440E] text-white shadow-xs shrink-0"
                    >
                        Semua Menu ({{ count($products) }})
                    </button>
                    @foreach($categories as $category)
                        <button 
                            type="button"
                            onclick="filterCategory('{{ $category->id }}', this)"
                            class="category-btn px-3.5 py-1.5 rounded-xl font-semibold whitespace-nowrap transition bg-stone-100 text-stone-600 hover:bg-stone-200 shrink-0"
                        >
                            {{ $category->name }} ({{ $category->products_count }})
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- PRODUCTS GRID --}}
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 2xl:grid-cols-4 gap-3 sm:gap-3.5" id="products-grid">
                @forelse($products as $product)
                    @php
                        $isAvailable = $product->status === 'available' && $product->stock > 0;
                        $hasTempOption = (stripos($product->name, 'Hangat') !== false && stripos($product->name, 'Dingin') !== false);
                    @endphp
                    <div 
                        id="product-card-{{ $product->id }}"
                        data-id="{{ $product->id }}"
                        data-name="{{ $product->name }}"
                        data-price="{{ (float) $product->price }}"
                        data-unit="{{ $product->unit ?? 'porsi' }}"
                        data-stock="{{ (int) $product->stock }}"
                        data-category="{{ $product->category_id }}"
                        data-has-temp="{{ $hasTempOption ? '1' : '0' }}"
                        onclick="{{ $hasTempOption ? 'posPromptTemp(' . $product->id . ', \'' . addslashes($product->name) . '\', ' . (float)$product->price . ', \'' . ($product->unit ?? 'cup') . '\', ' . (int)$product->stock . ')' : 'posAddToCart(' . $product->id . ', \'' . addslashes($product->name) . '\', ' . (float)$product->price . ', \'' . ($product->unit ?? 'porsi') . '\', ' . (int)$product->stock . ')' }}"
                        class="product-item group relative bg-white border border-stone-200/90 rounded-2xl overflow-hidden transition-all duration-200 flex flex-col justify-between select-none {{ $isAvailable ? 'cursor-pointer hover:border-[#C1440E]/70 hover:shadow-md hover:-translate-y-0.5 active:scale-[0.98]' : 'opacity-60 cursor-not-allowed bg-stone-50/70' }}"
                    >
                        {{-- PRODUCT IMAGE --}}
                        <div class="relative aspect-[16/10] sm:aspect-[4/3] bg-stone-100 overflow-hidden">
                            <img 
                                src="{{ $product->image_url }}" 
                                alt="{{ $product->name }}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-300" 
                                loading="lazy"
                                onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80';"
                            >

                            {{-- BADGE IN CART --}}
                            <span id="badge-cart-{{ $product->id }}" class="hidden absolute top-2 left-2 bg-[#C1440E] text-white text-[11px] px-2 py-0.5 rounded-full font-black shadow-md flex items-center gap-1">
                                <span class="material-symbols-outlined text-[13px]">shopping_bag</span>
                                <span id="badge-qty-{{ $product->id }}">1x</span>
                            </span>
                        </div>

                        {{-- PRODUCT INFO --}}
                        <div class="p-3 sm:p-3.5 flex-1 flex flex-col justify-between gap-2.5">
                            <div class="space-y-1">
                                <span class="text-[10px] text-stone-400 uppercase tracking-wider font-bold block truncate">
                                    {{ $product->category?->name ?? 'Menu' }}
                                </span>
                                
                                {{-- JUDUL PRODUK FULL (TIDAK TERPOTONG) & BADGE SISA STOK MODERN --}}
                                <div class="flex items-start justify-between gap-1.5">
                                    <h4 class="font-bold text-stone-900 text-xs sm:text-[13px] leading-snug break-words group-hover:text-[#C1440E] transition product-title flex-1 min-w-0" title="{{ $product->name }}">
                                        {{ $product->name }}
                                    </h4>
                                    @if($product->stock > 0)
                                        <span class="shrink-0 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md font-mono text-[10px] sm:text-[11px] font-bold border transition-colors {{ $product->stock > 10 ? 'bg-emerald-50 text-emerald-700 border-emerald-200/80' : 'bg-amber-50 text-amber-700 border-amber-200/80' }}" title="Sisa Stok: {{ $product->stock }} {{ $product->unit ?? 'porsi' }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $product->stock > 10 ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                            <span id="card-stock-label-{{ $product->id }}">{{ $product->stock }}</span>
                                        </span>
                                    @else
                                        <span class="shrink-0 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md font-mono text-[10px] sm:text-[11px] font-bold border bg-rose-50 text-rose-700 border-rose-200/80" title="Stok Habis">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            <span id="card-stock-label-{{ $product->id }}">0</span>
                                        </span>
                                    @endif
                                </div>
                                @if($hasTempOption)
                                    <div class="pt-0.5">
                                        <span class="inline-flex items-center gap-1 text-[9.5px] font-bold text-amber-800 bg-amber-50 border border-amber-200/80 px-2 py-0.5 rounded-full">
                                            <span>☕ Hangat / 🧊 Dingin</span>
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <div class="pt-2 border-t border-stone-100 flex items-center justify-between">
                                <div>
                                    <span class="text-xs sm:text-sm font-black text-[#C1440E] tabular-nums">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-[10px] text-stone-400 block font-medium">/ {{ $product->unit ?? 'porsi' }}</span>
                                </div>
                                <button 
                                    type="button" 
                                    title="{{ $hasTempOption ? 'Pilih varian suhu' : 'Tambah ke keranjang' }}"
                                    class="w-7 h-7 rounded-lg {{ $isAvailable ? 'bg-stone-100 text-stone-700 group-hover:bg-[#C1440E] group-hover:text-white' : 'bg-stone-100 text-stone-300' }} flex items-center justify-center transition text-xs font-black shadow-2xs cursor-pointer"
                                >
                                    <span class="material-symbols-outlined text-[16px]">{{ $hasTempOption ? 'tune' : 'add' }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center bg-white rounded-2xl border border-dashed border-stone-300">
                        <span class="material-symbols-outlined text-[48px] text-stone-300 mb-2">restaurant_menu</span>
                        <p class="text-stone-500 text-sm font-semibold">Belum ada menu produk yang berstatus tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- RIGHT COLUMN: CART & BILLING TERMINAL (5 or 4 COLS) --}}
        <div id="cart-column" class="lg:col-span-5 xl:col-span-4 bg-white rounded-2xl shadow-sm border border-stone-200/90 p-4 sm:p-5 space-y-4 sticky top-20">
            {{-- CART HEADER --}}
            <div class="flex items-center justify-between pb-3 border-b border-stone-200">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-amber-500/10 text-[#C1440E] flex items-center justify-center font-bold">
                        <span class="material-symbols-outlined text-[22px]">shopping_cart</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-stone-900 text-sm leading-tight">Keranjang Struk</h3>
                        <p class="text-[11px] text-stone-500">Kasir: <strong class="text-stone-700 font-semibold">{{ Auth::user()->name ?? "Owner Yan's Food" }}</strong></p>
                    </div>
                </div>
                <button 
                    type="button" 
                    onclick="clearCart()" 
                    id="btn-clear-cart"
                    class="hidden text-[11px] text-rose-600 hover:text-rose-700 font-bold px-2 py-1 rounded-lg hover:bg-rose-50 transition flex items-center gap-1"
                >
                    <span class="material-symbols-outlined text-[15px]">delete_sweep</span>
                    <span>Kosongkan</span>
                </button>
            </div>

            {{-- CUSTOMER NAME FIELD (MANDATORY) --}}
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                    <span class="material-symbols-outlined text-[18px]">person</span>
                </span>
                <input 
                    type="text" 
                    id="input-customer-name"
                    placeholder="Nama Pelanggan *"
                    class="w-full pl-9 pr-3 py-2 rounded-xl border border-stone-200 bg-stone-50 text-xs text-stone-800 focus:bg-white focus:ring-1 focus:ring-[#C1440E] focus:outline-none transition placeholder:text-stone-400 font-medium"
                    required
                >
            </div>

            {{-- CART ITEMS CONTAINER --}}
            <div id="cart-list" class="max-h-56 overflow-y-auto space-y-2.5 divide-y divide-stone-100 pr-1 text-xs">
                <div id="cart-empty-state" class="py-8 text-center text-stone-400 space-y-2">
                    <span class="material-symbols-outlined text-[36px] text-stone-300">point_of_sale</span>
                    <p class="text-xs font-medium text-stone-500">Keranjang kasir masih kosong.</p>
                    <p class="text-[10px] text-stone-400">Klik menu di sebelah kiri untuk memasukkan pesanan.</p>
                </div>
            </div>

            {{-- SEGMENTED PAYMENT METHOD SWITCH (§7.1) --}}
            <div class="pt-3 border-t border-stone-200 space-y-2">
                <div class="flex items-center justify-between">
                    <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest">Metode Pembayaran</label>
                </div>
                <div class="grid grid-cols-2 gap-2 p-1 bg-stone-100 rounded-2xl border border-stone-200/80">
                    {{-- CASH BUTTON --}}
                    <button 
                        type="button" 
                        onclick="setPaymentMethod('CASH')"
                        id="btn-method-cash"
                        class="method-btn py-2.5 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition bg-emerald-600 text-white shadow-xs"
                    >
                        <span class="material-symbols-outlined text-[18px]">payments</span>
                        <span>Tunai (Cash)</span>
                    </button>

                    {{-- QRIS BUTTON --}}
                    <button 
                        type="button" 
                        onclick="setPaymentMethod('QRIS')"
                        id="btn-method-qris"
                        class="method-btn py-2.5 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition text-stone-600 hover:text-stone-900"
                    >
                        <span class="material-symbols-outlined text-[18px]">qr_code_2</span>
                        <span>QRIS Statis</span>
                    </button>
                </div>
            </div>

            {{-- BILLING SUMMARY & DISCOUNT --}}
            <div class="space-y-2 pt-2 border-t border-stone-200 text-xs">
                <div class="flex justify-between items-center text-stone-500">
                    <span>Subtotal Menu</span>
                    <span class="font-bold text-stone-800 tabular-nums" id="label-subtotal">Rp 0</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-stone-500">Potongan Diskon (Rp)</span>
                    <div class="relative w-32">
                        <span class="absolute left-2.5 top-1.5 text-stone-400 text-[11px] font-bold">Rp</span>
                        <input 
                            type="number" 
                            id="input-discount"
                            min="0"
                            value="0"
                            placeholder="0"
                            oninput="recalculate()"
                            class="w-full text-right py-1 pl-7 pr-2.5 rounded-lg border border-stone-300 bg-stone-50 text-xs font-bold text-stone-900 focus:bg-white focus:ring-1 focus:ring-[#C1440E] tabular-nums"
                        >
                    </div>
                </div>

                {{-- TOTAL DISPLAY CARD --}}
                <div class="p-3.5 bg-gradient-to-br from-stone-900 to-stone-800 text-white rounded-2xl shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-[10px] text-amber-400 uppercase tracking-widest font-bold block">Total Tagihan</span>
                        <span class="text-[11px] text-stone-300" id="label-item-count">0 menu dipilih</span>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-black text-amber-400 tabular-nums tracking-tight" id="label-total">Rp 0</span>
                    </div>
                </div>

                {{-- CASH INPUT CONTAINER (§7.2) --}}
                <div id="cash-tender-container" class="pt-2 space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-[10px] font-black text-stone-400 uppercase tracking-widest">Uang Tunai Diterima</label>
                        <span class="text-[10px] text-stone-400 font-medium">Pilih preset atau ketik</span>
                    </div>

                    {{-- QUICK MONEY PRESET CHIPS --}}
                    <div class="grid grid-cols-4 gap-1.5">
                        <button type="button" onclick="setExactAmount()" class="py-1.5 px-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-lg text-[11px] font-bold transition text-center shadow-2xs">
                            Pas
                        </button>
                        <button type="button" onclick="setNominal(50000)" class="py-1.5 px-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-lg text-[11px] font-bold transition text-center shadow-2xs">
                            50.000
                        </button>
                        <button type="button" onclick="setNominal(100000)" class="py-1.5 px-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-lg text-[11px] font-bold transition text-center shadow-2xs">
                            100.000
                        </button>
                        <button type="button" onclick="setNominal(200000)" class="py-1.5 px-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-lg text-[11px] font-bold transition text-center shadow-2xs">
                            200.000
                        </button>
                    </div>

                    {{-- CASH TENDER INPUT --}}
                    <div class="relative">
                        <span class="absolute left-3.5 top-2 text-stone-400 font-bold text-sm">Rp</span>
                        <input 
                            type="number" 
                            id="input-amount-paid"
                            inputmode="numeric"
                            min="0"
                            placeholder="0"
                            oninput="recalculate()"
                            class="w-full pl-10 pr-3 py-2 text-right font-black text-lg rounded-xl border border-stone-300 bg-white text-stone-900 focus:ring-2 focus:ring-[#C1440E] transition tabular-nums shadow-inner"
                        >
                    </div>

                    {{-- KEMBALIAN / KURANG STATUS BANNERS --}}
                    <div id="status-shortfall" class="hidden p-2.5 bg-rose-50 rounded-xl border border-rose-200 flex justify-between items-center text-xs">
                        <span class="font-bold text-rose-800 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px] text-rose-600">warning</span>
                            <span>Kurang Bayar</span>
                        </span>
                        <span class="font-black text-rose-600 tabular-nums text-sm" id="label-shortfall">Rp 0</span>
                    </div>

                    <div id="status-change" class="p-2.5 bg-emerald-50 rounded-xl border border-emerald-200 flex justify-between items-center text-xs">
                        <span class="font-bold text-emerald-800 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[16px] text-emerald-600">change_circle</span>
                            <span>Uang Kembalian</span>
                        </span>
                        <span class="font-black text-emerald-700 tabular-nums text-base" id="label-change">Rp 0</span>
                    </div>
                </div>

                {{-- QRIS SUMMARY CONTAINER (§7.3) --}}
                <div id="qris-summary-container" class="hidden pt-2 space-y-2.5">
                    <div class="p-3.5 rounded-2xl bg-sky-50/80 border border-sky-200 space-y-2 text-xs">
                        <div class="flex items-center justify-between text-sky-900 font-bold">
                            <span class="flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[18px] text-sky-600">qr_code_scanner</span>
                                <span>Layar QRIS Statis</span>
                            </span>
                            <span class="px-2 py-0.5 bg-sky-200/70 text-sky-800 rounded-md text-[10px] font-black uppercase">Aktif</span>
                        </div>
                        <p class="text-stone-700 text-xs">
                            Total tagihan QRIS: <strong class="text-stone-900 tabular-nums font-black text-sm" id="qris-summary-total">Rp 0</strong>
                        </p>
                    </div>
                </div>

                {{-- PRIMARY PROCESS BUTTON --}}
                <div class="pt-2">
                    <button 
                        type="button" 
                        id="btn-process"
                        disabled
                        onclick="submitTransaction()"
                        class="w-full py-3.5 px-4 rounded-xl font-black text-white shadow-md transition flex items-center justify-center gap-2 bg-stone-300 cursor-not-allowed text-xs sm:text-sm active:scale-[0.99]"
                    >
                        <span class="material-symbols-outlined text-[18px]">payments</span>
                        <span id="btn-process-text">BAYAR CASH</span>
                    </button>
                </div>
            </div>
</div>

{{-- FLOATING MOBILE CART BAR (lg:hidden) --}}
<div id="mobile-cart-bar" class="lg:hidden fixed bottom-4 left-3 right-3 z-30 hidden transition-all duration-300">
    <a 
        href="#cart-column"
        onclick="document.getElementById('cart-column')?.scrollIntoView({behavior: 'smooth'})"
        class="w-full bg-stone-900/95 backdrop-blur-md text-white p-3.5 rounded-2xl shadow-2xl flex items-center justify-between border border-white/20 active:scale-[0.98] transition hover:bg-stone-900"
    >
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-[#C1440E] text-white flex items-center justify-center font-black text-sm shadow-sm" id="mobile-cart-badge">
                0
            </div>
            <div>
                <span class="text-[10px] text-stone-300 font-bold uppercase tracking-wider block">Total Pesanan</span>
                <span class="text-base font-black text-amber-400 font-mono tracking-tight" id="mobile-cart-total">Rp 0</span>
            </div>
        </div>
        <div class="flex items-center gap-1.5 text-xs font-black bg-white/20 hover:bg-white/30 px-3.5 py-2 rounded-xl transition">
            <span>Bayar</span>
            <span class="material-symbols-outlined text-[16px]">arrow_downward</span>
        </div>
    </a>
</div>

{{-- MODAL PILIH VARIAN SUHU (HANGAT / DINGIN) KHUSUS MINUMAN --}}
<div id="modal-temp-variant" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-stone-900/60 backdrop-blur-sm p-4 transition-opacity">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-stone-200 flex flex-col space-y-4 animate-in fade-in zoom-in-95 duration-150">
        <div class="flex items-center justify-between pb-3 border-b border-stone-100">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-orange-50 text-[#C1440E] border border-orange-200/60">
                    <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 10h1a3 3 0 0 1 3 3v0a3 3 0 0 1-3 3h-1m-2 4H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2ZM9 2v2m3-2v2m3-2v2"/></svg>
                </span>
                <span class="text-xs font-black uppercase tracking-wider text-stone-700">Penyajian Minuman</span>
            </div>
            <button type="button" onclick="closeTempModal()" class="w-8 h-8 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 flex items-center justify-center transition cursor-pointer">
                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
            </button>
        </div>

        <div>
            <div class="flex items-baseline justify-between gap-2">
                <h3 id="modal-temp-name" class="font-extrabold text-stone-900 text-base leading-tight">Nama Minuman</h3>
                <span id="modal-temp-price" class="text-xs text-[#C1440E] font-black shrink-0">Rp 0</span>
            </div>
            <p class="text-[11px] text-stone-500 mt-1">Pilih temperatur penyajian pesanan untuk menu ini:</p>
        </div>

        <div class="grid grid-cols-2 gap-3 pt-1">
            <!-- Pilihan Dingin -->
            <button 
                type="button" 
                onclick="applyTempChoice('Dingin')" 
                class="group p-4 rounded-xl border-2 border-stone-200 hover:border-sky-500 bg-white hover:bg-sky-50/50 active:scale-95 transition-all flex flex-col items-center justify-center text-center space-y-2.5 cursor-pointer shadow-2xs hover:shadow-sm"
            >
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 border border-sky-200/80 flex items-center justify-center group-hover:bg-sky-500 group-hover:text-white transition duration-200">
                    <svg class="w-6 h-6 group-hover:scale-110 transition-transform duration-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 3h12l-1 15a3 3 0 0 1-3 3H10a3 3 0 0 1-3-3L6 3Zm2 5h8m-7 4h6"/></svg>
                </div>
                <div>
                    <span class="block font-black text-stone-900 group-hover:text-sky-700 text-sm tracking-wide">DINGIN</span>
                    <span class="block text-[10px] text-stone-500 group-hover:text-sky-600 font-medium">Segar Dingin Es</span>
                </div>
            </button>

            <!-- Pilihan Hangat -->
            <button 
                type="button" 
                onclick="applyTempChoice('Hangat')" 
                class="group p-4 rounded-xl border-2 border-stone-200 hover:border-amber-500 bg-white hover:bg-amber-50/50 active:scale-95 transition-all flex flex-col items-center justify-center text-center space-y-2.5 cursor-pointer shadow-2xs hover:shadow-sm"
            >
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 border border-amber-200/80 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition duration-200">
                    <svg class="w-6 h-6 group-hover:scale-110 transition-transform duration-200" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 10h1a3 3 0 0 1 3 3v0a3 3 0 0 1-3 3h-1m-2 4H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2ZM9 2v2m3-2v2m3-2v2"/></svg>
                </div>
                <div>
                    <span class="block font-black text-stone-900 group-hover:text-amber-700 text-sm tracking-wide">HANGAT</span>
                    <span class="block text-[10px] text-stone-500 group-hover:text-amber-600 font-medium">Seduh Hangat</span>
                </div>
            </button>
        </div>

        <button 
            type="button" 
            onclick="closeTempModal()" 
            class="w-full py-2.5 rounded-xl border border-stone-200 text-stone-600 font-bold text-xs hover:bg-stone-50 transition cursor-pointer"
        >
            Batal
        </button>
    </div>
</div>

{{-- RECEIPT MODAL (FALLBACK MODAL) --}}
<div id="receipt-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-stone-900/60 backdrop-blur-xs p-4">
    <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-stone-200 overflow-hidden">
        <div class="p-4 bg-emerald-600 text-white flex justify-between items-center">
            <div class="flex items-center gap-2 font-bold text-sm">
                <span class="material-symbols-outlined text-[20px]">check_circle</span>
                <span>Transaksi Kasir Berhasil Disimpan!</span>
            </div>
            <button type="button" onclick="closeReceiptModal()" class="text-white hover:text-stone-200 text-lg font-bold">✕</button>
        </div>

        <div class="p-4 max-h-[75vh] overflow-y-auto" id="receipt-modal-body">
            <!-- Thermal Receipt will be injected here -->
        </div>

        <div class="p-4 bg-stone-50 border-t border-stone-200 flex flex-wrap items-center justify-between gap-2.5">
            <div class="flex items-center gap-2">
                <span id="rpp02n-status-badge" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-stone-100 text-stone-700 border border-stone-300">
                    <span id="rpp02n-status-dot" class="w-1.5 h-1.5 rounded-full bg-stone-400"></span>
                    <span id="rpp02n-status-text">RPP02N (DT-58B)</span>
                </span>
            </div>

            <div class="flex items-center gap-2">
                <button 
                    type="button" 
                    id="btn-pos-print-rpp02n"
                    onclick="printPosModalToRPP02N()" 
                    class="px-4 py-2.5 bg-[#C1440E] hover:bg-[#a3380b] text-white font-bold rounded-xl text-xs shadow-sm transition flex items-center gap-1.5 active:scale-95"
                    title="Koneksikan & cetak langsung ke printer Bluetooth RPP02N"
                >
                    <span class="material-symbols-outlined text-[16px]">bluetooth</span>
                    <span>🖨️ Cetak ke RPP02N</span>
                </button>
                <button 
                    type="button" 
                    id="btn-pos-print-usb"
                    onclick="printPosModalUsb()" 
                    class="px-3.5 py-2.5 bg-stone-800 hover:bg-black text-white font-bold rounded-xl text-xs shadow-sm transition flex items-center gap-1.5 active:scale-95"
                    title="Cetak langsung menggunakan kabel data USB (Web Serial)"
                >
                    <span class="material-symbols-outlined text-[16px]">usb</span>
                    <span>Cetak via USB</span>
                </button>
                <button 
                    type="button" 
                    onclick="closeReceiptModal()" 
                    class="px-4 py-2.5 bg-stone-200 hover:bg-stone-300 text-stone-800 font-bold rounded-xl text-xs transition"
                >
                    Selesai
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    window.cart = {}; // { productId: { id, name, price, unit, qty, stock } }
    window.paymentMethod = 'CASH';

    window.formatRupiah = function(number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
    };

    window.clearSearch = function() {
        const input = document.getElementById('search-input');
        if (input) {
            input.value = '';
            input.dispatchEvent(new Event('input'));
            input.focus();
        }
    };

    window.filterCategory = function(catId, btn) {
        document.querySelectorAll('.category-btn').forEach(b => {
            b.className = 'category-btn px-3.5 py-1.5 rounded-xl font-semibold whitespace-nowrap transition bg-stone-100 text-stone-600 hover:bg-stone-200';
        });
        btn.className = 'category-btn active px-3.5 py-1.5 rounded-xl font-bold whitespace-nowrap transition bg-[#C1440E] text-white shadow-xs';

        document.querySelectorAll('.product-item').forEach(el => {
            const elCat = el.getAttribute('data-category');
            if (catId === 'all' || elCat === catId) {
                el.style.display = 'flex';
            } else {
                el.style.display = 'none';
            }
        });
    };

    const searchInput = document.getElementById('search-input');
    const clearSearchBtn = document.getElementById('btn-clear-search');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase().trim();
            if (clearSearchBtn) {
                if (query.length > 0) {
                    clearSearchBtn.classList.remove('hidden');
                } else {
                    clearSearchBtn.classList.add('hidden');
                }
            }
            document.querySelectorAll('.product-item').forEach(el => {
                const name = (el.querySelector('.product-title')?.textContent || '').toLowerCase();
                if (name.includes(query)) {
                    el.style.display = 'flex';
                } else {
                    el.style.display = 'none';
                }
            });
        });
    }

    window.clearSearch = function() {
        if (searchInput) {
            searchInput.value = '';
            searchInput.dispatchEvent(new Event('input'));
            searchInput.focus();
        }
    };

    window.refreshPosFilter = function(btn) {
        window.clearSearch();
        if (btn) {
            const icon = btn.querySelector('.material-symbols-outlined');
            if (icon) {
                icon.classList.add('transition-transform', 'duration-500', 'rotate-180');
                setTimeout(() => icon.classList.remove('rotate-180'), 500);
            }
        }
        const allBtn = document.querySelector('#category-pills .category-btn');
        if (allBtn) window.filterCategory('all', allBtn);
    };

    window.pendingTempProduct = null;

    window.posPromptTemp = function(id, name, price, unit, stock) {
        if (stock <= 0) {
            alert(`Stok produk "${name}" sedang habis.`);
            return;
        }

        window.pendingTempProduct = { id, name, price, unit, stock };
        
        const modal = document.getElementById('modal-temp-variant');
        const modalName = document.getElementById('modal-temp-name');
        const modalPrice = document.getElementById('modal-temp-price');

        if (modalName) modalName.textContent = name;
        if (modalPrice) modalPrice.textContent = window.formatRupiah(price) + ' / ' + (unit || 'cup');

        if (modal) modal.classList.remove('hidden');
    };

    window.closeTempModal = function() {
        window.pendingTempProduct = null;
        const modal = document.getElementById('modal-temp-variant');
        if (modal) modal.classList.add('hidden');
    };

    window.applyTempChoice = function(variant) {
        if (!window.pendingTempProduct) return;
        const p = window.pendingTempProduct;
        window.posAddToCartWithVariant(p.id, p.name, p.price, p.unit, p.stock, variant);
        window.closeTempModal();
    };

    window.posAddToCartWithVariant = function(id, name, price, unit, stock, variant) {
        if (stock <= 0) {
            alert(`Stok produk "${name}" sedang habis.`);
            return;
        }

        // Cek total kuantitas produk ini di keranjang (akumulasi semua varian hangat & dingin)
        let totalCurrentQty = 0;
        for (const k in window.cart) {
            if (window.cart[k].productId === id) {
                totalCurrentQty += window.cart[k].qty;
            }
        }

        if (totalCurrentQty >= stock) {
            alert(`Kuantitas di keranjang sudah mencapai batas sisa stok (${stock} ${unit}).`);
            return;
        }

        const cartKey = variant ? `${id}_${variant.toLowerCase()}` : `${id}`;
        let displayName = name;
        if (variant) {
            displayName = name.replace(/\s*\(\s*Hangat\s*\/\s*Dingin\s*\)/i, '').trim() + ` (${variant})`;
        }

        if (window.cart[cartKey]) {
            window.cart[cartKey].qty += 1;
        } else {
            window.cart[cartKey] = {
                key: cartKey,
                productId: id,
                name: displayName,
                rawName: name,
                variant: variant || null,
                price: price,
                unit: unit || 'porsi',
                qty: 1,
                stock: stock
            };
        }

        window.renderCart();
    };

    window.posAddToCart = function(id, name, price, unit, stock) {
        window.posAddToCartWithVariant(id, name, price, unit, stock, null);
    };
    window.addToCart = window.posAddToCart;

    window.updateCartQty = function(cartKey, delta) {
        if (!window.cart[cartKey]) return;
        const item = window.cart[cartKey];

        if (delta > 0 && item.stock !== undefined) {
            let totalQtyForProduct = 0;
            for (const k in window.cart) {
                if (window.cart[k].productId === item.productId) {
                    totalQtyForProduct += window.cart[k].qty;
                }
            }
            if (totalQtyForProduct >= item.stock) {
                alert(`Kuantitas maksimal adalah sisa stok yang tersedia (${item.stock} ${item.unit}).`);
                return;
            }
        }

        item.qty += delta;
        if (item.qty <= 0) {
            delete window.cart[cartKey];
        }
        window.renderCart();
    };

    window.setCartDirectQty = function(cartKey, newQtyVal) {
        if (!window.cart[cartKey]) return;
        const item = window.cart[cartKey];
        let qty = parseInt(newQtyVal, 10);
        
        if (isNaN(qty) || qty <= 0) {
            if (confirm(`Hapus "${item.name}" dari keranjang pesanan?`)) {
                delete window.cart[cartKey];
            }
            window.renderCart();
            return;
        }

        if (item.stock !== undefined) {
            let otherQtyForProduct = 0;
            for (const k in window.cart) {
                if (k !== cartKey && window.cart[k].productId === item.productId) {
                    otherQtyForProduct += window.cart[k].qty;
                }
            }
            if (otherQtyForProduct + qty > item.stock) {
                const maxAvailable = Math.max(0, item.stock - otherQtyForProduct);
                alert(`Kuantitas (${qty}) melebihi sisa stok yang tersedia (${item.stock} ${item.unit}). Jumlah disesuaikan ke stok maksimal (${maxAvailable}).`);
                qty = maxAvailable;
                if (qty <= 0) {
                    delete window.cart[cartKey];
                    window.renderCart();
                    return;
                }
            }
        }

        item.qty = qty;
        window.renderCart();
    };

    window.removeFromCart = function(cartKey) {
        delete window.cart[cartKey];
        window.renderCart();
    };

    window.clearCart = function() {
        window.cart = {};
        const discountInput = document.getElementById('input-discount');
        const amountPaidInput = document.getElementById('input-amount-paid');
        const customerInput = document.getElementById('input-customer-name');
        if (discountInput) discountInput.value = 0;
        if (amountPaidInput) amountPaidInput.value = '';
        if (customerInput) customerInput.value = '';
        window.renderCart();
    };

    window.setPaymentMethod = function(method) {
        window.paymentMethod = method;
        
        const btnCash = document.getElementById('btn-method-cash');
        const btnQris = document.getElementById('btn-method-qris');
        const cashContainer = document.getElementById('cash-tender-container');
        const qrisContainer = document.getElementById('qris-summary-container');
        const btnProcess = document.getElementById('btn-process');

        if (method === 'CASH') {
            if (btnCash) {
                btnCash.className = 'method-btn py-2.5 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition bg-emerald-600 text-white shadow-xs';
            }
            if (btnQris) {
                btnQris.className = 'method-btn py-2.5 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition text-stone-600 hover:text-stone-900';
            }
            if (cashContainer) cashContainer.classList.remove('hidden');
            if (qrisContainer) qrisContainer.classList.add('hidden');
        } else {
            if (btnQris) {
                btnQris.className = 'method-btn py-2.5 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition bg-sky-700 text-white shadow-xs';
            }
            if (btnCash) {
                btnCash.className = 'method-btn py-2.5 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition text-stone-600 hover:text-stone-900';
            }
            if (cashContainer) cashContainer.classList.add('hidden');
            if (qrisContainer) qrisContainer.classList.remove('hidden');
        }

        window.recalculate();
    };

    window.setExactAmount = function() {
        const total = window.calculateTotal();
        const amountInput = document.getElementById('input-amount-paid');
        if (amountInput) amountInput.value = total > 0 ? total : '';
        window.recalculate();
    };

    window.setNominal = function(val) {
        window.setPaymentMethod('CASH');
        const amountInput = document.getElementById('input-amount-paid');
        if (amountInput) amountInput.value = val;
        window.recalculate();
    };

    window.calculateSubtotal = function() {
        let subtotal = 0;
        for (const k in window.cart) {
            subtotal += window.cart[k].price * window.cart[k].qty;
        }
        return subtotal;
    };

    window.calculateTotal = function() {
        const subtotal = window.calculateSubtotal();
        const discountInput = document.getElementById('input-discount');
        const discount = Math.max(0, parseFloat(discountInput ? discountInput.value : 0) || 0);
        return Math.max(0, subtotal - discount);
    };

    window.renderCart = function() {
        const cartList = document.getElementById('cart-list');
        const clearBtn = document.getElementById('btn-clear-cart');
        const keys = Object.keys(window.cart);

        // Update badges pada katalog produk (akumulasi semua varian untuk tiap produk)
        document.querySelectorAll('.product-item').forEach(el => {
            const id = parseInt(el.getAttribute('data-id'));
            const badge = document.getElementById('badge-cart-' + id);
            const badgeQty = document.getElementById('badge-qty-' + id);

            let totalQtyForProduct = 0;
            for (const k in window.cart) {
                if (window.cart[k].productId === id) {
                    totalQtyForProduct += window.cart[k].qty;
                }
            }

            if (totalQtyForProduct > 0) {
                if (badge) badge.classList.remove('hidden');
                if (badgeQty) badgeQty.textContent = totalQtyForProduct + 'x';
                el.classList.add('border-[#C1440E]', 'shadow-xs', 'ring-1', 'ring-[#C1440E]/60');
            } else {
                if (badge) badge.classList.add('hidden');
                el.classList.remove('border-[#C1440E]', 'shadow-xs', 'ring-1', 'ring-[#C1440E]/60');
            }
        });

        if (keys.length === 0) {
            if (cartList) {
                cartList.innerHTML = `
                    <div id="cart-empty-state" class="py-8 text-center text-stone-400 space-y-2">
                        <span class="material-symbols-outlined text-[36px] text-stone-300">point_of_sale</span>
                        <p class="text-xs font-medium text-stone-500">Keranjang kasir masih kosong.</p>
                        <p class="text-[10px] text-stone-400">Klik menu di sebelah kiri untuk memasukkan pesanan.</p>
                    </div>
                `;
            }
            if (clearBtn) clearBtn.classList.add('hidden');
        } else {
            if (clearBtn) clearBtn.classList.remove('hidden');
            let html = '';
            for (const k in window.cart) {
                const item = window.cart[k];
                const variantBadge = item.variant 
                    ? (item.variant.toLowerCase() === 'dingin'
                        ? '<span class="inline-flex items-center gap-1 text-[9px] font-black px-1.5 py-0.5 rounded bg-sky-50 text-sky-700 border border-sky-200 uppercase tracking-wider">Dingin</span>'
                        : '<span class="inline-flex items-center gap-1 text-[9px] font-black px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200 uppercase tracking-wider">Hangat</span>')
                    : '';

                html += `
                    <div class="py-2.5 border-b border-stone-100 last:border-0 space-y-1.5">
                        <!-- Baris 1: Nama Produk Lengkap & Tombol Hapus -->
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0 flex-1">
                                <h5 class="font-extrabold text-stone-900 text-xs sm:text-sm leading-snug break-words" title="${item.name}">${item.name}</h5>
                                <div class="flex items-center gap-1.5 mt-0.5">
                                    <span class="text-[11px] text-stone-400 font-medium">${window.formatRupiah(item.price)} / ${item.unit}</span>
                                    ${variantBadge}
                                </div>
                            </div>
                            <button type="button" onclick="removeFromCart('${item.key}')" title="Hapus dari keranjang" class="text-stone-300 hover:text-rose-600 transition p-1 cursor-pointer shrink-0">
                                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z"/></svg>
                            </button>
                        </div>

                        <!-- Baris 2: Stepper Kuantitas (Bisa input langsung) & Subtotal Harga -->
                        <div class="flex items-center justify-between pt-0.5">
                            <div class="inline-flex items-center gap-1 bg-stone-100 p-0.5 rounded-lg border border-stone-200 shrink-0">
                                <button type="button" onclick="updateCartQty('${item.key}', -1)" title="Kurangi 1 (-)" class="w-6 h-6 rounded bg-white text-stone-700 hover:bg-stone-200 hover:text-stone-900 text-xs font-black shadow-2xs transition flex items-center justify-center cursor-pointer active:scale-95 select-none">-</button>
                                <input type="number" min="1" max="${item.stock || 9999}" value="${item.qty}" onchange="setCartDirectQty('${item.key}', this.value)" onfocus="this.select()" class="w-12 text-center font-black text-xs text-stone-900 bg-white border border-stone-200 rounded py-0.5 focus:outline-none focus:ring-1 focus:ring-[#C1440E] tabular-nums" title="Ketik jumlah pesanan langsung">
                                <button type="button" onclick="updateCartQty('${item.key}', 1)" title="Tambah 1 (+)" class="w-6 h-6 rounded bg-white text-stone-700 hover:bg-stone-200 hover:text-stone-900 text-xs font-black shadow-2xs transition flex items-center justify-center cursor-pointer active:scale-95 select-none">+</button>
                            </div>

                            <div class="text-right">
                                <span class="font-extrabold text-stone-900 text-xs sm:text-sm tabular-nums">${window.formatRupiah(item.price * item.qty)}</span>
                            </div>
                        </div>
                    </div>
                `;
            }
            if (cartList) cartList.innerHTML = html;
        }

        window.recalculate();
    };

    window.recalculate = function() {
        const subtotal = window.calculateSubtotal();
        const total = window.calculateTotal();
        const amountPaidInput = document.getElementById('input-amount-paid');
        let amountPaid = parseFloat(amountPaidInput ? amountPaidInput.value : 0) || 0;

        const labelSubtotal = document.getElementById('label-subtotal');
        const labelTotal = document.getElementById('label-total');
        const labelItemCount = document.getElementById('label-item-count');
        const qrisSummaryTotal = document.getElementById('qris-summary-total');

        const itemCount = Object.values(window.cart).reduce((acc, curr) => acc + curr.qty, 0);

        if (labelSubtotal) labelSubtotal.textContent = window.formatRupiah(subtotal);
        if (labelTotal) labelTotal.textContent = window.formatRupiah(total);
        if (labelItemCount) labelItemCount.textContent = `${itemCount} menu dipilih`;
        if (qrisSummaryTotal) qrisSummaryTotal.textContent = window.formatRupiah(total);

        // Update Floating Mobile Cart Bar
        const mobileCartBar = document.getElementById('mobile-cart-bar');
        const mobileCartBadge = document.getElementById('mobile-cart-badge');
        const mobileCartTotal = document.getElementById('mobile-cart-total');
        if (mobileCartBar) {
            if (itemCount > 0) {
                mobileCartBar.classList.remove('hidden');
                if (mobileCartBadge) mobileCartBadge.textContent = itemCount;
                if (mobileCartTotal) mobileCartTotal.textContent = window.formatRupiah(total);
            } else {
                mobileCartBar.classList.add('hidden');
            }
        }

        const change = Math.max(0, amountPaid - total);
        const shortfall = Math.max(0, total - amountPaid);

        const labelChange = document.getElementById('label-change');
        const labelShortfall = document.getElementById('label-shortfall');
        if (labelChange) labelChange.textContent = window.formatRupiah(change);
        if (labelShortfall) labelShortfall.textContent = window.formatRupiah(shortfall);

        const statusShortfall = document.getElementById('status-shortfall');
        const statusChange = document.getElementById('status-change');
        const btnProcess = document.getElementById('btn-process');
        const btnProcessText = document.getElementById('btn-process-text');

        const hasItems = Object.keys(window.cart).length > 0;

        if (window.paymentMethod === 'CASH') {
            if (btnProcessText) btnProcessText.textContent = 'BAYAR CASH';
            
            if (amountPaid < total && total > 0) {
                if (statusShortfall) statusShortfall.classList.remove('hidden');
                if (statusChange) statusChange.classList.add('hidden');
            } else {
                if (statusShortfall) statusShortfall.classList.add('hidden');
                if (statusChange) statusChange.classList.remove('hidden');
            }

            const isPaidEnough = (amountPaid >= total && total > 0);
            if (btnProcess) {
                if (hasItems && isPaidEnough) {
                    btnProcess.disabled = false;
                    btnProcess.className = 'w-full py-3.5 px-4 rounded-xl font-black text-white shadow-md transition flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] cursor-pointer text-xs sm:text-sm';
                } else {
                    btnProcess.disabled = true;
                    btnProcess.className = 'w-full py-3.5 px-4 rounded-xl font-black text-white shadow-md transition flex items-center justify-center gap-2 bg-stone-300 cursor-not-allowed text-xs sm:text-sm';
                }
            }
        } else {
            // QRIS Method
            if (btnProcessText) btnProcessText.textContent = 'LANJUT KE QRIS';
            if (statusShortfall) statusShortfall.classList.add('hidden');
            if (statusChange) statusChange.classList.add('hidden');

            if (btnProcess) {
                if (hasItems && total > 0) {
                    btnProcess.disabled = false;
                    btnProcess.className = 'w-full py-3.5 px-4 rounded-xl font-black text-white shadow-md transition flex items-center justify-center gap-2 bg-sky-700 hover:bg-sky-800 active:scale-[0.99] cursor-pointer text-xs sm:text-sm';
                } else {
                    btnProcess.disabled = true;
                    btnProcess.className = 'w-full py-3.5 px-4 rounded-xl font-black text-white shadow-md transition flex items-center justify-center gap-2 bg-stone-300 cursor-not-allowed text-xs sm:text-sm';
                }
            }
        }
    };

    window.submitTransaction = function() {
        const items = [];
        for (const k in window.cart) {
            items.push({
                product_id: parseInt(window.cart[k].productId),
                quantity: window.cart[k].qty,
                variant: window.cart[k].variant || null
            });
        }

        if (items.length === 0) {
            alert('Pilih minimal 1 menu sebelum checkout.');
            return;
        }

        const total = window.calculateTotal();
        const discountInput = document.getElementById('input-discount');
        const discount = Math.max(0, parseFloat(discountInput ? discountInput.value : 0) || 0);
        const amountPaidInput = document.getElementById('input-amount-paid');
        let amountPaid = parseFloat(amountPaidInput ? amountPaidInput.value : 0) || 0;
        const customerNameInput = document.getElementById('input-customer-name');
        const customerName = customerNameInput ? customerNameInput.value.trim() : '';

        if (!customerName) {
            alert('Wajib mengisi Nama Pelanggan sebelum memproses transaksi.');
            if (customerNameInput) {
                customerNameInput.focus();
                customerNameInput.classList.add('border-rose-500', 'ring-1', 'ring-rose-500');
            }
            return;
        } else if (customerNameInput) {
            customerNameInput.classList.remove('border-rose-500', 'ring-1', 'ring-rose-500');
        }

        const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';
        const btnProcess = document.getElementById('btn-process');

        if (window.paymentMethod === 'CASH') {
            if (amountPaid < total) {
                alert('Uang pembayaran tunai masih kurang dari total belanja.');
                return;
            }

            if (btnProcess) {
                btnProcess.disabled = true;
                btnProcess.innerHTML = `<span class="flex items-center gap-2">⏳ Menyimpan Transaksi Cash...</span>`;
            }

            fetch("{{ route('admin.pos.pay-cash') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    items: items,
                    amount_paid: amountPaid,
                    discount: discount,
                    customer_name: customerName || null
                })
            })
            .then(async (res) => {
                const data = await res.json();
                if (!res.ok) {
                    throw new Error(data.message || 'Gagal memproses pembayaran Cash.');
                }
                return data;
            })
            .then(data => {
                window.clearCart();
                if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else if (data.receipt) {
                    window.showReceiptModal(data.receipt);
                }
            })
            .catch(err => {
                if (btnProcess) {
                    btnProcess.disabled = false;
                    btnProcess.innerHTML = `<span class="material-symbols-outlined text-[18px]">payments</span><span id="btn-process-text">BAYAR CASH</span>`;
                }
                alert('Kesalahan Transaksi: ' + err.message);
            });

        } else if (window.paymentMethod === 'QRIS') {
            if (btnProcess) {
                btnProcess.disabled = true;
                btnProcess.innerHTML = `<span class="flex items-center gap-2">⏳ Menyiapkan Layar QRIS...</span>`;
            }

            fetch("{{ route('admin.pos.qris.prepare') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    items: items,
                    discount: discount,
                    customer_name: customerName || null
                })
            })
            .then(async (res) => {
                const data = await res.json();
                if (!res.ok) {
                    throw new Error(data.message || 'Gagal menyiapkan QRIS.');
                }
                return data;
            })
            .then(data => {
                if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                }
            })
            .catch(err => {
                if (btnProcess) {
                    btnProcess.disabled = false;
                    btnProcess.innerHTML = `<span class="material-symbols-outlined text-[18px]">qr_code_2</span><span id="btn-process-text">LANJUT KE QRIS</span>`;
                }
                alert('Kesalahan QRIS: ' + err.message);
            });
        }
    };

    window.showReceiptModal = function(receipt) {
        if (!receipt) return;

        let itemsHtml = '';
        (receipt.items || []).forEach(item => {
            itemsHtml += `
                <div>
                    <div class="font-bold text-stone-900">${item.name}</div>
                    <div class="flex justify-between text-stone-600 pl-2">
                        <span>${item.qty} x ${window.formatRupiah(item.price)}</span>
                        <span class="font-semibold">${window.formatRupiah(item.subtotal)}</span>
                    </div>
                </div>
            `;
        });

        const storeName = receipt.header?.store_name || "YAN'S FOOD";
        const storeAddress = receipt.header?.address || 'Bandung, Kp. Ciloa, RT.04/RW.10, Kec. Soreang';
        const storePhone = receipt.header?.phone || '082221222936';
        const orderNum = receipt.order_info?.number || '-';
        const cashierName = receipt.order_info?.cashier || 'Kasir';
        const orderDate = receipt.order_info?.date || '';
        const orderTime = receipt.order_info?.time || '';
        const subtotal = receipt.summary?.subtotal || 0;
        const discount = receipt.summary?.discount || 0;
        const total = receipt.summary?.total || 0;
        const method = receipt.payment?.method || window.paymentMethod;
        const paid = receipt.payment?.paid || 0;
        const change = receipt.payment?.change || 0;
        const footerMsg = receipt.footer?.message || 'Terima kasih atas kunjungan Anda!';
        const footerSub = receipt.footer?.sub_message || 'Selamat Menikmati';

        const html = `
            <div id="printable-receipt" class="bg-amber-50/50 p-6 rounded-xl border border-stone-200 text-stone-800 font-mono text-xs max-w-sm mx-auto shadow-sm">
                <div class="text-center pb-3 border-b border-dashed border-stone-300">
                    <h3 class="text-base font-bold text-stone-900 tracking-wider">${storeName}</h3>
                    <p class="text-stone-600">${storeAddress}</p>
                    <p class="text-stone-500">WA: ${storePhone}</p>
                </div>

                <div class="py-2 border-b border-dashed border-stone-300 space-y-1">
                    <div class="flex justify-between">
                        <span>No: ${orderNum}</span>
                        <span>Kasir: ${cashierName}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Pelanggan:</span>
                        <span class="font-bold text-stone-900">${receipt.order_info?.customer || customerName || '-'}</span>
                    </div>
                    <div class="flex justify-between text-stone-500">
                        <span>Tgl: ${orderDate}</span>
                        <span>Jam: ${orderTime.includes('WIB') ? orderTime : orderTime + ' WIB'}</span>
                    </div>
                </div>

                <div class="py-3 border-b border-dashed border-stone-300 space-y-2">
                    ${itemsHtml}
                </div>

                <div class="py-3 border-b border-dashed border-stone-300 space-y-1.5">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span>${window.formatRupiah(subtotal)}</span>
                    </div>
                    ${discount > 0 ? `
                        <div class="flex justify-between text-emerald-600">
                            <span>Diskon:</span>
                            <span>- ${window.formatRupiah(discount)}</span>
                        </div>
                    ` : ''}
                    <div class="flex justify-between font-bold text-sm text-stone-900 pt-1.5 border-t border-dotted border-stone-300">
                        <span>TOTAL:</span>
                        <span>${window.formatRupiah(total)}</span>
                    </div>
                    <div class="flex justify-between pt-1">
                        <span>Bayar (${method}):</span>
                        <span>${window.formatRupiah(paid)}</span>
                    </div>
                    <div class="flex justify-between font-bold text-stone-900">
                        <span>Kembalian:</span>
                        <span>${window.formatRupiah(change)}</span>
                    </div>
                </div>

                <div class="text-center pt-4 text-stone-500 space-y-1">
                    <p>${footerMsg}</p>
                    <p class="text-[10px]">${footerSub}</p>
                </div>
            </div>
        `;

        const modalBody = document.getElementById('receipt-modal-body');
        const modal = document.getElementById('receipt-modal');
        if (modalBody) modalBody.innerHTML = html;
        if (modal) modal.classList.remove('hidden');

        // Store latest receipt data for direct thermal printing
        window._latestReceiptData = receipt;

        // Auto print check
        if (localStorage.getItem('rpp02n_auto_print') === 'true') {
            setTimeout(() => {
                window.printPosModalToRPP02N();
            }, 600);
        }
    };

    window.printPosModalToRPP02N = async function() {
        const btn = document.getElementById('btn-pos-print-rpp02n');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = `<span class="material-symbols-outlined text-[16px] animate-spin">refresh</span><span>Menghubungkan...</span>`;
        }

        try {
            if (window.RPP02N && window._latestReceiptData) {
                await window.RPP02N.print(window._latestReceiptData);
            } else {
                alert('Modul printer belum siap atau browser tidak mendukung Web Bluetooth.');
            }
        } catch (e) {
            console.error(e);
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = `<span class="material-symbols-outlined text-[16px]">bluetooth</span><span>🖨️ Cetak ke RPP02N</span>`;
            }
        }
    };

    window.printPosModalUsb = async function() {
        const btn = document.getElementById('btn-pos-print-usb');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = `<span class="material-symbols-outlined text-[16px] animate-spin">refresh</span><span>Menghubungkan USB...</span>`;
        }

        try {
            if (window.RPP02N && window._latestReceiptData && navigator.serial) {
                await window.RPP02N.printUsb(window._latestReceiptData);
            } else {
                alert('Fitur Web Serial USB didukung pada Google Chrome / Edge Desktop. Pastikan printer terhubung kabel USB.');
            }
        } catch (e) {
            console.error(e);
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = `<span class="material-symbols-outlined text-[16px]">usb</span><span>Cetak via USB</span>`;
            }
        }
    };

    window.closeReceiptModal = function() {
        const modal = document.getElementById('receipt-modal');
        if (modal) modal.classList.add('hidden');
    };

    // Keyboard Shortcuts Support
    document.addEventListener('keydown', function(e) {
        // F9: Submit transaction
        if (e.key === 'F9') {
            e.preventDefault();
            const btn = document.getElementById('btn-process');
            if (btn && !btn.disabled) {
                btn.click();
            }
        }
        // F2: Focus search input
        if (e.key === 'F2') {
            e.preventDefault();
            const search = document.getElementById('search-input');
            if (search) search.focus();
        }
        // F4: Toggle payment method between CASH and QRIS
        if (e.key === 'F4') {
            e.preventDefault();
            window.setPaymentMethod(window.paymentMethod === 'CASH' ? 'QRIS' : 'CASH');
        }
        // Escape: Close receipt modal or clear search
        if (e.key === 'Escape') {
            const modal = document.getElementById('receipt-modal');
            if (modal && !modal.classList.contains('hidden')) {
                closeReceiptModal();
            }
        }
    });

    // Pulihkan keranjang jika kembali dari pembatalan sesi QRIS (§7.5)
    @if(session('restore_cart'))
    document.addEventListener('DOMContentLoaded', function() {
        const restored = @json(session('restore_cart'));
        if (Array.isArray(restored)) {
            restored.forEach(it => {
                const card = document.getElementById('product-card-' + it.product_id);
                if (card) {
                    const name = card.getAttribute('data-name');
                    const price = parseFloat(card.getAttribute('data-price'));
                    const unit = card.getAttribute('data-unit');
                    const stock = parseInt(card.getAttribute('data-stock'), 10);
                    for (let q = 0; q < it.quantity; q++) {
                        posAddToCart(it.product_id, name, price, unit, stock);
                    }
                }
            });
            window.setPaymentMethod('QRIS');
        }
    });
    @endif
</script>
@endpush
