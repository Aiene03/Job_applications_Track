<?php
/**
 * Dashboard Controller
 * Handles the main dashboard view
 */

class DashboardController extends Controller {
    private $applicationModel;

    public function __construct() {
        $this->requireAuth();
        $this->applicationModel = new JobApplication();
    }

    /**
     * Show dashboard
     */
    public function index() {
        $userId = $this->getCurrentUserId();

        // Get statistics
        $stats = $this->applicationModel->getStats($userId);

        // Get recent applications
        $recentApplications = $this->applicationModel->getRecent($userId, 5);

        // Get all applications for the Applications tab
        $allApplications = $this->applicationModel->getByUserId($userId);

        $this->render('dashboard/index', [
            'title' => 'Dashboard - ' . APP_NAME,
            'user' => $this->getCurrentUser(),
            'stats' => $stats,
            'recentApplications' => $recentApplications,
            'allApplications' => $allApplications,
            'flash' => $this->getFlash(),
            'csrf_token' => $this->generateCsrf()
        ]);
    }
}
