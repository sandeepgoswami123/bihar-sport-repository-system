<?php

namespace App\Services;

/**
 * Dynamic Pagination Service
 * 
 * Automatically generates per_page options based on total data count:
 * - Base options: 5, 10, 15, 20, 50, 100, 200, 500
 * - For > 500: adds 1000
 * - For > 1000: adds 2000  
 * - For > 2000: adds 5000
 * - For > 5000: adds 10000
 * - For > 10000: adds incremental options (20k, 30k, etc.)
 * - For datasets ≤ 50000: adds "All" option
 * 
 * Performance limits:
 * - Maximum per_page capped at 10000 for performance
 * - "All" option only for datasets ≤ 50000 records
 */
class PaginationService
{
    /**
     * Get safe per_page value with performance limits
     */
    public static function getSafePerPageValue($requestedPerPage, $totalCount, $default = 15)
    {
        $perPage = $requestedPerPage ?: $default;
        
        // Limit per_page to prevent performance issues
        $maxPerPage = min($totalCount, 10000);
        
        return min($perPage, $maxPerPage);
    }
    
    /**
     * Generate dynamic per_page options based on total count
     */
    public static function getDynamicPerPageOptions($totalCount)
    {
        $baseOptions = [5, 10, 15, 20, 50, 100, 200, 500];
        
        // For very small datasets, show minimal but multiple options
        if ($totalCount <= 5) {
            return [5, 10]; // Show at least 2 options for small datasets
        }
        
        if ($totalCount <= 20) {
            $relevantOptions = array_filter($baseOptions, function($option) use ($totalCount) {
                return $option <= 20; // Always include up to 20 for small datasets
            });
            return array_values($relevantOptions);
        }
        
        // For datasets up to 500, use base options
        if ($totalCount <= 500) {
            return $baseOptions;
        }
        
        // For larger datasets, build dynamic options
        $dynamicOptions = $baseOptions;
        
        if ($totalCount > 500) $dynamicOptions[] = 1000;
        if ($totalCount > 1000) $dynamicOptions[] = 2000;
        if ($totalCount > 2000) $dynamicOptions[] = 5000;
        if ($totalCount > 5000) $dynamicOptions[] = 10000;
        
        // Add incremental options for very large datasets
        if ($totalCount > 10000) {
            $increment = 10000;
            $nextOption = 20000;
            
            while ($nextOption < $totalCount && $nextOption <= 100000) {
                $dynamicOptions[] = $nextOption;
                $nextOption += $increment;
                
                if ($nextOption > 50000) {
                    $increment = 25000;
                }
            }
        }
        
        // Only add "All" option for datasets between 100-10000 records
        if ($totalCount >= 100 && $totalCount <= 10000) {
            $dynamicOptions[] = $totalCount;
        }
        
        return array_values(array_unique($dynamicOptions));
    }
    
    /**
     * Get formatted label for per_page option
     */
    public static function getPerPageLabel($option, $totalCount)
    {
        // Only show "All" label if option equals total count and it's reasonable
        if ($option == $totalCount && $totalCount >= 100 && $totalCount <= 10000) {
            return "All ({$totalCount})";
        }
        
        return $option;
    }
}