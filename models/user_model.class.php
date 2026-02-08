<?php
/**
 * UserModel
 * Handles user authentication against the `users` table.
 */
class UserModel
{
    /** @var mysqli */
    private $db;

    public function __construct()
    {
        $this->db = Database::getDatabase();
    }

    /**
     * Authenticate a user by username/password.
     *
     * NOTE: In your current SQL dump, `users.password` stores plain text.
     * If you later switch to hashes, replace the equality check with password_verify().
     *
     * @return array|null Returns user row (without password) on success, or null on failure.
     */
    public function authenticate(string $username, string $password): ?array
    {
        $username = trim($username);
        $password = (string)$password;

        if ($username === "" || $password === "") {
            return null;
        }

        $sql = "SELECT user_id, username, password, role, email
                FROM users
                WHERE username = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            // Fail closed: do not authenticate
            return null;
        }

        $stmt->bind_param("s", $username);

        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }

        $result = $stmt->get_result();
        $user   = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        if (!$user) return null;

        // Plain-text password comparison (matches current DB dump)
        if (!hash_equals((string)$user['password'], $password)) return null;

        // Never return password to caller
        unset($user['password']);
        return $user;
    }

    public function getUserById(int $id): ?array
    {
        $sql = "SELECT user_id, username, role, email FROM users WHERE user_id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        if (!$stmt) return null;
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) { $stmt->close(); return null; }
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $row ?: null;
    }
}
