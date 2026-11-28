@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    {{-- WELCOME & QUICK ACTION BANNER --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-stone-200">
        <div class="mb-5">
            <h1 class="text-xl sm:text-2xl font-black text-stone-900 font-serif">
                Selamat Datang, {{ Auth::user()->name ?? 'Owner Yan\'s Food' }}!
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Panel kendali utama sistem kasir POS &amp; manajemen produk Yan's Food.
            </p>
        </div>

        {{-- 4 QUICK SHORTCUTS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
            <!-- 1. KASIR -->
            <a href="{{ route('admin.pos.index') }}" class="group relative p-4 sm:p-5 rounded-2xl bg-white border border-stone-200/90 hover:border-[#C1440E]/60 shadow-xs hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-[#C1440E] border border-amber-200/80 text-[10px] font-black tracking-wider uppercase">
                            <svg class="w-3.5 h-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/></svg>
                            <span>POS KASIR</span>
                        </span>
                        <svg class="w-4 h-4 text-stone-300 group-hover:text-[#C1440E] group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <h4 class="font-extrabold text-stone-900 text-sm sm:text-base tracking-tight group-hover:text-[#C1440E] transition-colors">Buka Kasir</h4>
                    <p class="text-[11px] text-stone-500 mt-1 leading-relaxed">Transaksi kilat, tunai/QRIS &amp; cetak struk</p>
                </div>
                <div class="mt-3 pt-3 border-t border-stone-100 flex items-center text-[11px] font-bold text-[#C1440E]">
                    <span>Buka POS Sekarang</span>
                    <span class="ml-1 text-xs">→</span>
                </div>
            </a>

            <!-- 2. KATALOG PRODUK -->
            <a href="{{ route('admin.products.index') }}" class="group relative p-4 sm:p-5 rounded-2xl bg-white border border-stone-200/90 hover:border-indigo-500/60 shadow-xs hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-200/80 text-[10px] font-black tracking-wider uppercase">
                            <svg class="w-3.5 h-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10V6a3 3 0 0 1 3-3v0a3 3 0 0 1 3 3v4m3-2 .917 11.923A1 1 0 0 1 17.92 21H6.08a1 1 0 0 1-.997-1.077L6 8h12Z"/></svg>
                            <span>KATALOG</span>
                        </span>
                        <svg class="w-4 h-4 text-stone-300 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <h4 class="font-extrabold text-stone-900 text-sm sm:text-base tracking-tight group-hover:text-indigo-600 transition-colors">Kelola Produk</h4>
                    <p class="text-[11px] text-stone-500 mt-1 leading-relaxed">Katalog menu, status ketersediaan &amp; harga</p>
                </div>
                <div class="mt-3 pt-3 border-t border-stone-100 flex items-center text-[11px] font-bold text-indigo-600">
                    <span>Atur Menu &amp; Stok</span>
                    <span class="ml-1 text-xs">→</span>
                </div>
            </a>

            <!-- 3. BIAYA OPERASIONAL -->
            <a href="{{ route('admin.expenses.create') }}" class="group relative p-4 sm:p-5 rounded-2xl bg-white border border-stone-200/90 hover:border-rose-500/60 shadow-xs hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200/80 text-[10px] font-black tracking-wider uppercase">
                            <svg class="w-3.5 h-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2Zm0 0V6a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v2m7 3h.01M16 14h.01"/></svg>
                            <span>BIAYA DAPUR</span>
                        </span>
                        <svg class="w-4 h-4 text-stone-300 group-hover:text-rose-600 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <h4 class="font-extrabold text-stone-900 text-sm sm:text-base tracking-tight group-hover:text-rose-600 transition-colors">Catat Pengeluaran</h4>
                    <p class="text-[11px] text-stone-500 mt-1 leading-relaxed">Belanja bahan baku, gas LPG &amp; kemasan</p>
                </div>
                <div class="mt-3 pt-3 border-t border-stone-100 flex items-center text-[11px] font-bold text-rose-600">
                    <span>Tambah Pengeluaran</span>
                    <span class="ml-1 text-xs">→</span>
                </div>
            </a>

            <!-- 4. LAPORAN & REKAP -->
            <a href="{{ route('admin.reports.index') }}" class="group relative p-4 sm:p-5 rounded-2xl bg-white border border-stone-200/90 hover:border-emerald-500/60 shadow-xs hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-[10px] font-black tracking-wider uppercase">
                            <svg class="w-3.5 h-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6.025A7.5 7.5 0 1 0 17.975 14H10V6.025Z"/><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 3c-.169 0-.334.014-.5.025V11h7.975c.011-.166.025-.331.025-.5A7.5 7.5 0 0 0 13.5 3Z"/></svg>
                            <span>REKAPITULASI</span>
                        </span>
                        <svg class="w-4 h-4 text-stone-300 group-hover:text-emerald-600 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                    <h4 class="font-extrabold text-stone-900 text-sm sm:text-base tracking-tight group-hover:text-emerald-600 transition-colors">Laporan &amp; Ekspor</h4>
                    <p class="text-[11px] text-stone-500 mt-1 leading-relaxed">Analisis laba rugi, omset &amp; unduh CSV</p>
                </div>
                <div class="mt-3 pt-3 border-t border-stone-100 flex items-center text-[11px] font-bold text-emerald-600">
                    <span>Lihat Rekap Keuangan</span>
                    <span class="ml-1 text-xs">→</span>
                </div>
            </a>
        </div>
    </div>

    {{-- 6 SUMMARY KPI CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <!-- 1. PENDAPATAN POS HARI INI -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">Omset Kasir POS (Hari Ini)</span>
                <h3 class="text-2xl font-black text-stone-900 mt-1">Rp {{ number_format($kpis['revenue_today'], 0, ',', '.') }}</h3>
            </div>
            <p class="text-[11px] text-stone-400 mt-2 font-medium">{{ $kpis['transactions_today'] }} transaksi selesai hari ini</p>
        </div>

        <!-- 2. TRANSAKSI HARI INI -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">Total Transaksi (Hari Ini)</span>
                <h3 class="text-2xl font-black text-indigo-600 mt-1">{{ $kpis['transactions_today'] }} Struk</h3>
            </div>
            <p class="text-[11px] text-stone-400 mt-2 font-medium">Pelayanan kasir luring di kasir</p>
        </div>

        <!-- 3. PENGELUARAN HARI INI -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">Pengeluaran Dapur (Hari Ini)</span>
                <h3 class="text-2xl font-black text-rose-600 mt-1">Rp {{ number_format($kpis['expenses_today'], 0, ',', '.') }}</h3>
            </div>
            <p class="text-[11px] text-stone-400 mt-2 font-medium">Bahan baku &amp; operasional disetujui</p>
        </div>

        <!-- 4. LABA BERSIH HARI INI -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">Laba Bersih Kasir (Hari Ini)</span>
                <h3 class="text-2xl font-black {{ $kpis['simple_net_profit_today'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }} mt-1">
                    Rp {{ number_format($kpis['simple_net_profit_today'], 0, ',', '.') }}
                </h3>
            </div>
            <p class="text-[11px] text-stone-400 mt-2 font-medium">Omset Kasir POS - Pengeluaran</p>
        </div>

        <!-- 5. TOTAL PRODUK -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">Total Menu &amp; Produk</span>
                <h3 class="text-2xl font-black text-sky-700 mt-1">{{ $kpis['total_products'] }} Item</h3>
            </div>
            <p class="text-[11px] text-stone-400 mt-2 font-medium">Menu aktif di kasir &amp; katalog online</p>
        </div>

        <!-- 6. PERINGATAN STOK MENIPIS -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold text-stone-500 uppercase tracking-wider">Peringatan Stok Rendah</span>
                <h3 class="text-2xl font-black {{ $kpis['low_stock_count'] > 0 ? 'text-amber-600' : 'text-emerald-600' }} mt-1">
                    {{ $kpis['low_stock_count'] }} Item
                </h3>
            </div>
            <p class="text-[11px] text-stone-400 mt-2 font-medium">Produk dengan stok &le; 10 porsi</p>
        </div>
    </div>

    {{-- SIDE-BY-SIDE TABLES: LOW STOCK PRODUCTS & LATEST TRANSACTIONS --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- LOW STOCK PRODUCTS -->
        <div class="bg-white rounded-2xl shadow-sm border border-stone-200 overflow-hidden">
            <div class="p-4 border-b border-stone-200 flex items-center justify-between">
                <h4 class="font-bold text-stone-900 text-sm">Status Stok Produk (Perhatian)</h4>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-[#C1440E] hover:underline">
                    Lihat Semua Produk →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs whitespace-nowrap min-w-[460px]">
                    <thead class="bg-stone-50 text-stone-600 font-bold border-b border-stone-200 uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="py-2.5 px-4">Nama Produk</th>
                            <th class="py-2.5 px-4">Harga</th>
                            <th class="py-2.5 px-4 text-center">Stok</th>
                            <th class="py-2.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($lowStockProducts as $prod)
                            <tr class="hover:bg-stone-50 transition">
                                <td class="py-3 px-4">
                                    <div class="font-bold text-stone-900">{{ $prod->name }}</div>
                                    <div class="text-[11px] text-stone-400">{{ $prod->category->name ?? 'Kategori Umum' }}</div>
                                </td>
                                <td class="py-3 px-4 font-mono text-stone-800">
                                    Rp {{ number_format($prod->price, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $prod->stock <= 5 ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $prod->stock }} {{ $prod->unit ?? 'pcs' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <a href="{{ route('admin.products.edit', $prod->id) }}" class="text-indigo-600 hover:text-indigo-800 font-bold text-xs">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-stone-400 text-xs">
                                    Semua stok produk dalam kondisi aman (&gt; 10 porsi).
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- LATEST POS TRANSACTIONS -->
        <div class="bg-white rounded-2xl shadow-sm border border-stone-200 overflow-hidden">
            <div class="p-4 border-b border-stone-200 flex items-center justify-between">
                <h4 class="font-bold text-stone-900 text-sm">Transaksi Kasir Terakhir</h4>
                <a href="{{ route('admin.transactions.index') }}" class="text-xs font-bold text-[#C1440E] hover:underline">
                    Lihat Semua →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs whitespace-nowrap min-w-[460px]">
                    <thead class="bg-stone-50 text-stone-600 font-bold border-b border-stone-200 uppercase tracking-wider text-[10px]">
                        <tr>
                            <th class="py-2.5 px-4">No. Transaksi</th>
                            <th class="py-2.5 px-4">Waktu</th>
                            <th class="py-2.5 px-4 text-center">Metode</th>
                            <th class="py-2.5 px-4 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($latestTransactions as $tx)
                            <tr class="hover:bg-stone-50 transition">
                                <td class="py-3 px-4 font-mono font-bold text-stone-800">
                                    {{ $tx->transaction_number }}
                                </td>
                                <td class="py-3 px-4 font-mono text-stone-500">
                                    {{ \Carbon\Carbon::parse($tx->transaction_date)->format('d M') }} {{ $tx->transaction_time }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-stone-100 text-stone-700">
                                        {{ $tx->payment_method }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right font-black text-[#C1440E]">
                                    Rp {{ number_format($tx->total, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-stone-400 text-xs">
                                    Belum ada transaksi kasir hari ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
