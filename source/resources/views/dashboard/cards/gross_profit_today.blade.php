<x-kpi-card
    title="Gross Profit Today"
    icon="📈"
>

@foreach($dashboardProducts as $item)

@php
$trend = $item['today']['gross_profit_trend'];
@endphp

<div class="gfms-row">

    <div>

        <div class="gfms-product">

            {{ $item['product']->name }}

        </div>

        <div class="gfms-sub">

            Today's Gross Profit

        </div>

    </div>

    <div class="gfms-value">

        {{ formatMoney($item['today']['gross_profit']) }}

    </div>

</div>

<div class="gfms-progress">

<div class="gfms-progress-fill"

style="width:{{ min(($item['today']['gross_profit'] / max($item['today']['targets']['profit'],1))*100,100) }}%">

</div>

</div>

@if(!$loop->last)

<hr class="gfms-divider">

@endif

@endforeach

<div class="gfms-footer">

<div>

<span style="color:{{ $trend['color'] }}">

{{ $trend['arrow'] }}

{{ $trend['percent'] }}%

</span>

<div class="gfms-sub">

vs Yesterday

</div>

</div>

@php

$badgeClass =
str_contains($trend['rating'],'Excellent')
? 'good'
: (
str_contains($trend['rating'],'Attention')
? 'bad'
: 'normal'
);

@endphp

<span class="gfms-badge {{ $badgeClass }}">

{{ $trend['rating'] }}

</span>

</div>

</x-kpi-card>
