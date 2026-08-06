<x-kpi-card
    title="Production Cost Today"
    icon="💸"
>

@foreach($dashboardProducts as $item)

@php
$trend = $item['today']['cost_trend'];
@endphp

<div class="gfms-row">

    <div>

        <div class="gfms-product">

            {{ $item['product']->name }}

        </div>

        <div class="gfms-sub">

            Today's Production Cost

        </div>

    </div>

    <div class="gfms-value">

        {{ formatMoney($item['today']['cost']) }}

    </div>

</div>


@if(!$loop->last)

<hr class="gfms-divider">

@endif

@endforeach



</x-kpi-card>
