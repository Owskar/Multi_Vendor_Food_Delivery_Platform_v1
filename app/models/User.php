<?php
namespace App\Models;

include_once __DIR__ . '/../config/config.php';

class User {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Check if email already exists
    public function emailExists(string $email): bool {
        $stmt = $this->conn->prepare("SELECT user_id FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    // Count all users
    public function countUsers(): int {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM users");
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }

    // Add user (wrapper for register)
    public function addUser(string $name, string $email, string $password, string $phone = '', string $role = 'restaurant_owner'): array {
         if ($this->emailExists($email)) {
            return ['success' => false, 'message' => 'Email already registered!'];
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $this->conn->prepare("INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $passwordHash, $phone, $role);

        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Registration successful!'];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => "Registration failed: $error"];
        }
    }

    // Register a new user
    public function register(string $name, string $email, string $password, string $phone = '', string $role = 'customer'): array {
        if ($this->emailExists($email)) {
            return ['success' => false, 'message' => 'Email already registered!'];
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $this->conn->prepare("INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $passwordHash, $phone, $role);

        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Registration successful!'];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => "Registration failed: $error"];
        }
    }
    // Update user datils
 public function getUserById($user_id)
{
    $stmt = $this->conn->prepare("SELECT user_id, name, email, phone,role  FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

public function updateUser($user_id, $name, $email,$phone, $role)
{
    $stmt = $this->conn->prepare("UPDATE users SET name = ?, email = ?, phone=? ,role = ? WHERE user_id = ?");
    $stmt->bind_param("ssssi", $name, $email, $phone,$role, $user_id);
    return $stmt->execute();
}
   //Delete User 
   public function deleteUser($user_id)
{
    $stmt = $this->conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    return $stmt->execute();
}

    // Login user
    public function login(string $email, string $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($result && password_verify($password, $result['password'])) {
            return $result;
        }
        return false;
    }

    // Get all users (optionally active only)
    public function getAllUsers(): array {
        $result = $this->conn->query("SELECT user_id, name FROM users");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Get all users (full info)
    public function getAll(): array {
        $result = $this->conn->query("SELECT * FROM users");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}
?>
