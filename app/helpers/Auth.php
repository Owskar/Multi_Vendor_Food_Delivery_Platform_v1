<?php 
namespace App\Helpers;


class Auth {

    private $conn;

    public function __construct($db_conn) {
        $this->conn = $db_conn;
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Login function
     * Supports old plain-text passwords and new hashed passwords
     * Returns user array on success, false on failure
     */
    public function login($email, $password) {
        // Fetch user by email
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user) {
            $db_password = $user['password'];

            // 1️⃣ Password is hashed
            if (password_verify($password, $db_password)) {
                $this->setSession($user);
                return $user;
            } 
            // 2️⃣ Password is plain text (old user)
            elseif ($password === $db_password) {
                // Re-hash the password and update DB
                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                $update = $this->conn->prepare("UPDATE users SET password=? WHERE user_id=?");
                $update->bind_param("si", $new_hash, $user['user_id']);
                $update->execute();
                $update->close();

                $this->setSession($user);
                return $user;
            }
        }

        // Login failed
        return false;
    }

    /**
     * Set session variables after successful login
     */
    private function setSession($user) {
        $_SESSION['user_id']   = $user['user_id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        // If restaurant owner, get restaurant_id
        if ($user['role'] === 'restaurant_owner') {
            $stmt2 = $this->conn->prepare("SELECT restaurant_id FROM restaurants WHERE user_id = ?");
            $stmt2->bind_param("i", $user['user_id']);
            $stmt2->execute();
            $result2 = $stmt2->get_result();
            $restaurant = $result2->fetch_assoc();
            $stmt2->close();

            if ($restaurant) {
                $_SESSION['restaurant_id'] = $restaurant['restaurant_id'];
            }
        }
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Logout user
     */
    public function logout() {
        session_unset();
        session_destroy();
        header("Location: ../../public/login.php");
        exit();
    }

    /**
     * Require specific role
     */
    public function requireRole($role) {
        if (!$this->isLoggedIn() || $_SESSION['user_role'] !== $role) {
            header("Location: ../../public/login.php");
            exit();
        }
    }

    /**
     * Get current logged-in user info
     */
    public function user() {
        if ($this->isLoggedIn()) {
            $userData = [
                'id'   => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
                'role' => $_SESSION['user_role']
            ];

            if (isset($_SESSION['restaurant_id'])) {
                $userData['restaurant_id'] = $_SESSION['restaurant_id'];
            }

            return $userData;
        }
        return null;
    }
}
?>
