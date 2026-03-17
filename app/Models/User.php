<?php
namespace App\Models;

use App\Core\Database;

/**
 * User Model Class
 * Handles user data operations
 * PSR-1 & PSR-4 Compliant
 */
class User
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find all users
     */
    public static function findAll(): array
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        $users = [];
        
        $query = "SELECT id, username, account_type, created_on, updated_on FROM users ORDER BY username";
        $result = $conn->query($query);
        
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
        }
        
        return $users;
    }

    /**
     * Find user by ID
     */
    public static function findById(int $id): ?array
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("SELECT id, username, account_type, created_on, created_by, updated_on, updated_by FROM users WHERE id = ? LIMIT 1");
        
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $user = ($result && $result->num_rows) ? $result->fetch_assoc() : null;
        $stmt->close();
        
        return $user;
    }

    /**
     * Find user by username
     */
    public static function findByUsername(string $username): ?array
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("SELECT id, username, password, account_type FROM users WHERE username = ? LIMIT 1");
        
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $user = ($result && $result->num_rows) ? $result->fetch_assoc() : null;
        $stmt->close();
        
        return $user;
    }

    /**
     * Check if username exists
     */
    public static function existsUsername(string $username, int $excludeId = null): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        if ($excludeId) {
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ? LIMIT 1");
            $stmt->bind_param('si', $username, $excludeId);
        } else {
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
            $stmt->bind_param('s', $username);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result && $result->num_rows > 0;
        $stmt->close();
        
        return $exists;
    }

    /**
     * Create new user
     */
    public static function create(string $username, string $passwordHash, string $accountType, string $createdOn, int $createdBy): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("INSERT INTO users (username, password, account_type, created_on, created_by) VALUES (?, ?, ?, ?, ?)");
        
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('ssssi', $username, $passwordHash, $accountType, $createdOn, $createdBy);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }

    /**
     * Update user
     */
    public static function update(int $id, string $username, string $accountType, string $updatedOn = null, int $updatedBy = null): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("UPDATE users SET username = ?, account_type = ?, updated_on = ?, updated_by = ? WHERE id = ?");
        
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('sssii', $username, $accountType, $updatedOn, $updatedBy, $id);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }

    /**
     * Update user password
     */
    public static function updatePassword(int $id, string $passwordHash): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('si', $passwordHash, $id);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }

    /**
     * Delete user
     */
    public static function delete(int $id): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('i', $id);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
}
?>
