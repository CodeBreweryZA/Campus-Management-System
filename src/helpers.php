<?php
function formatCurrency(float $amount): string {
    return 'R' . number_format($amount, 2);
}

function isValidMark($mark): bool {
    if (!is_numeric($mark)) {
        return false;
    }
    $markValue = (float)$mark;
    return ($markValue >= 0 && $markValue <= 100);
}
