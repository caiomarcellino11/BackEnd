@props([
    'titulo',
    'valor',
    'cor' => '#38bdf8'
])

<div class="kpi">
    <span>{{ $titulo }}</span>

    <strong style="color: {{ $cor }};">
        {{ $valor }}
    </strong>
</div>