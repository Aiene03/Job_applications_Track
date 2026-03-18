<?php
/**
 * User Model
 * Handles user data operations
 */

class User extends Model {
    protected $table = 'users';

    /**
     * Find user by email
     * @param string $email
     * @return array|false
     */
    public function findByEmail($email) {
        return $this->findOne(['email' => strtolower(trim($email))]);
    }

    /**
     * Create a new user
     * @param string $name
     * @param string $email
     * @param string $password
     * @return int|false User ID or false on failure
     */
    public function register($name, $email, $password) {
        // Validate inputs
        if (empty($name) || empty($email) || empty($password)) {
            return false;
        }

        // Check if email already exists
        if ($this->findByEmail($email)) {
            return false;
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => HASH_COST]);

        // Create user
        return $this->create([
            'name' => trim($name),
            'email' => strtolower(trim($email)),
            'password' => $hashedPassword
        ]);
    }

    /**
     * Verify user credentials
     * @param string $email
     * @param string $password
     * @return array|false User data or false on failure
     */
    public function authenticate($email, $password) {
        $user = $this->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            // Remove password from returned data
            unset($user['password']);
            return $user;
        }

        return false;
    }

    /**
     * Update user password
     * @param int $userId
     * @param string $newPassword
     * @return bool
     */
    public function updatePassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => HASH_COST]);
        return $this->update($userId, ['password' => $hashedPassword]);
    }

    /**
     * Update user profile
     * @param int $userId
     * @param array $data
     * @return bool
     */
    public function updateProfile($userId, $data) {
        $allowedFields = ['name', 'email'];
        $updateData = [];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $field === 'email'
                    ? strtolower(trim($data[$field]))
                    : trim($data[$field]);
            }
        }

        if (empty($updateData)) {
            return false;
        }

        return $this->update($userId, $updateData);
    }
}
