<x-kpi-card
    title="Production Cost This Year"
    icon="💸"
>

@foreach($dashboardProducts as $item)

@php
$trend = $item['year']['cost_trend'];
@endphp

<div class="gfms-row">

    <div>

        <div class="gfms-product">

            {{ $item['product']->name }}

        </div>

        <div class="gfms-sub">

            This Year Production Cost

        </div>

    </div>

    <div class="gfms-value">

        {{ formatMoney($item['year']['cost']) }}

    </div>

</div>



@if(!$loop->last)

<hr class="gfms-divider">

@endif

@endforeach

</x-kpi-card>
