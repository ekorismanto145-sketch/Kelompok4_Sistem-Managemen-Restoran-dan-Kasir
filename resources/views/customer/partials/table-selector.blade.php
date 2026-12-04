<div x-show="type === 'dine_in'" x-data="{ selectedTable: '{{ old('table_number', '') }}' }" class="space-y-1.5">
    <input type="hidden" name="table_number" :value="type === 'dine_in' ? selectedTable : ''">

    <div class="flex items-center justify-between text-[11px]">
        <span class="font-semibold text-slate-600">
            Pilih Nomor Meja <span x-show="selectedTable" class="text-emerald-700">(Meja <span x-text="selectedTable"></span>)</span>
        </span>
        <div class="flex items-center gap-2 text-[10px] text-slate-500">
            <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Tersedia</span>
            <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-slate-300"></span>Terpakai</span>
        </div>
    </div>

    <div class="grid max-h-40 grid-cols-5 gap-1.5 overflow-y-auto rounded-xl border border-slate-200 bg-slate-50 p-2">
        @for ($num = 1; $num <= 100; $num++)
            @php $isOccupied = in_array($num, $occupiedTables ?? [], true); @endphp
            <button type="button"
                    @if ($isOccupied) disabled @else @click="selectedTable = '{{ $num }}'" @endif
                    :class="{{ $isOccupied ? "'bg-slate-200 text-slate-400 border-slate-200 cursor-not-allowed'" : "(selectedTable == '$num' ? 'bg-emerald-600 text-white border-emerald-600 font-bold ring-2 ring-emerald-300' : 'bg-emerald-50 text-emerald-700 border-emerald-300 hover:bg-emerald-100')" }}"
                    class="rounded-lg border py-1.5 text-center text-xs transition">
                {{ $num }}
            </button>
        @endfor
    </div>
</div>
