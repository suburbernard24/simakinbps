@props([
    'href',
    'title',
    'description',
    'icon',
    'color' => 'blue', // blue | emerald | indigo | amber
    'badgeCount' => null,
    'badgeLabel' => 'Menunggu',
])

@php
    $themes = [
        'blue'    => ['bg' => 'bg-blue-50 dark:bg-blue-900/30', 'text' => 'text-bps-blue dark:text-blue-400', 'border' => 'hover:border-bps-blue/50', 'badge' => 'bg-bps-blue text-white'],
        'emerald' => ['bg' => 'bg-emerald-50 dark:bg-emerald-900/30', 'text' => 'text-emerald-600 dark:text-emerald-400', 'border' => 'hover:border-emerald-400', 'badge' => 'bg-emerald-600 text-white'],
        'indigo'  => ['bg' => 'bg-indigo-50 dark:bg-indigo-900/30', 'text' => 'text-indigo-600 dark:text-indigo-400', 'border' => 'hover:border-indigo-400', 'badge' => 'bg-indigo-600 text-white'],
        'amber'   => ['bg' => 'bg-amber-50 dark:bg-amber-900/30', 'text' => 'text-amber-600 dark:text-amber-400', 'border' => 'hover:border-amber-400', 'badge' => 'bg-amber-600 text-white'],
    ];
    $t = $themes[$color] ?? $themes['blue'];
@endphp

<a href="{{ $href }}"
   class="group p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 {{ $t['border'] }} shadow-xs hover:shadow-sm transition-all duration-150 flex items-start gap-3.5 cursor-pointer">
    <div class="w-10 h-10 rounded-lg {{ $t['bg'] }} {{ $t['text'] }} flex items-center justify-center text-sm shrink-0">
        <i class="{{ $icon }}"></i>
    </div>
    <div class="min-w-0 flex-1">
        <div class="flex items-center justify-between gap-2">
            <h4 class="text-sm font-semibold text-slate-900 dark:text-white group-hover:text-bps-blue dark:group-hover:text-blue-400 transition-colors truncate">
                {{ $title }}
            </h4>
            @if($badgeCount !== null)
                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold shrink-0 {{ $badgeCount > 0 ? 'bg-rose-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">
                    {{ $badgeCount }} {{ $badgeLabel }}
                </span>
            @endif
        </div>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
            {{ $description }}
        </p>
    </div>
</a>
