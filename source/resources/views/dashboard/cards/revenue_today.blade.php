<x-kpi-card
    title="Revenue Today"
    icon="💰"
>

@foreach($dashboardProducts as $item)

@php
$trend = $item['today']['revenue_trend'];
@endphp

<div class="gfms-row">

    <div>

        <div class="gfms-product">
            {{ $item['product']->name }}
        </div>

        <div class="gfms-sub">
            Today's Revenue
        </div>

    </div>

    <div class="gfms-value">

        {{ formatMoney($item['today']['revenue']) }}

    </div>

</div>

<div class="gfms-progress">

    <div class="gfms-progress-fill"
         style="width:{{ min(($item['today']['revenue'] / max($item['today']['targets']['revenue'],1))*100,100) }}%">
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
