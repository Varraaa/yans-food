<!DOCTYPE html>
<html lang="id" class="h-full bg-stone-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? "Admin Panel — Yan's Food" }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo/Favicon Yans Food.svg') }}">

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Tailwind / Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="h-full font-sans text-stone-800 bg-stone-100 flex flex-col antialiased">

    <!-- TOP NAVBAR -->
    <nav class="fixed top-0 z-30 w-full bg-white border-b border-stone-200">
        <div class="px-3 sm:px-4 lg:px-6 py-2.5 sm:py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Mobile Hamburger Button -->
                    <button id="toggle-sidebar-mobile" type="button" class="p-2 text-stone-600 rounded-xl lg:hidden hover:bg-stone-100 focus:outline-none focus:ring-2 focus:ring-stone-200 transition active:scale-95" aria-label="Buka Menu">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <!-- Brand -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 sm:gap-2.5">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-gradient-to-br from-[#D6A253] via-[#C1440E] to-[#8F3209] p-[1.5px] shadow-xs shrink-0">
                            <div class="w-full h-full rounded-[9px] bg-[#E2631C] flex items-center justify-center overflow-hidden">
                                <img src="{{ asset('images/logo/Icon Yans Food.svg') }}" 
                                     alt="Yan's Food" 
                                     class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div class="leading-tight">
                            <span class="self-center text-sm sm:text-base font-extrabold whitespace-nowrap text-stone-900 tracking-wide font-serif">YAN'S FOOD</span>
                            <span class="block text-[9px] sm:text-[10px] uppercase font-bold text-[#C1440E] tracking-widest">Admin Panel</span>
                        </div>
                    </a>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Public Website Preview Link -->
                    <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-stone-600 bg-stone-100 hover:bg-stone-200 rounded-lg transition">
                        <svg class="w-4 h-4 text-stone-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm6.377-5.023A3.99 3.99 0 0 0 15 13.908V13a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v.908a3.99 3.99 0 0 0-3.377 2.069A8.966 8.966 0 0 1 3.05 12H6a2 2 0 0 0 2-2V9a2 2 0 0 0 2-2V4.05A8.97 8.97 0 0 1 12 3c1.238 0 2.41.252 3.472.709A2.001 2.001 0 0 0 17 5v2a2 2 0 0 0 2 2h1.95a8.966 8.966 0 0 1-2.573 6.977Z"/></svg>
                        <span>Lihat Web</span>
                    </a>

                    <!-- Admin Profile & Logout -->
                    <div class="flex items-center gap-2 sm:gap-3 pl-2 sm:pl-3 border-l border-stone-200">
                        <div class="text-right hidden md:block">
                            <div class="text-xs font-bold text-stone-900">{{ Auth::user()->name ?? 'Owner Yan\'s Food' }}</div>
                            <div class="text-[10px] font-semibold text-[#C1440E]">Owner &amp; Admin Utama</div>
                        </div>
                        <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin keluar dari panel admin?')" class="p-1.5 sm:p-2 text-rose-600 hover:bg-rose-50 rounded-lg text-xs font-bold transition flex items-center gap-1" title="Keluar / Logout">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                <span class="hidden sm:inline text-xs">Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- SIDEBAR WRAPPER -->
    <aside id="sidebar" class="fixed top-0 left-0 z-50 w-72 sm:w-64 max-w-[85vw] h-screen pt-0 lg:pt-14 transition-transform -translate-x-full bg-white border-r border-stone-200 lg:translate-x-0 shadow-2xl lg:shadow-none flex flex-col justify-between" aria-label="Sidebar">
        <!-- Close button inside drawer on mobile -->
        <div class="lg:hidden flex items-center justify-between px-4 py-2.5 border-b border-stone-100 shrink-0">
            <span class="text-[11px] font-bold text-stone-400 uppercase tracking-wider">Navigasi Admin</span>
            <button id="close-sidebar-mobile" type="button" class="w-8 h-8 rounded-lg bg-stone-100 text-stone-600 hover:bg-stone-200 flex items-center justify-center font-bold text-sm transition" aria-label="Tutup Menu">
                ✕
            </button>
        </div>
        <div class="h-full px-3 pt-2 pb-4 overflow-y-auto sidebar-scroll">
            <ul class="space-y-1 font-medium text-xs">

                {{-- MAIN --}}
                <li class="pt-1 pb-1 px-3 text-[10px] font-black tracking-wider text-stone-400 uppercase">
                    MAIN
                </li>
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center p-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#C1440E] text-white font-bold shadow-sm' : 'text-stone-700 hover:bg-stone-100' }}">
                        <svg class="w-4 h-4 mr-3 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4h6v6H4V4Zm10 10h6v6h-6v-6Zm0-10h6v6h-6V4Zm-10 10h6v6H4v-6Z"/></svg>
                        <span>Dashboard</span>
                    </a>
                </li>

                {{-- TRANSACTION --}}
                <li class="pt-4 pb-1 px-3 text-[10px] font-black tracking-wider text-stone-400 uppercase">
                    TRANSACTION
                </li>
                <li>
                    <a href="{{ route('admin.pos.index') }}" class="flex items-center p-2.5 rounded-xl transition {{ request()->routeIs('admin.pos.*') ? 'bg-[#C1440E] text-white font-bold shadow-sm' : 'text-stone-700 hover:bg-stone-100' }}">
                        <svg class="w-4 h-4 mr-3 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/></svg>
                        <span>Kasir</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.transactions.index') }}" class="flex items-center p-2.5 rounded-xl transition {{ request()->routeIs('admin.transactions.*') ? 'bg-[#C1440E] text-white font-bold shadow-sm' : 'text-stone-700 hover:bg-stone-100' }}">
                        <svg class="w-4 h-4 mr-3 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 8h6m-6 4h6m-6 4h4M5 3v18l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V3l-2 1-2-1-2 1-2-1-2 1-2-1-2 1-2-1Z"/></svg>
                        <span>Riwayat</span>
                    </a>
                </li>

                {{-- CATALOG --}}
                <li class="pt-4 pb-1 px-3 text-[10px] font-black tracking-wider text-stone-400 uppercase">
                    CATALOG
                </li>
                <li>
                    <a href="{{ route('admin.products.index') }}" class="flex items-center p-2.5 rounded-xl transition {{ request()->routeIs('admin.products.*') ? 'bg-[#C1440E] text-white font-bold shadow-sm' : 'text-stone-700 hover:bg-stone-100' }}">
                        <svg class="w-4 h-4 mr-3 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10V6a3 3 0 0 1 3-3v0a3 3 0 0 1 3 3v4m3-2 .917 11.923A1 1 0 0 1 17.92 21H6.08a1 1 0 0 1-.997-1.077L6 8h12Z"/></svg>
                        <span>Produk</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.recipes.index') }}" class="flex items-center p-2.5 rounded-xl transition {{ request()->routeIs('admin.recipes.*') ? 'bg-[#C1440E] text-white font-bold shadow-sm' : 'text-stone-700 hover:bg-stone-100' }}">
                        <svg class="w-4 h-4 mr-3 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v13H7a2 2 0 0 0-2 2Zm0 0a2 2 0 0 0 2 2h12M9 3v14m7 0v4"/></svg>
                        <span>Resep</span>
                    </a>
                </li>

                {{-- FINANCE --}}
                <li class="pt-4 pb-1 px-3 text-[10px] font-black tracking-wider text-stone-400 uppercase">
                    FINANCE
                </li>
                <li>
                    <a href="{{ route('admin.expenses.index') }}" class="flex items-center p-2.5 rounded-xl transition {{ request()->routeIs('admin.expenses.*') ? 'bg-[#C1440E] text-white font-bold shadow-sm' : 'text-stone-700 hover:bg-stone-100' }}">
                        <svg class="w-4 h-4 mr-3 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2Zm0 0V6a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v2m7 3h.01M16 14h.01"/></svg>
                        <span>Pengeluaran</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center p-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.*') ? 'bg-[#C1440E] text-white font-bold shadow-sm' : 'text-stone-700 hover:bg-stone-100' }}">
                        <svg class="w-4 h-4 mr-3 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6.025A7.5 7.5 0 1 0 17.975 14H10V6.025Z"/><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 3c-.169 0-.334.014-.5.025V11h7.975c.011-.166.025-.331.025-.5A7.5 7.5 0 0 0 13.5 3Z"/></svg>
                        <span>Laporan</span>
                    </a>
                </li>

                {{-- SYSTEM --}}
                <li class="pt-4 pb-1 px-3 text-[10px] font-black tracking-wider text-stone-400 uppercase">
                    SYSTEM
                </li>
                <li>
                    <a href="{{ route('admin.printers.index') }}" class="flex items-center p-2.5 rounded-xl transition {{ request()->routeIs('admin.printers.*') ? 'bg-[#C1440E] text-white font-bold shadow-sm' : 'text-stone-700 hover:bg-stone-100' }}">
                        <svg class="w-4 h-4 mr-3 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linejoin="round" stroke-width="2" d="M16.444 18H19a1 1 0 0 0 1-1v-5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1h2.556M17 11V5a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v6h10ZM7 15h10v4a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1v-4Z"/></svg>
                        <span>Printer</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center p-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-[#C1440E] text-white font-bold shadow-sm' : 'text-stone-700 hover:bg-stone-100' }}">
                        <svg class="w-4 h-4 mr-3 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M4.5 17H4a1 1 0 0 1-1-1 3 3 0 0 1 3-3h1m0-3.05a2.5 2.5 0 1 1 0-4.9 2.5 2.5 0 0 1 0 4.9M19.5 17h.5a1 1 0 0 0 1-1 3 3 0 0 0-3-3h-1m0-3.05a2.5 2.5 0 1 0 0-4.9 2.5 2.5 0 0 0 0 4.9M15 19H9a1 1 0 0 1-1-1 4 4 0 0 1 4-4h2a4 4 0 0 1 4 4 1 1 0 0 1-1 1Zm-3-8a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/></svg>
                        <span>Pengguna</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center p-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-[#C1440E] text-white font-bold shadow-sm' : 'text-stone-700 hover:bg-stone-100' }}">
                        <svg class="w-4 h-4 mr-3 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13v-2a1 1 0 0 0-1-1h-.757l-.427-1.032.535-.536a1 1 0 0 0 0-1.414l-1.414-1.414a1 1 0 0 0-1.414 0l-.536.535L15 6.757V6a1 1 0 0 0-1-1h-2a1 1 0 0 0-1 1v.757l-1.032.427-.536-.535a1 1 0 0 0-1.414 0L6.604 8.066a1 1 0 0 0 0 1.414l.535.536L6.712 11H6a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h.712l.427 1.032-.535.536a1 1 0 0 0 0 1.414l1.414 1.414a1 1 0 0 0 1.414 0l.536-.535 1.032.427V20a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-.757l1.032-.427.536.535a1 1 0 0 0 1.414 0l1.414-1.414a1 1 0 0 0 0-1.414l-.535-.536.427-1.032H20a1 1 0 0 0 1-1ZM12 15a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"/></svg>
                        <span>Pengaturan</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <!-- MOBILE SIDEBAR BACKDROP -->
    <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-stone-900/60 backdrop-blur-xs lg:hidden transition-opacity"></div>

    <!-- MAIN CONTENT AREA -->
    <div class="px-3 sm:px-5 lg:px-6 py-4 lg:ml-64 pt-16 sm:pt-20 min-h-screen flex flex-col justify-between overflow-x-hidden">
        <main class="space-y-4 max-w-full">
            {{-- FLASH NOTIFICATIONS --}}
            @if(session('success'))
                <div class="p-3.5 sm:p-4 mb-3 sm:mb-4 text-xs font-semibold text-emerald-800 bg-emerald-50 rounded-xl border border-emerald-200 flex items-center justify-between shadow-xs" role="alert">
                    <div class="flex items-center gap-2">
                        <span>✅</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-800 hover:opacity-75 p-1">✕</button>
                </div>
            @endif

            @if(session('error'))
                <div class="p-3.5 sm:p-4 mb-3 sm:mb-4 text-xs font-semibold text-rose-800 bg-rose-50 rounded-xl border border-rose-200 flex items-center justify-between shadow-xs" role="alert">
                    <div class="flex items-center gap-2">
                        <span>⚠️</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-800 hover:opacity-75 p-1">✕</button>
                </div>
            @endif

            @if($errors->any())
                <div class="p-3.5 sm:p-4 mb-3 sm:mb-4 text-xs font-semibold text-rose-800 bg-rose-50 rounded-xl border border-rose-200" role="alert">
                    <div class="font-bold mb-1">Perhatian! Ada beberapa kesalahan:</div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- PAGE CONTENT -->
            @yield('content')
        </main>

        <footer class="pt-8 pb-4 text-center text-xs text-stone-400">
            &copy; {{ date('Y') }} Yan's Food Management System. Dikelola oleh Owner &amp; Admin Yan's Food.
        </footer>
    </div>

    <!-- Mobile Sidebar Toggle Script -->
    <script>
        const toggleBtn = document.getElementById('toggle-sidebar-mobile');
        const closeBtn = document.getElementById('close-sidebar-mobile');
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden', !sidebar.classList.contains('-translate-x-full'));
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        if (backdrop) backdrop.addEventListener('click', closeSidebar);

        // Auto close when clicking any menu link on mobile
        document.querySelectorAll('#sidebar a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) closeSidebar();
            });
        });
    </script>

    <!-- RPP02N (DT-58B) Thermal Printer Driver -->
    <script src="{{ asset('js/thermal-printer.js') }}"></script>

    @stack('scripts')
</body>
</html>
