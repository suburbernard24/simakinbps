{{-- Akses cepat berupa tautan ringkas. Variabel: $links = [['href'=>, 'label'=>, 'icon'=>, 'badge'=>?int, 'badgeLabel'=>?], ...] --}}
<div class="sk-quick" role="navigation" aria-label="Akses cepat">
    @foreach($links as $l)
        <a href="{{ $l['href'] }}" @if(!empty($l['desc'])) title="{{ $l['desc'] }}" @endif>
            <i class="{{ $l['icon'] }}"></i>
            <span>{{ $l['label'] }}</span>
            @if(isset($l['badge']) && $l['badge'] > 0)
                <span class="sk-pill warn" style="padding:.0625rem .4rem">{{ $l['badge'] }} {{ $l['badgeLabel'] ?? '' }}</span>
            @endif
        </a>
    @endforeach
</div>