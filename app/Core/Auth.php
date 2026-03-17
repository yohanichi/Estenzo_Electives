<?php
namespace App\Core;

use App\Models\User;

/**
 * Auth Class
 * Handles authentication, login, logout, and access control
 * PSR-1 & PSR-4 Compliant
 */
class Auth
{
    private SessionManager $session;
    private Database $db;

    public function __construct()
    {
        $this->session = SessionManager::getInstance();
        $this->db = Database::getInstance();
    }

    /**
     * Login user with username and password
     */
    public function login(string $username, string $password): bool
    {
        if (empty($username) || empty($password)) {
            return false;
        }

        $conn = $this->db->getConnection();
        $stmt = $conn->prepare("SELECT id, username, password, account_type FROM users WHERE username = ? LIMIT 1");
        
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $this->session->regenerate();
                $this->session->set('user_id', $user['id']);
                $this->session->set('username', $user['username']);
                $this->session->set('account_type', $user['account_type']);
                return true;
            }
        }

        $stmt->close();
        return false;
    }

    /**
     * Logout current user
     */
    public function logout(): void
    {
        $this->session->destroy();
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn(): bool
    {
        return $this->session->has('user_id');
    }

    /**
     * Get current logged-in user ID
     */
    public function getUserId(): ?int
    {
        return $this->session->get('user_id');
    }

    /**
     * Get current logged-in username
     */
    public function getUsername(): ?string
    {
        return $this->session->get('username');
    }

    /**
     * Get current user's account type/role
     */
    public function getAccountType(): ?string
    {
        return $this->session->get('account_type');
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->getAccountType() === ROLE_ADMIN;
    }

    /**
     * Check if user is admin or admin-staff
     */
    public function isAdminOrStaff(): bool
    {
        $role = $this->getAccountType();
        return $role === ROLE_ADMIN || $role === ROLE_ADMIN_STAFF;
    }

    /**
     * Check if user has one of the specified roles
     */
    public function hasRole(array $roles): bool
    {
        $userRole = $this->getAccountType();
        return in_array($userRole, $roles, true);
    }

    /**
     * Get full user data from database
     */
    public function getCurrentUser(): ?array
    {
        if (!$this->isLoggedIn()) {
            return null;
        }

        $userId = $this->getUserId();
        return User::findById($userId);
    }

    /**
     * Require user to be logged in
     */
    public function requireLogin(): void
    {
        if (!$this->isLoggedIn()) {
            $redirect = basename($_SERVER['PHP_SELF']);
            header("Location: ../public/login.php?redirect=" . urlencode($redirect));
            exit;
        }
    }

    /**
     * Require user to be admin
     */
    public function requireAdmin(): void
    {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            $_SESSION['flash'] = 'Access denied';
            header('Location: ../public/home.php');
            exit;
        }
    }

    /**
     * Require user to be admin or admin-staff
     */
    public function requireAdminOrStaff(): void
    {
        $this->requireLogin();
        if (!$this->isAdminOrStaff()) {
            $_SESSION['flash'] = 'Access denied';
            header('Location: ../public/home.php');
            exit;
        }
    }

    /**
     * Require user to have one of the specified roles
     */
    public function requireRoles(array $roles): void
    {
        $this->requireLogin();
        if (!$this->hasRole($roles)) {
            $_SESSION['flash'] = 'Access denied';
            header('Location: ../public/home.php');
            exit;
        }
    }
}
?>
