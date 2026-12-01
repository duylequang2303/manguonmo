<?php

if (! function_exists('money')) {
    /**
     * Định dạng số tiền theo kiểu Việt Nam: 1299000 -> "1.299.000 đ".
     */
    function money(float|int|string|null $value): string
    {
        return number_format((float) $value, 0, ',', '.').' đ';
    }
}
