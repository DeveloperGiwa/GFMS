<x-kpi-card
    title="Current Stock"
    icon="📦"
>

@foreach($dashboardProducts as $item)

@php

$stock = $item['stock'];

if($stock <= 0){

    $status = '🔴 Out of Stock';
    $badge = 'bad';
    $color = '#dc2626';

}elseif($stock <= 100){

    $status = '🟡 Low Stock';
    $badge = 'normal';
    $color = '#f59e0b';

}else{

    $status = '🟢 Healthy';
    $badge = 'good';
    $color = '#16a34a';

}

@endphp

<div class="gfms-row">

    <div>

        <div class="gfms-product">

            {{ $item['product']->name }}

        </div>

        <div class="gfms-sub">

            Available Stock

        </div>

    </div>

    <div class="gfms-value">

        {{ number_format($stock) }}

        <small>Bags</small>

    </div>

</div>

<div class="gfms-progress">

    <div class="gfms-progress-fill"

         style="width:{{ min(($stock/500)*100,100) }}%;
                background:{{ $color }}">

    </div>

</div>

@if(!$loop->last)

<hr class="gfms-divider">

@endif

@endforeach

<div class="gfms-footer">

    <div>

        @if(isset($color))

            <span style="color:{{ $color }}">
                Inventory Status
            </span>

        @else

            <span style="color:#64748b">
                Inventory Status
            </span>

        @endif

        <div class="gfms-sub">
            Live Factory Stock
        </div>

    </div>

    @if(isset($badge) && isset($status))

        <span class="gfms-badge {{ $badge }}">
            {{ $status }}
        </span>

    @else

        <span class="gfms-badge normal">
            No Stock Data
        </span>

    @endif

</div>
</x-kpi-card>
