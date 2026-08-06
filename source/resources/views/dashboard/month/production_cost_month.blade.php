<x-kpi-card
    title="Production Cost This Month"
    icon="💸"
>

@foreach($dashboardProducts as $item)

@php
$trend = $item['month']['cost_trend'];
@endphp

<div class="gfms-row">

    <div>

        <div class="gfms-product">

            {{ $item['product']->name }}

        </div>

        <div class="gfms-sub">

            This Month Production Cost

        </div>

    </div>

    <div class="gfms-value">

        {{ formatMoney($item['month']['cost']) }}

    </div>

</div>



@if(!$loop->last)

<hr class="gfms-divider">

@endif

@endforeach

</x-kpi-card>
