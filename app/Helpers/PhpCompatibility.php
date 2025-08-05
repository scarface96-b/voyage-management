<?php

namespace App\Helpers;

/**
 * PHP Compatibility Helper
 * Provides cross-version compatibility for PHP 7.4 to PHP 8.3+
 */
class PhpCompatibility
{
    /**
     * Get current PHP version
     */
    public static function getPhpVersion(): string
    {
        return PHP_VERSION;
    }
    
    /**
     * Check if PHP 8.0 or higher
     */
    public static function isPhp8Plus(): bool
    {
        return version_compare(PHP_VERSION, '8.0.0', '>=');
    }
    
    /**
     * Check if PHP 7.4 or higher
     */
    public static function isPhp74Plus(): bool
    {
        return version_compare(PHP_VERSION, '7.4.0', '>=');
    }
    
    /**
     * Check if PHP 8.1 or higher
     */
    public static function isPhp81Plus(): bool
    {
        return version_compare(PHP_VERSION, '8.1.0', '>=');
    }
    
    /**
     * Check if PHP 8.2 or higher
     */
    public static function isPhp82Plus(): bool
    {
        return version_compare(PHP_VERSION, '8.2.0', '>=');
    }
    
    /**
     * Check if union types are supported
     */
    public static function supportsUnionTypes(): bool
    {
        return self::isPhp8Plus();
    }
    
    /**
     * Check if match expressions are supported
     */
    public static function supportsMatchExpression(): bool
    {
        return self::isPhp8Plus();
    }
    
    /**
     * Check if named arguments are supported
     */
    public static function supportsNamedArguments(): bool
    {
        return self::isPhp8Plus();
    }
    
    /**
     * Check if readonly properties are supported
     */
    public static function supportsReadonlyProperties(): bool
    {
        return self::isPhp81Plus();
    }
    
    /**
     * Check if enums are supported
     */
    public static function supportsEnums(): bool
    {
        return self::isPhp81Plus();
    }
    
    /**
     * Safe match expression replacement for older PHP versions
     */
    public static function safeMatch($value, array $cases, $default = null)
    {
        if (self::supportsMatchExpression()) {
            // For PHP 8.0+, we can't use actual match here due to syntax parsing
            // So we'll use a switch-based implementation
        }
        
        // Fallback for all PHP versions
        foreach ($cases as $case => $result) {
            if ($value === $case) {
                return $result;
            }
        }
        
        return $default;
    }
    
    /**
     * Safe null coalescing assignment for older PHP versions
     */
    public static function safeNullCoalescingAssign(&$variable, $value)
    {
        if ($variable === null) {
            $variable = $value;
        }
        return $variable;
    }
    
    /**
     * Get Laravel version compatibility info
     */
    public static function getLaravelCompatibility(): array
    {
        $phpVersion = self::getPhpVersion();
        
        return [
            'php_version' => $phpVersion,
            'laravel_11_compatible' => version_compare($phpVersion, '8.2.0', '>='),
            'laravel_10_compatible' => version_compare($phpVersion, '8.1.0', '>='),
            'laravel_9_compatible' => version_compare($phpVersion, '8.0.0', '>='),
            'recommended_laravel' => self::getRecommendedLaravelVersion(),
        ];
    }
    
    /**
     * Get recommended Laravel version for current PHP
     */
    public static function getRecommendedLaravelVersion(): string
    {
        if (self::isPhp82Plus()) {
            return '11.x';
        } elseif (self::isPhp81Plus()) {
            return '10.x';
        } elseif (self::isPhp8Plus()) {
            return '9.x';
        } else {
            return '8.x (Legacy)';
        }
    }
    
    /**
     * Get system information for debugging
     */
    public static function getSystemInfo(): array
    {
        return [
            'php_version' => PHP_VERSION,
            'php_major' => PHP_MAJOR_VERSION,
            'php_minor' => PHP_MINOR_VERSION,
            'php_release' => PHP_RELEASE_VERSION,
            'os' => PHP_OS,
            'sapi' => PHP_SAPI,
            'extensions' => get_loaded_extensions(),
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
        ];
    }
}
