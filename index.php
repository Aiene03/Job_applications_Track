<?php
/**
 * Job Application Tracker - Main Entry Point
 * Redirects to public/index.php
 */

// Get the request URI
$requestUri = $_SERVER['REQUEST_URI'];

// Remove the base path
$basePath = '/job_Application';
$path = str_replace($basePath, '', $requestUri);
$path = ltrim($path, '/');

// If accessing root, redirect to public
if (empty($path) || $path === 'index.php') {
    header('Location: ' . $basePath . '/public/index.php');
    exit;
}

// For other paths, include the public index with the URL parameter
$_GET['url'] = $path;
require_once __DIR__ . '/public/index.php';
