{{-- Strip statistik satu panel. Variabel: $items = [['label'=>, 'value'=>, 'unit'=>?, 'note'=>?, 'accent'=>?bool], ...] --}}
<div class="sk-stats">
    @foreach($items as $it)
        <div class="sk-stat {{ !empty($it['accent']) ? 'is-accent' : '' }}">
            <p class="sk-stat-label">{{ $it['label'] }}</p>
            <p class="sk-stat-value">{{ $it['value'] }}@if(!empty($it['unit']))<small>{{ $it['unit'] }}</small>@endif</p>
            @if(!empty($it['note']))<p class="sk-stat-note">{!! $it['note'] !!}</p>@endif
        </div>
    @endforeach
</div>