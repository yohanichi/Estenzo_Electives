<?php
namespace App\Models;

use App\Core\Database;

/**
 * Subject Model Class
 * Handles subject data operations
 * PSR-1 & PSR-4 Compliant
 */
class Subject
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find all subjects
     */
    public static function findAll(): array
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        $subjects = [];
        
        $query = "SELECT subject_id, code, title, unit FROM subject ORDER BY code";
        $result = $conn->query($query);
        
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $subjects[] = $row;
            }
        }
        
        return $subjects;
    }

    /**
     * Find subject by ID
     */
    public static function findById(int $id): ?array
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("SELECT subject_id, code, title, unit FROM subject WHERE subject_id = ? LIMIT 1");
        
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $subject = ($result && $result->num_rows) ? $result->fetch_assoc() : null;
        $stmt->close();
        
        return $subject;
    }

    /**
     * Check if subject code exists
     */
    public static function existsCode(string $code, int $excludeId = null): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        if ($excludeId) {
            $stmt = $conn->prepare("SELECT subject_id FROM subject WHERE code = ? AND subject_id != ? LIMIT 1");
            $stmt->bind_param('si', $code, $excludeId);
        } else {
            $stmt = $conn->prepare("SELECT subject_id FROM subject WHERE code = ? LIMIT 1");
            $stmt->bind_param('s', $code);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result && $result->num_rows > 0;
        $stmt->close();
        
        return $exists;
    }

    /**
     * Check if subject title exists
     */
    public static function existsTitle(string $title, int $excludeId = null): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        if ($excludeId) {
            $stmt = $conn->prepare("SELECT subject_id FROM subject WHERE title = ? AND subject_id != ? LIMIT 1");
            $stmt->bind_param('si', $title, $excludeId);
        } else {
            $stmt = $conn->prepare("SELECT subject_id FROM subject WHERE title = ? LIMIT 1");
            $stmt->bind_param('s', $title);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result && $result->num_rows > 0;
        $stmt->close();
        
        return $exists;
    }

    /**
     * Create new subject
     */
    public static function create(string $code, string $title, int $unit): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("INSERT INTO subject (code, title, unit) VALUES (?, ?, ?)");
        
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('ssi', $code, $title, $unit);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }

    /**
     * Update subject
     */
    public static function update(int $id, string $code, string $title, int $unit): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("UPDATE subject SET code = ?, title = ?, unit = ? WHERE subject_id = ?");
        
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('ssii', $code, $title, $unit, $id);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }

    /**
     * Delete subject
     */
    public static function delete(int $id): bool
    {
        $db = Database::getInstance();
        $conn = $db->getConnection();
        
        $stmt = $conn->prepare("DELETE FROM subject WHERE subject_id = ?");
        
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
