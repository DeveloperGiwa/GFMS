<x-kpi-card
    title="Revenue This Month"
    icon="💰"
>

@foreach($dashboardProducts as $item)

@php
$trend = $item['month']['revenue_trend'];
@endphp

<div class="gfms-row">

    <div>

        <div class="gfms-product">
            {{ $item['product']->name }}
        </div>

        <div class="gfms-sub">
            This Month Revenue
        </div>

    </div>

    <div class="gfms-value">

        {{ formatMoney($item['month']['revenue']) }}

    </div>

</div>

<div class="gfms-progress">

    <div class="gfms-progress-fill"
         style="width:{{ min(($item['month']['revenue'] / max($item['month']['targets']['revenue'],1))*100,100) }}%">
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
                vs Last Month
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
