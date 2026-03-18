<?php
/**
 * Application Configuration
 * Job Application Tracker - MVC Framework
 */

// Prevent direct access
if (!defined('BASE_PATH')) {
    exit('No direct script access allowed');
}

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'job_tracker');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_NAME', 'Job Application Tracker');
define('APP_URL', 'http://localhost/job_Application');
define('APP_VERSION', '1.0.0');

// Path Configuration
define('VIEWS_PATH', BASE_PATH . '/app/views/');
define('MODELS_PATH', BASE_PATH . '/app/models/');
define('CONTROLLERS_PATH', BASE_PATH . '/app/controllers/');

// Session Configuration
define('SESSION_NAME', 'job_tracker_session');
define('SESSION_LIFETIME', 3600 * 24); // 24 hours

// Security Configuration
define('HASH_COST', 12); // bcrypt cost factor

// Default Controller and Action
define('DEFAULT_CONTROLLER', 'Dashboard');
define('DEFAULT_ACTION', 'index');

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');

// Job Search API Configuration (JSearch via RapidAPI)
// Get your free API key at: https://rapidapi.com/letscrape-6bRBa3QguO5/api/jsearch
define('JSEARCH_API_KEY', '4f094edfa4msh5707929af3502e8p13ed40jsnb4627bcba70d');
define('JSEARCH_API_HOST', 'jsearch.p.rapidapi.com');
define('JSEARCH_API_URL', 'https://jsearch.p.rapidapi.com');
