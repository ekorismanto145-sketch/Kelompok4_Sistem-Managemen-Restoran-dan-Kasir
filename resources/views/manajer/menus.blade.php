<x-app-layout title="Kelola Menu · PesanAja">
    <style>
        .menu-file-input::file-selector-button {
            background-color: #e2e8f0;
            color: #1e293b;
            border: 0;
            border-radius: 0.5rem;
            padding: 0.45rem 0.75rem;
            margin-right: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .menu-file-input::file-selector-button:hover {
            background-color: #475569;
            color: #ffffff;
        }
    </style>
    <div class="min-h-screen md:flex">
        <aside class="hidden w-60 shrink-0 bg-[#1E2A47] p-5 text-white md:block">
            <div class="text-xl font-extrabold">Pesan<span class="text-[#E4572E]">Aja</span></div>
            <nav class="mt-8 space-y-1 text-sm">
                <a href="{{ route('manajer.dashboard') }}" class="flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-slate-300 hover:bg-white/5">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('manajer.orders.index') }}" class="flex items-center gap-2.5 rounded-xl px-3.5 py-2.5 text-slate-300 hover:bg-white/5">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                    <span>Pesanan</span>
                </a>
                <a href="{{ route('manajer.menus.index') }}" class="flex items-center gap-2.5 rounded-xl bg-white/10 px-3.5 py-2.5 font-semibold">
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

        <main class="flex-1 p-4 md:p-8">
            <div class="mx-auto max-w-5xl">
                <h1 class="text-xl font-extrabold">Kelola Menu</h1>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-700">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-xs font-medium text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Form Tambah Menu --}}
                <form method="POST" action="{{ route('manajer.menus.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-3 rounded-2xl border border-slate-200 bg-white p-5 sm:grid-cols-2">
                    @csrf
                    <input type="text" name="name" placeholder="Nama menu" required class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                    <select name="category_id" required class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <input type="number" name="price" placeholder="Harga (Rp)" min="0" inputmode="numeric" required class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                    <input type="number" name="stock" placeholder="Stok" min="0" inputmode="numeric" required class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                    <input type="file" name="image" accept="image/*" class="menu-file-input w-full rounded-xl border border-slate-200 bg-slate-50 p-1.5 text-xs text-slate-600">
                    <input type="text" name="description" placeholder="Deskripsi singkat" class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm sm:col-span-2">
                    <div class="sm:col-span-2 flex flex-wrap items-center gap-x-6 gap-y-2.5 pt-1 text-sm">
                        <label class="flex cursor-pointer items-center gap-2 whitespace-nowrap"><input type="checkbox" name="is_available" value="1" checked class="rounded border-slate-300 text-[#E4572E] focus:ring-[#E4572E]"> Tersedia</label>
                        <label class="flex cursor-pointer items-center gap-2 whitespace-nowrap"><input type="checkbox" name="has_spicy_level" value="1" class="rounded border-slate-300 text-[#E4572E] focus:ring-[#E4572E]"> Punya Level Pedas</label>
                        <label class="flex cursor-pointer items-center gap-2 whitespace-nowrap"><input type="checkbox" name="has_temperature_option" value="1" class="rounded border-slate-300 text-[#E4572E] focus:ring-[#E4572E]"> Opsi Hot / Ice</label>
                    </div>
                    <div class="sm:col-span-2 sm:text-right">
                        <button type="submit" class="w-full rounded-xl bg-[#E4572E] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#d14922] sm:w-auto">
                            Tambah Menu
                        </button>
                    </div>
                </form>

                {{-- Daftar Menu (Grid seperti Customer) --}}
                <div class="mt-6 grid grid-cols-2 items-start gap-3 md:grid-cols-3 lg:grid-cols-4">
                    @foreach ($menus as $menu)
                        <div x-data="{ editing: false }" class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-3 shadow-sm {{ !$menu->is_available ? 'opacity-75' : '' }}">
                            <div>
                                <div class="relative mb-2.5 aspect-square overflow-hidden rounded-xl bg-slate-100">
                                    @if ($menu->image_url)
                                        <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" referrerpolicy="no-referrer" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full items-center justify-center text-xs font-medium text-slate-400">
                                            {{ $menu->category->name }}
                                        </div>
                                    @endif
                                    @if (!$menu->is_available)
                                        <span class="absolute inset-0 flex items-center justify-center bg-slate-900/50 text-xs font-bold tracking-wider text-white">HABIS</span>
                                    @endif
                                </div>

                                <p class="text-[11px] font-semibold text-slate-400">{{ $menu->category->name }}</p>
                                <h3 class="text-sm font-bold leading-snug">{{ $menu->name }}</h3>
                                @if ($menu->has_spicy_level || $menu->has_temperature_option)
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ collect([$menu->has_spicy_level ? 'Level 0–8' : null, $menu->has_temperature_option ? 'Hot / Ice' : null])->filter()->implode(' · ') }}
                                    </p>
                                @elseif ($menu->description)
                                    <p class="mt-0.5 line-clamp-2 text-xs text-slate-500">{{ $menu->description }}</p>
                                @endif
                            </div>

                            <div class="mt-3">
                                <div class="flex items-center justify-between gap-2">
                                    <x-price :amount="$menu->price" class="text-sm font-bold text-[#E4572E]" />
                                    @php
                                        $stockBadgeClass = match (true) {
                                            $menu->stock > 100 => 'bg-emerald-100 text-emerald-800',
                                            $menu->stock >= 50 => 'bg-amber-100 text-amber-800',
                                            default => 'bg-red-100 text-red-800',
                                        };
                                    @endphp
                                    <span class="rounded-full px-2 py-0.5 text-[11px] font-bold {{ $stockBadgeClass }}">
                                        Stok: {{ $menu->stock }}
                                    </span>
                                </div>
                                <div class="mt-2 flex items-center gap-2">
                                    <button type="button" @click="editing = !editing" class="flex-1 rounded-lg bg-slate-100 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-200">
                                        <span x-text="editing ? 'Batal' : 'Edit'"></span>
                                    </button>
                                    <form method="POST" action="{{ route('manajer.menus.destroy', $menu) }}" onsubmit="return confirm('Hapus menu ini?')" class="flex-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background-color: #dc2626; color: #ffffff;" class="w-full rounded-lg py-1.5 text-xs font-semibold hover:opacity-90">Hapus</button>
                                    </form>
                                </div>
                            </div>

                            <form x-show="editing" x-cloak method="POST" action="{{ route('manajer.menus.update', $menu) }}" enctype="multipart/form-data"
                                  class="mt-3 space-y-2 border-t border-slate-100 pt-3">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label class="mb-0.5 block text-[11px] font-semibold text-slate-600">Nama Menu</label>
                                    <input type="text" name="name" value="{{ $menu->name }}" placeholder="Nama Menu" required class="w-full rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs">
                                </div>
                                <div>
                                    <label class="mb-0.5 block text-[11px] font-semibold text-slate-600">Kategori</label>
                                    <select name="category_id" required class="w-full rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs">
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}" @selected($menu->category_id === $cat->id)>{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-1 flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-600">Stok: {{ $menu->stock }}</span>
                                    @if ($menu->stock < 50)
                                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-bold text-amber-800">Stok Menipis</span>
                                    @endif
                                </div>
                                <div>
                                    <label class="mb-0.5 block text-[11px] font-semibold text-slate-600">Harga (Rp)</label>
                                    <input type="number" name="price" value="{{ $menu->price }}" placeholder="Harga (Rp)" min="0" inputmode="numeric" required class="w-full rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs">
                                </div>
                                <div>
                                    <label class="mb-0.5 block text-[11px] font-semibold text-slate-600">Stok</label>
                                    <input type="number" name="stock" value="{{ $menu->stock }}" placeholder="Stok" min="0" inputmode="numeric" required class="w-full rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs">
                                </div>
                                <div>
                                    <label class="mb-0.5 block text-[11px] font-semibold text-slate-600">Gambar Menu</label>
                                    <input type="file" name="image" accept="image/*" class="menu-file-input w-full rounded-xl border border-slate-200 bg-slate-50 p-1 text-[11px] text-slate-600">
                                </div>
                                <div>
                                    <label class="mb-0.5 block text-[11px] font-semibold text-slate-600">Deskripsi</label>
                                    <input type="text" name="description" value="{{ $menu->description }}" placeholder="Deskripsi" class="w-full rounded-xl border border-slate-200 px-2.5 py-1.5 text-xs">
                                </div>
                                <div class="flex flex-col gap-2.5 py-1.5 text-xs">
                                    <label class="flex cursor-pointer items-center gap-2"><input type="checkbox" name="is_available" value="1" @checked($menu->is_available) class="rounded border-slate-300 text-[#E4572E] focus:ring-[#E4572E]"> Tersedia</label>
                                    <label class="flex cursor-pointer items-center gap-2"><input type="checkbox" name="has_spicy_level" value="1" @checked($menu->has_spicy_level) class="rounded border-slate-300 text-[#E4572E] focus:ring-[#E4572E]"> Punya Level Pedas</label>
                                    <label class="flex cursor-pointer items-center gap-2"><input type="checkbox" name="has_temperature_option" value="1" @checked($menu->has_temperature_option) class="rounded border-slate-300 text-[#E4572E] focus:ring-[#E4572E]"> Opsi Hot / Ice</label>
                                </div>
                                <button type="submit" class="w-full rounded-xl bg-[#2A9D8F] py-2 text-xs font-bold text-white hover:opacity-90">Simpan</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
