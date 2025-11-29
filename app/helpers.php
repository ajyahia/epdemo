<?php

if (!function_exists('normalizeGender')) {
    /**
     * Normalize gender value to standard format.
     * 
     * Converts any variation of "انثي" (without hamza) to "أنثى" (with hamza).
     * Only accepts "ذكر" and "أنثى" as valid values.
     * 
     * @param string|null $value The gender value to normalize
     * @return string|null Normalized gender value or null if invalid
     */
    function normalizeGender(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        // Trim whitespace
        $value = trim($value);

        // If already correct, return as is
        if ($value === 'ذكر' || $value === 'أنثى') {
            return $value;
        }

        // Normalize variations of "انثي" (without hamza) to "أنثى" (with hamza)
        // Handle various Unicode representations: انثى, انثي, etc.
        if (in_array($value, ['انثى', 'انثي', 'انثى'], true)) {
            return 'أنثى';
        }

        // Try regex pattern matching for edge cases
        if (preg_match('/^انث[يى]$/u', $value)) {
            return 'أنثى';
        }

        // Return null for invalid values
        return null;
    }
}

