<?php
/**
 * Base Controller Class
 * All controllers extend this class
 */

abstract class Controller {
    protected $data = [];

    /**
     * Render a view
     * @param string $view View file path (relative to views directory)
     * @param array $data Data to pass to the view
     * @param string $layout Layout to use (default: 'main')
     */
    protected function render($view, $data = [], $layout = 'main') {
        // Merge controller data with passed data
        $this->data = array_merge($this->data, $data);

        // Extract data for use in views
        extract($this->data);

        // Start output buffering
        ob_start();

        // Include the view file
        $viewFile = VIEWS_PATH . $view . '.php';
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            throw new Exception("View file not found: {$viewFile}");
        }

        // Get the view content
        $content = ob_get_clean();

        // Include the layout
        $layoutFile = VIEWS_PATH . 'layouts/' . $layout . '.php';
        if (file_exists($layoutFile)) {
            include $layoutFile;
        } else {
            // No layout, just output the content
            echo $content;
        }
    }

    /**
     * Render a view without layout
     * @param string $view View file path
     * @param array $data Data to pass to the view
     */
    protected function renderPartial($view, $data = []) {
        extract(array_merge($this->data, $data));
        include VIEWS_PATH . $view . '.php';
    }

    /**
     * Redirect to another URL
     * @param string $url URL to redirect to
     */
    protected function redirect($url) {
        header("Location: " . APP_URL . $url);
        exit;
    }

    /**
     * Return JSON response
     * @param mixed $data Data to encode
     * @param int $statusCode HTTP status code
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Check if user is authenticated
     * @return bool
     */
    protected function isAuthenticated() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Require authentication - redirect to login if not authenticated
     */
    protected function requireAuth() {
        if (!$this->isAuthenticated()) {
            $this->redirect('/auth/login');
        }
    }

    /**
     * Get current user ID
     * @return int|null
     */
    protected function getCurrentUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Get current user data
     * @return array|null
     */
    protected function getCurrentUser() {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Set flash message
     * @param string $type Message type (success, error, warning, info)
     * @param string $message Message content
     */
    protected function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    /**
     * Get and clear flash message
     * @return array|null
     */
    protected function getFlash() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    /**
     * Validate CSRF token
     * @return bool
     */
    protected function validateCsrf() {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Generate CSRF token
     * @return string
     */
    protected function generateCsrf() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Sanitize input
     * @param string $input
     * @return string
     */
    protected function sanitize($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Get POST data
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    protected function post($key, $default = null) {
        return isset($_POST[$key]) ? $this->sanitize($_POST[$key]) : $default;
    }

    /**
     * Get GET data
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    protected function get($key, $default = null) {
        return isset($_GET[$key]) ? $this->sanitize($_GET[$key]) : $default;
    }
}
