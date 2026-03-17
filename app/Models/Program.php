<?php
namespace App\Models;

use App\Core\Database;

/**
 * Program Model Class
 * Handles program data operations
 * PSR-1 & PSR-4 Compliant
 */
class Program
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find all programs
     */
    public static function findAll(): array
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        $programs = [];
        
        $query = "SELECT program_id, code, title, years FROM program ORDER BY code";
        $result = $conn->query($query);
        
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $programs[] = $row;
            }
        }
        
        return $programs;
    }

    /**
     * Find program by ID
     */
    public static function findById(int $id): ?array
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("SELECT program_id, code, title, years FROM program WHERE program_id = ? LIMIT 1");
        
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $program = ($result && $result->num_rows) ? $result->fetch_assoc() : null;
        $stmt->close();
        
        return $program;
    }

    /**
     * Check if program code exists
     */
    public static function existsCode(string $code, int $excludeId = null): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        if ($excludeId) {
            $stmt = $conn->prepare("SELECT program_id FROM program WHERE code = ? AND program_id != ? LIMIT 1");
            $stmt->bind_param('si', $code, $excludeId);
        } else {
            $stmt = $conn->prepare("SELECT program_id FROM program WHERE code = ? LIMIT 1");
            $stmt->bind_param('s', $code);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result && $result->num_rows > 0;
        $stmt->close();
        
        return $exists;
    }

    /**
     * Check if program title exists
     */
    public static function existsTitle(string $title, int $excludeId = null): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        if ($excludeId) {
            $stmt = $conn->prepare("SELECT program_id FROM program WHERE title = ? AND program_id != ? LIMIT 1");
            $stmt->bind_param('si', $title, $excludeId);
        } else {
            $stmt = $conn->prepare("SELECT program_id FROM program WHERE title = ? LIMIT 1");
            $stmt->bind_param('s', $title);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result && $result->num_rows > 0;
        $stmt->close();
        
        return $exists;
    }

    /**
     * Create new program
     */
    public static function create(string $code, string $title, int $years): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("INSERT INTO program (code, title, years) VALUES (?, ?, ?)");
        
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('ssi', $code, $title, $years);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }

    /**
     * Update program
     */
    public static function update(int $id, string $code, string $title, int $years): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("UPDATE program SET code = ?, title = ?, years = ? WHERE program_id = ?");
        
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('ssii', $code, $title, $years, $id);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }

    /**
     * Delete program
     */
    public static function delete(int $id): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("DELETE FROM program WHERE program_id = ?");
        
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
