<?php
namespace App\Helpers;

/**
 * Validator Class
 * Input validation helper methods
 * PSR-1 & PSR-4 Compliant
 */
class Validator
{
    /**
     * Validate required field is not empty
     */
    public static function required(string $value): bool
    {
        return !empty(trim($value));
    }

    /**
     * Validate minimum length
     */
    public static function minLength(string $value, int $length): bool
    {
        return strlen(trim($value)) >= $length;
    }

    /**
     * Validate maximum length
     */
    public static function maxLength(string $value, int $length): bool
    {
        return strlen(trim($value)) <= $length;
    }

    /**
     * Validate string length range
     */
    public static function lengthRange(string $value, int $min, int $max): bool
    {
        $len = strlen(trim($value));
        return $len >= $min && $len <= $max;
    }

    /**
     * Validate email format
     */
    public static function email(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate numeric value
     */
    public static function numeric(string $value): bool
    {
        return is_numeric($value);
    }

    /**
     * Validate integer value
     */
    public static function integer(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_INT) !== false;
    }

    /**
     * Validate positive integer
     */
    public static function positiveInteger(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) !== false;
    }

    /**
     * Validate URL format
     */
    public static function url(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Validate username format (alphanumeric and underscore)
     */
    public static function username(string $value): bool
    {
        return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $value) === 1;
    }

    /**
     * Validate password strength
     */
    public static function passwordStrength(string $password): bool
    {
        // At least 6 characters
        if (strlen($password) < 6) {
            return false;
        }
        return true;
    }

    /**
     * Validate matches two values
     */
    public static function matches(string $value1, string $value2): bool
    {
        return $value1 === $value2;
    }

    /**
     * Sanitize string input
     */
    public static function sanitizeString(string $value): string
    {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitize multiple inputs at once
     */
    public static function sanitizeArray(array $data): array
    {
        $sanitized = [];
        foreach ($data as $key => $value) {
            $sanitized[$key] = is_string($value) ? self::sanitizeString($value) : $value;
        }
        return $sanitized;
    }

    /**
     * Hash password
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_ALGO, PASSWORD_OPTIONS);
    }

    /**
     * Verify password
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
}
?>
