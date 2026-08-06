<?php

use Illuminate\Support\HtmlString;

if (! function_exists('formatMoney')) {

    function formatMoney($amount, $decimals = 2, ...$ignored)
    {
        $amount = (float) $amount;

        $fullAmount = '₦' . number_format($amount, 2);

        if ($amount < 10000) {

            $display = '₦' . number_format($amount, $decimals);

        } elseif ($amount < 1000000) {

            $display = '₦' . number_format($amount / 1000, 1) . 'K';

        } elseif ($amount < 1000000000) {

            $display = '₦' . number_format($amount / 1000000, 2) . 'M';

        } else {

            $display = '₦' . number_format($amount / 1000000000, 2) . 'B';

        }

        return new HtmlString(
            '<span class="gfms-money" title="'.$fullAmount.'">'.$display.'</span>'
        );
    }

}
