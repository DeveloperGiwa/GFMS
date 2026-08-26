<x-kpi-card
    title="Gross Profit This Year"
    icon="📈"
>

@foreach($dashboardProducts as $item)

@php
$trend = $item['year']['gross_profit_trend'];
@endphp

<div class="gfms-row">

    <div>

        <div class="gfms-product">

            {{ $item['product']->name }}

        </div>

        <div class="gfms-sub">

            This Year Gross Profit

        </div>

    </div>

    <div class="gfms-value">

        {{ formatMoney($item['year']['gross_profit']) }}

    </div>

</div>

<div class="gfms-progress">

<div class="gfms-progress-fill"

style="width:{{ min(($item['year']['gross_profit'] / max($item['year']['targets']['profit'],1))*100,100) }}%">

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
                vs Last Year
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
