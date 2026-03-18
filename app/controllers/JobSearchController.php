<?php
/**
 * JobSearch Controller
 * Handles job search and import functionality
 */

class JobSearchController extends Controller {
    private $jobSearchModel;
    private $applicationModel;

    public function __construct() {
        $this->requireAuth();
        $this->jobSearchModel = new JobSearch();
        $this->applicationModel = new JobApplication();
    }

    /**
     * Show job search page
     */
    public function index() {
        $this->render('jobs/search', [
            'title' => 'Find Jobs - ' . APP_NAME,
            'user' => $this->getCurrentUser(),
            'isConfigured' => $this->jobSearchModel->isConfigured(),
            'jobs' => [],
            'searchQuery' => '',
            'searchLocation' => '',
            'filters' => [
                'datePosted' => 'all',
                'remoteOnly' => false,
                'employmentType' => ''
            ],
            'flash' => $this->getFlash(),
            'csrf_token' => $this->generateCsrf()
        ]);
    }

    /**
     * Search for jobs
     */
    public function search() {
        $query = $this->get('q', '');
        $location = $this->get('location', '');
        $page = (int) $this->get('page', 1);
        $datePosted = $this->get('date_posted', 'all');
        $remoteOnly = $this->get('remote_only', '') === '1';
        $employmentType = $this->get('employment_type', '');

        if (empty(trim($query))) {
            $this->render('jobs/search', [
                'title' => 'Find Jobs - ' . APP_NAME,
                'user' => $this->getCurrentUser(),
                'isConfigured' => $this->jobSearchModel->isConfigured(),
                'jobs' => [],
                'searchQuery' => $query,
                'searchLocation' => $location,
                'filters' => [
                    'datePosted' => $datePosted,
                    'remoteOnly' => $remoteOnly,
                    'employmentType' => $employmentType
                ],
                'error' => 'Please enter a job title or keywords to search.',
                'flash' => $this->getFlash(),
                'csrf_token' => $this->generateCsrf()
            ]);
            return;
        }

        $results = $this->jobSearchModel->search(
            $query,
            $location,
            $page,
            1,
            $datePosted,
            $remoteOnly,
            $employmentType
        );

        $this->render('jobs/search', [
            'title' => 'Find Jobs - ' . APP_NAME,
            'user' => $this->getCurrentUser(),
            'isConfigured' => $this->jobSearchModel->isConfigured(),
            'jobs' => $results['success'] ? $results['data'] : [],
            'totalJobs' => $results['total'] ?? 0,
            'searchQuery' => $query,
            'searchLocation' => $location,
            'currentPage' => $page,
            'filters' => [
                'datePosted' => $datePosted,
                'remoteOnly' => $remoteOnly,
                'employmentType' => $employmentType
            ],
            'error' => $results['success'] ? null : $results['error'],
            'flash' => $this->getFlash(),
            'csrf_token' => $this->generateCsrf()
        ]);
    }

    /**
     * Import job to applications
     */
    public function import() {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            return $this->json(['success' => false, 'message' => 'Invalid request.'], 403);
        }

        // Get JSON input
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input) {
            return $this->json(['success' => false, 'message' => 'Invalid request data.'], 400);
        }

        $userId = $this->getCurrentUserId();

        // Prepare application data
        $data = [
            'company' => $input['company'] ?? '',
            'position' => $input['position'] ?? '',
            'status' => 'Applied',
            'applied_date' => date('Y-m-d'),
            'salary' => $input['salary'] ?? '',
            'location' => $input['location'] ?? '',
            'tags' => $input['tags'] ?? '',
            'notes' => $this->buildImportNotes($input),
            'contact_email' => '',
            'job_url' => $input['job_url'] ?? $input['apply_url'] ?? ''
        ];

        // Validate required fields
        if (empty($data['company']) || empty($data['position'])) {
            return $this->json(['success' => false, 'message' => 'Company and position are required.'], 400);
        }

        // Create application
        $applicationId = $this->applicationModel->createApplication($userId, $data);

        if ($applicationId) {
            return $this->json([
                'success' => true,
                'message' => 'Job imported successfully!',
                'applicationId' => $applicationId
            ]);
        } else {
            return $this->json(['success' => false, 'message' => 'Failed to import job.'], 500);
        }
    }

    /**
     * Build notes from imported job data
     * @param array $input
     * @return string
     */
    private function buildImportNotes($input) {
        $notes = [];

        $notes[] = "Imported from job search on " . date('M j, Y');

        if (!empty($input['source'])) {
            $notes[] = "Source: " . $input['source'];
        }

        if (!empty($input['posted_ago'])) {
            $notes[] = "Posted: " . $input['posted_ago'];
        }

        if (!empty($input['employment_type'])) {
            $notes[] = "Type: " . $input['employment_type'];
        }

        if (!empty($input['description_short'])) {
            $notes[] = "";
            $notes[] = "Description: " . $input['description_short'];
        }

        return implode("\n", $notes);
    }

    /**
     * Get job details (AJAX)
     */
    public function details() {
        $jobId = $this->get('job_id', '');

        if (empty($jobId)) {
            $this->json(['success' => false, 'message' => 'Job ID is required.'], 400);
        }

        $result = $this->jobSearchModel->getJobDetails($jobId);

        if ($result['success']) {
            $this->json([
                'success' => true,
                'data' => $result['data']
            ]);
        } else {
            $this->json([
                'success' => false,
                'message' => $result['error'] ?? 'Failed to get job details.'
            ], 500);
        }
    }
}
