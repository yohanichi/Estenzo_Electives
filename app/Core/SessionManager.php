<?php
namespace App\Core;

/**
 * SessionManager Class
 * Handles session initialization and management
 * PSR-1 & PSR-4 Compliant
 */
class SessionManager
{
    private static ?self $instance = null;
    private bool $sessionStarted = false;

    private function __construct()
    {
        $this->start();
    }

    /**
     * Get singleton instance of SessionManager
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Start session if not already started
     */
    private function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_start();
            $this->sessionStarted = true;
        }
    }

    /**
     * Set session variable
     */
    public function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Get session variable
     */
    public function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Check if session variable exists
     */
    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    /**
     * Remove session variable
     */
    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Clear all session variables
     */
    public function clear(): void
    {
        $_SESSION = [];
    }

    /**
     * Destroy session
     */
    public function destroy(): void
    {
        if ($this->sessionStarted) {
            $this->clear();
            
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params["path"],
                    $params["domain"],
                    $params["secure"],
                    $params["httponly"]
                );
            }
            
            session_destroy();
            $this->sessionStarted = false;
        }
    }

    /**
     * Regenerate session ID for security
     */
    public function regenerate(): void
    {
        session_regenerate_id(true);
    }

    /**
     * Get all session data
     */
    public function all(): array
    {
        return $_SESSION;
    }

    /**
     * Prevent cloning
     */
    private function __clone()
    {
    }

    /**
     * Prevent unserialization
     */
    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize singleton");
    }
}
?>
