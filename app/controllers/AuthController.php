<?php
/**
 * Auth Controller
 * Handles user authentication (login, register, logout)
 */

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Show login form
     */
    public function login() {
        // Redirect if already logged in
        if ($this->isAuthenticated()) {
            $this->redirect('/dashboard');
        }

        $this->render('auth/login', [
            'title' => 'Sign In - ' . APP_NAME,
            'csrf_token' => $this->generateCsrf(),
            'flash' => $this->getFlash()
        ], 'auth');
    }

    /**
     * Process login form
     */
    public function doLogin() {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid request. Please try again.');
            $this->redirect('/auth/login');
        }

        $email = $this->post('email');
        $password = $_POST['password'] ?? ''; // Don't sanitize password

        // Validate inputs
        if (empty($email) || empty($password)) {
            $this->setFlash('error', 'Please enter both email and password.');
            $this->redirect('/auth/login');
        }

        // Authenticate user
        $user = $this->userModel->authenticate($email, $password);

        if ($user) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $user;

            $this->setFlash('success', 'Welcome back, ' . htmlspecialchars($user['name']) . '!');
            $this->redirect('/dashboard');
        } else {
            $this->setFlash('error', 'Invalid email or password.');
            $this->redirect('/auth/login');
        }
    }

    /**
     * Show registration form
     */
    public function register() {
        // Redirect if already logged in
        if ($this->isAuthenticated()) {
            $this->redirect('/dashboard');
        }

        $this->render('auth/register', [
            'title' => 'Create Account - ' . APP_NAME,
            'csrf_token' => $this->generateCsrf(),
            'flash' => $this->getFlash()
        ], 'auth');
    }

    /**
     * Process registration form
     */
    public function doRegister() {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid request. Please try again.');
            $this->redirect('/auth/register');
        }

        $name = $this->post('name');
        $email = $this->post('email');
        $password = $_POST['password'] ?? ''; // Don't sanitize password
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validate inputs
        $errors = [];

        if (empty($name)) {
            $errors[] = 'Name is required.';
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters.';
        }

        if (!preg_match('/[a-zA-Z]/', $password)) {
            $errors[] = 'Password must contain at least one letter.';
        }

        if (!preg_match('/\d/', $password)) {
            $errors[] = 'Password must contain at least one number.';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match.';
        }

        // Check if email exists
        if ($this->userModel->findByEmail($email)) {
            $errors[] = 'An account with this email already exists.';
        }

        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('/auth/register');
        }

        // Create user
        $userId = $this->userModel->register($name, $email, $password);

        if ($userId) {
            // Get user data
            $user = $this->userModel->findById($userId);
            unset($user['password']);

            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $user;

            $this->setFlash('success', 'Account created successfully! Welcome to ' . APP_NAME . '.');
            $this->redirect('/dashboard');
        } else {
            $this->setFlash('error', 'Registration failed. Please try again.');
            $this->redirect('/auth/register');
        }
    }

    /**
     * Logout user
     */
    public function logout() {
        // Destroy session
        session_unset();
        session_destroy();

        // Start new session for flash message
        session_start();
        $this->setFlash('success', 'You have been logged out successfully.');
        $this->redirect('/auth/login');
    }
}
