<x-kpi-card
    title="Production Today"
    icon="🏭"
>

@foreach($dashboardProducts as $item)

@php
$trend = $item['today']['production_trend'];
@endphp

<div class="gfms-row">

    <div>

        <div class="gfms-product">

            {{ $item['product']->name }}

        </div>

        <div class="gfms-sub">

            Today's Production

        </div>

    </div>

    <div class="gfms-value">

        {{ number_format($item['today']['production']) }}

        <small>Bags</small>

    </div>

</div>

<div class="gfms-progress">

<div class="gfms-progress-fill"

style="width:{{ min(($item['today']['production'] / max($item['today']['targets']['production'],1))*100,100) }}%">

</div>

</div>

@if(!$loop->last)

<hr class="gfms-divider">

@endif

@endforeach

<div class="gfms-footer">

    <div>

        @if(isset($trend))

            <span style="color:{{ $trend['color'] }}">
                {{ $trend['arrow'] }}
                {{ $trend['percent'] }}%
            </span>

            <div class="gfms-sub">
                vs Yesterday
            </div>

        @else

            <span class="gfms-sub">
                No comparison yet
            </span>

        @endif

    </div>

    @if(isset($trend))

        @php

            $badgeClass =
                str_contains($trend['rating'], 'Excellent')
                    ? 'good'
                    : (
                        str_contains($trend['rating'], 'Attention')
                            ? 'bad'
                            : 'normal'
                    );

        @endphp

        <span class="gfms-badge {{ $badgeClass }}">
            {{ $trend['rating'] }}
        </span>

    @endif

</div>
</x-kpi-card>
