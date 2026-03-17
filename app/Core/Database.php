<?php
namespace App\Core;

/**
 * Database Class
 * Handles database connection using singleton pattern
 * PSR-1 & PSR-4 Compliant
 */
class Database
{
    private static ?self $instance = null;
    private \mysqli $connection;

    private function __construct()
    {
        $this->connect();
    }

    /**
     * Get singleton instance of Database
     */
    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Establish database connection
     */
    private function connect(): void
    {
        try {
            $this->connection = new \mysqli(
                DB_HOST,
                DB_USER,
                DB_PASS,
                DB_NAME
            );

            if ($this->connection->connect_error) {
                throw new \Exception("Connection failed: " . $this->connection->connect_error);
            }

            $this->connection->set_charset(DB_CHARSET);
            $this->connection->query("SET time_zone = '" . DB_TIMEZONE . "'");
        } catch (\Exception $e) {
            die("Database Connection Error: " . $e->getMessage());
        }
    }

    /**
     * Get mysqli connection object
     */
    public function getConnection(): \mysqli
    {
        return $this->connection;
    }

    /**
     * Close database connection
     */
    public function closeConnection(): void
    {
        if ($this->connection) {
            $this->connection->close();
        }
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
