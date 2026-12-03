<x-app-layout title="Dashboard Manajer · PesanAja">
    <div x-data="{ navOpen: false }" class="min-h-screen md:flex">
        <aside class="hidden w-60 shrink-0 bg-[#1E2A47] p-5 text-white md:block">
            <div class="text-xl font-extrabold">Pesan<span class="text-[#E4572E]">Aja</span></div>
            <nav class="mt-8 space-y-1 text-sm">
                <a href="{{ route('manajer.dashboard') }}" class="flex items-center gap-2.5 rounded-xl bg-white/10 px-3.5 py-2.5 font-semibold">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('manajer.orders.index') }}" class="flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-slate-300 hover:bg-white/5">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                    <span>Pesanan</span>
                </a>
                <a href="{{ route('manajer.menus.index') }}" class="flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-slate-300 hover:bg-white/5">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    <span>Menu</span>
                </a>
                <a href="{{ route('manajer.categories.index') }}" class="flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-slate-300 hover:bg-white/5">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                    <span>Kategori</span>
                </a>
                <a href="{{ route('manajer.kasir.index') }}" class="flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-slate-300 hover:bg-white/5">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <span>Akun Kasir</span>
                </a>
                <a href="{{ route('manajer.reports') }}" class="flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-slate-300 hover:bg-white/5">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                    <span>Laporan</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-slate-300 hover:bg-white/5">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>Profil</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="pt-4">
                    @csrf
                    <button type="submit" style="background-color: #dc2626; color: #ffffff;" class="flex w-full items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-left font-semibold hover:opacity-90">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </nav>
        </aside>

        <div class="flex-1 min-w-0">
            <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 md:hidden">
                <span class="text-lg font-extrabold">Pesan<span class="text-[#E4572E]">Aja</span></span>
                <button type="button" @click="navOpen = !navOpen" aria-label="Menu"
                        class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-[#1E2A47] hover:bg-slate-50">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </header>

            <nav x-show="navOpen" x-cloak class="border-b border-slate-200 bg-[#1E2A47] px-4 py-3 text-sm text-white md:hidden">
                <a href="{{ route('manajer.dashboard') }}" class="flex items-center gap-2.5 py-2 font-semibold">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('manajer.orders.index') }}" class="flex items-center gap-2.5 py-2 text-slate-300">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                    <span>Pesanan</span>
                </a>
                <a href="{{ route('manajer.menus.index') }}" class="flex items-center gap-2.5 py-2 text-slate-300">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    <span>Menu</span>
                </a>
                <a href="{{ route('manajer.categories.index') }}" class="flex items-center gap-2.5 py-2 text-slate-300">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                    <span>Kategori</span>
                </a>
                <a href="{{ route('manajer.kasir.index') }}" class="flex items-center gap-2.5 py-2 text-slate-300">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    <span>Akun Kasir</span>
                </a>
                <a href="{{ route('manajer.reports') }}" class="flex items-center gap-2.5 py-2 text-slate-300">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                    <span>Laporan</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 py-2 text-slate-300">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>Profil</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="pt-3">
                    @csrf
                    <button type="submit" style="background-color: #dc2626; color: #ffffff;" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 font-semibold hover:opacity-90">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </nav>

            <main class="mx-auto max-w-6xl p-4 md:p-8">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h1 class="text-xl font-extrabold text-[#1E2A47]">Ringkasan hari ini</h1>
                    <span class="rounded-xl border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-600 shadow-sm">
                        {{ now()->locale('id')->translatedFormat('l, d M Y') }}
                    </span>
                </div>

                @if ($lowStockMenus->isNotEmpty())
                    <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-sm font-bold">Notifikasi Stok Menipis (&lt; 50)</p>
                                <p class="mt-0.5 text-xs">
                                    {{ $lowStockMenus->map(fn ($m) => "{$m->name} ({$m->stock})")->implode(', ') }}
                                </p>
                            </div>
                            <a href="{{ route('manajer.menus.index') }}" class="rounded-xl bg-amber-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-amber-700">
                                Perbarui Stok
                            </a>
                        </div>
                    </div>
                @endif

                <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div style="background-color: #fff5f2;" class="rounded-2xl border border-orange-100 p-5">
                        <p class="text-xs font-semibold text-slate-500">Omzet</p>
                        <p class="mt-1.5 text-2xl font-extrabold text-[#1E2A47]"><x-price :amount="$omzetToday" /></p>
                    </div>
                    <div style="background-color: #f0f7ff;" class="rounded-2xl border border-blue-100 p-5">
                        <p class="text-xs font-semibold text-slate-500">Pesanan</p>
                        <p class="mt-1.5 text-2xl font-extrabold text-[#1E2A47]">{{ $ordersToday }}</p>
                    </div>
                    <div style="background-color: #f0fdf9;" class="rounded-2xl border border-teal-100 p-5">
                        <p class="text-xs font-semibold text-slate-500">Rata-rata / pesanan</p>
                        <p class="mt-1.5 text-2xl font-extrabold text-[#1E2A47]"><x-price :amount="$avgOrder" /></p>
                    </div>
                </div>

                <style>
                    .mgr-bottom-grid { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
                    @media (min-width: 1024px) {
                        .mgr-bottom-grid { grid-template-columns: 7fr 5fr; }
                    }
                </style>
                <div class="mgr-bottom-grid mt-6">
                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="text-sm font-bold text-[#1E2A47]">Pesanan per jam</h2>
                        @php $maxHourly = max(1, $hourlyOrders->max()); @endphp
                        <div class="mt-4 flex h-44 items-end gap-2 pt-4">
                            @foreach ($hourlyOrders as $hour => $count)
                                <div class="flex flex-1 flex-col items-center gap-1">
                                    <span class="text-[10px] font-semibold text-slate-500">{{ $count }}</span>
                                    <div class="w-full rounded-t-md {{ $count === $maxHourly && $count > 0 ? 'bg-[#E4572E]' : 'bg-[#3D7DD8]' }}"
                                         style="height: {{ max(10, (int) round(($count / $maxHourly) * 110)) }}px"></div>
                                    <span class="text-[10px] text-slate-400">{{ $hour }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="text-sm font-bold text-[#1E2A47]">Menu terlaris</h2>
                        <ul class="mt-4 space-y-2.5 text-sm">
                            @forelse ($topMenus as $idx => $item)
                                <li class="flex items-center justify-between border-b border-slate-100 pb-2">
                                    <span>{{ $idx + 1 }}. {{ $item->menu_name }}</span>
                                    <span class="font-bold text-[#E4572E]">{{ $item->total_qty }}</span>
                                </li>
                            @empty
                                <li class="text-xs text-slate-400">Belum ada pesanan hari ini.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>
