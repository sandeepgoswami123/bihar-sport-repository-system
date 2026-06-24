<?php

if (!function_exists('getDynamicPerPageOptions')) {
    /**
     * Get dynamic per_page options based on total count
     */
    function getDynamicPerPageOptions($totalCount)
    {
        return \App\Services\PaginationService::getDynamicPerPageOptions($totalCount);
    }
}

if (!function_exists('getSafePerPageValue')) {
    /**
     * Get safe per_page value with performance limits
     */
    function getSafePerPageValue($requestedPerPage, $totalCount, $default = 15)
    {
        return \App\Services\PaginationService::getSafePerPageValue($requestedPerPage, $totalCount, $default);
    }
}

if (!function_exists('getPerPageLabel')) {
    /**
     * Get formatted label for per_page option
     */
    function getPerPageLabel($option, $totalCount)
    {
        return \App\Services\PaginationService::getPerPageLabel($option, $totalCount);
    }
}