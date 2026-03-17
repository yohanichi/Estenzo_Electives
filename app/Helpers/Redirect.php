<?php
namespace App\Helpers;

use App\Core\SessionManager;

/**
 * Redirect Class
 * Handles redirects and flash messages
 * PSR-1 & PSR-4 Compliant
 */
class Redirect
{
    /**
     * Redirect to URL
     */
    public static function to(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Redirect with flash message
     */
    public static function withMessage(string $url, string $message): void
    {
        $session = SessionManager::getInstance();
        $session->set('flash', $message);
        self::to($url);
    }

    /**
     * Redirect with error message
     */
    public static function withError(string $url, string $error): void
    {
        $session = SessionManager::getInstance();
        $session->set('error', $error);
        self::to($url);
    }

    /**
     * Redirect with success message
     */
    public static function withSuccess(string $url, string $message): void
    {
        $session = SessionManager::getInstance();
        $session->set('success', $message);
        self::to($url);
    }

    /**
     * Get flash message
     */
    public static function getFlashMessage(): ?string
    {
        $session = SessionManager::getInstance();
        $message = $session->get('flash');
        if ($message !== null) {
            $session->remove('flash');
        }
        return $message;
    }

    /**
     * Get error message
     */
    public static function getErrorMessage(): ?string
    {
        $session = SessionManager::getInstance();
        $message = $session->get('error');
        if ($message !== null) {
            $session->remove('error');
        }
        return $message;
    }

    /**
     * Get success message
     */
    public static function getSuccessMessage(): ?string
    {
        $session = SessionManager::getInstance();
        $message = $session->get('success');
        if ($message !== null) {
            $session->remove('success');
        }
        return $message;
    }

    /**
     * Check if error message exists
     */
    public static function hasError(): bool
    {
        $session = SessionManager::getInstance();
        return $session->has('error');
    }

    /**
     * Check if success message exists
     */
    public static function hasSuccess(): bool
    {
        $session = SessionManager::getInstance();
        return $session->has('success');
    }

    /**
     * Check if flash message exists
     */
    public static function hasFlash(): bool
    {
        $session = SessionManager::getInstance();
        return $session->has('flash');
    }
}
?>
