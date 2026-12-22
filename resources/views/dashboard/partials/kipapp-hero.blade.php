@props([
    'cards' => [],
])

<div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-xs space-y-8">
    <div class="space-y-1">
        <p class="text-sm font-bold text-slate-700">Halo, {{ Auth::user()->name }}</p>
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
            Selamat Datang di <span class="text-emerald-600">SIMAKINBPS</span>
        </h2>
    </div>

    @if(count($cards) > 0)
    <div class="space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            @foreach($cards as $card)
                @php
                    $tone = $card['tone'] ?? 'green';
                    $bgClass = match($tone) {
                        'amber'  => 'bg-amber-500 hover:bg-amber-600',
                        'blue'   => 'bg-blue-600 hover:bg-blue-700',
                        'orange' => 'bg-orange-500 hover:bg-orange-600',
                        default  => 'bg-lime-600 hover:bg-lime-700',
                    };
                @endphp
                <a href="{{ $card['href'] ?? '#' }}"
                   class="{{ $bgClass }} text-white rounded-xl p-5 flex flex-col items-center justify-center text-center min-h-[116px] shadow-xs transition-colors">
                    <span class="text-3xl font-extrabold leading-none">{{ $card['value'] ?? '0' }}</span>
                    <span class="text-[11px] font-medium mt-2.5 leading-snug opacity-95">{{ $card['label'] ?? '' }}</span>
                </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
