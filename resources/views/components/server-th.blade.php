@props([
    'label',
    'sortKey' => null,
    'currentSortBy' => null,
    'currentSortDir' => null,
    'filterName' => null,
    'filterType' => 'none', // none | text | select | date-range
    'filterOptions' => [],
    'filterPlaceholder' => 'Cari...',
    'align' => 'left',
    'startDateName' => 'start_date',
    'endDateName' => 'end_date',
])

@php
    $isSorted = $sortKey && $currentSortBy === $sortKey && in_array($currentSortDir, ['asc', 'desc'], true);
    $nextDir = !$isSorted ? 'asc' : ($currentSortDir === 'asc' ? 'desc' : '');

    $sortQuery = request()->except(['page', 'sort_by', 'sort_direction']);
    if ($nextDir !== '') {
        $sortQuery['sort_by'] = $sortKey;
        $sortQuery['sort_direction'] = $nextDir;
    }
    $sortUrl = request()->url() . (!empty($sortQuery) ? '?' . http_build_query($sortQuery) : '');

    $hasActiveFilter = false;
    if ($filterType === 'date-range') {
        $hasActiveFilter = request()->filled($startDateName) || request()->filled($endDateName);
    } elseif ($filterName) {
        $hasActiveFilter = request()->filled($filterName);
    }

    $justifyClass = match ($align) {
        'center' => 'justify-center',
        'right'  => 'justify-end',
        default  => 'justify-start',
    };
@endphp

<th {{ $attributes->merge(['class' => 'py-3.5 px-4 select-none']) }}>
    <div class="inline-flex items-center gap-1.5 {{ $justifyClass }} w-full"
         x-data="{
             openFilter: false,
             popStyle: '',
             toggleFilter(btn) {
                 this.openFilter = !this.openFilter;
                 if (this.openFilter) {
                     this.$nextTick(() => {
                         const rect = btn.getBoundingClientRect();
                         const left = Math.min(Math.max(8, rect.left), window.innerWidth - 250);
                         const top = Math.min(rect.bottom + 6, window.innerHeight - 210);
                         this.popStyle = `position:fixed;left:${left}px;top:${top}px;z-index:80;width:240px;`;
                     });
                 }
             }
         }">
        @if($sortKey)
            <a href="{{ $sortUrl }}"
               class="inline-flex items-center gap-1 hover:text-bps-blue transition-colors group {{ $isSorted ? 'text-bps-blue font-black' : '' }}"
               title="Urutkan berdasarkan {{ $label }}">
                <span>{{ $label }}</span>
                <span class="text-[10px] {{ $isSorted ? 'text-bps-blue' : 'text-slate-300 group-hover:text-slate-500' }}">
                    @if($isSorted && $currentSortDir === 'asc')
                        <i class="fa-solid fa-sort-up"></i>
                    @elseif($isSorted && $currentSortDir === 'desc')
                        <i class="fa-solid fa-sort-down"></i>
                    @else
                        <i class="fa-solid fa-sort"></i>
                    @endif
                </span>
            </a>
        @else
            <span>{{ $label }}</span>
        @endif

        @if($filterType !== 'none' && ($filterName || $filterType === 'date-range'))
            <button type="button"
                    @click.stop="toggleFilter($el)"
                    class="relative p-1 rounded-md hover:bg-slate-200/70 transition cursor-pointer {{ $hasActiveFilter ? 'text-bps-blue bg-blue-50' : 'text-slate-400 hover:text-slate-600' }}"
                    title="Filter {{ $label }}">
                <i class="fa-solid fa-filter text-[9px]"></i>
                @if($hasActiveFilter)
                    <span class="absolute -top-0.5 -right-0.5 w-1.5 h-1.5 rounded-full bg-bps-blue"></span>
                @endif
            </button>

            <div x-show="openFilter"
                 x-cloak
                 @click.outside="openFilter = false"
                 @keydown.escape.window="openFilter = false"
                 :style="popStyle"
                 class="bg-white rounded-2xl border border-slate-200 shadow-2xl p-3 text-left normal-case tracking-normal font-medium text-slate-700">
                <form method="GET" action="{{ url()->current() }}" class="space-y-2.5">
                    @foreach(request()->except(['page', $filterName, $startDateName, $endDateName]) as $k => $v)
                        @if(is_scalar($v))
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endif
                    @endforeach

                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Filter {{ $label }}</p>

                    @if($filterType === 'select')
                        <select name="{{ $filterName }}" class="w-full text-xs font-semibold px-2.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none bg-slate-50">
                            <option value="">Semua</option>
                            @foreach($filterOptions as $optVal => $optLabel)
                                <option value="{{ $optVal }}" {{ (string) request($filterName) === (string) $optVal ? 'selected' : '' }}>
                                    {{ $optLabel }}
                                </option>
                            @endforeach
                        </select>
                    @elseif($filterType === 'date-range')
                        <div class="space-y-1.5">
                            <input type="date" name="{{ $startDateName }}" value="{{ request($startDateName) }}" class="w-full text-xs font-semibold px-2.5 py-1.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                            <input type="date" name="{{ $endDateName }}" value="{{ request($endDateName) }}" class="w-full text-xs font-semibold px-2.5 py-1.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                        </div>
                    @else
                        <input type="text" name="{{ $filterName }}" value="{{ request($filterName) }}" placeholder="{{ $filterPlaceholder }}"
                               class="w-full text-xs font-semibold px-2.5 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-bps-blue outline-none">
                    @endif

                    <div class="flex items-center justify-between gap-2 pt-1">
                        @php
                            $clearQuery = request()->except(['page', $filterName, $startDateName, $endDateName]);
                            $clearUrl = url()->current() . (!empty($clearQuery) ? '?' . http_build_query($clearQuery) : '');
                        @endphp
                        <a href="{{ $clearUrl }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-[11px] font-bold">Hapus</a>
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-bps-blue hover:bg-bps-dark text-white text-[11px] font-bold cursor-pointer">Terapkan</button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</th>
