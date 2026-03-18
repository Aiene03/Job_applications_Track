<?php
/**
 * Application Controller
 * Handles job application CRUD operations
 */

class ApplicationController extends Controller {
    private $applicationModel;

    public function __construct() {
        $this->requireAuth();
        $this->applicationModel = new JobApplication();
    }

    /**
     * List all applications
     */
    public function index() {
        $userId = $this->getCurrentUserId();

        // Get filter parameters
        $search = $this->get('search', '');
        $status = $this->get('status', 'all');
        $sort = $this->get('sort', 'date');

        // Get applications
        $applications = $this->applicationModel->search($userId, $search, $status, $sort);

        // Get statistics
        $stats = $this->applicationModel->getStats($userId);

        $this->render('applications/index', [
            'title' => 'Applications - ' . APP_NAME,
            'user' => $this->getCurrentUser(),
            'applications' => $applications,
            'stats' => $stats,
            'search' => $search,
            'statusFilter' => $status,
            'sortBy' => $sort,
            'flash' => $this->getFlash(),
            'csrf_token' => $this->generateCsrf()
        ]);
    }

    /**
     * Show create form
     */
    public function create() {
        // Get stored form data if validation failed
        $formData = $_SESSION['form_data'] ?? null;
        unset($_SESSION['form_data']);

        $this->render('applications/form', [
            'title' => 'Add Application - ' . APP_NAME,
            'user' => $this->getCurrentUser(),
            'application' => $formData,
            'isEdit' => false,
            'flash' => $this->getFlash(),
            'csrf_token' => $this->generateCsrf()
        ]);
    }

    /**
     * Store new application
     */
    public function store() {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid request. Please try again.');
            $this->redirect('/applications/create');
        }

        $userId = $this->getCurrentUserId();

        // Get tags as array from checkboxes
        $tags = isset($_POST['tags']) ? implode(',', $_POST['tags']) : '';

        $data = [
            'company' => $this->post('company'),
            'position' => $this->post('position'),
            'status' => $this->post('status', 'Applied'),
            'applied_date' => $this->post('applied_date', date('Y-m-d')),
            'interview_date' => $this->post('interview_date'),
            'interview_time' => $this->post('interview_time'),
            'salary' => $this->post('salary'),
            'location' => $this->post('location'),
            'tags' => $tags,
            'notes' => $this->post('notes'),
            'contact_email' => $this->post('contact_email'),
            'job_url' => $this->post('job_url')
        ];

        // Collect validation errors
        $errors = [];

        // Validate required fields
        if (empty(trim($data['company']))) {
            $errors[] = 'Company name is required.';
        } elseif (strlen($data['company']) < 2) {
            $errors[] = 'Company name must be at least 2 characters.';
        } elseif (strlen($data['company']) > 255) {
            $errors[] = 'Company name must be less than 255 characters.';
        }

        if (empty(trim($data['position']))) {
            $errors[] = 'Position/Job title is required.';
        } elseif (strlen($data['position']) < 2) {
            $errors[] = 'Position must be at least 2 characters.';
        } elseif (strlen($data['position']) > 255) {
            $errors[] = 'Position must be less than 255 characters.';
        }

        // Validate applied date
        if (empty($data['applied_date'])) {
            $errors[] = 'Applied date is required.';
        } elseif (!$this->isValidDate($data['applied_date'])) {
            $errors[] = 'Please enter a valid applied date.';
        }

        // Validate interview date if provided
        if (!empty($data['interview_date']) && !$this->isValidDate($data['interview_date'])) {
            $errors[] = 'Please enter a valid interview date.';
        }

        // Validate email if provided
        if (!empty($data['contact_email']) && !filter_var($data['contact_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid contact email address.';
        }

        // Validate URL if provided
        if (!empty($data['job_url']) && !filter_var($data['job_url'], FILTER_VALIDATE_URL)) {
            $errors[] = 'Please enter a valid job posting URL (must start with http:// or https://).';
        }

        // Validate salary format (optional, just length check)
        if (!empty($data['salary']) && strlen($data['salary']) > 100) {
            $errors[] = 'Salary range must be less than 100 characters.';
        }

        // Validate location (optional, just length check)
        if (!empty($data['location']) && strlen($data['location']) > 255) {
            $errors[] = 'Location must be less than 255 characters.';
        }

        // If there are validation errors, redirect back with errors
        if (!empty($errors)) {
            $_SESSION['form_data'] = $data; // Store form data to repopulate
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('/applications/create');
        }

        // Create application
        $applicationId = $this->applicationModel->createApplication($userId, $data);

        if ($applicationId) {
            unset($_SESSION['form_data']); // Clear stored form data
            $this->setFlash('success', 'Application added successfully!');
            $this->redirect('/dashboard');
        } else {
            $_SESSION['form_data'] = $data;
            $this->setFlash('error', 'Failed to add application. Please try again.');
            $this->redirect('/applications/create');
        }
    }

    /**
     * Validate date format
     * @param string $date
     * @return bool
     */
    private function isValidDate($date) {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    /**
     * Show edit form
     */
    public function edit($id) {
        $userId = $this->getCurrentUserId();
        $application = $this->applicationModel->getByIdAndUser($id, $userId);

        if (!$application) {
            $this->setFlash('error', 'Application not found.');
            $this->redirect('/applications');
        }

        $this->render('applications/form', [
            'title' => 'Edit Application - ' . APP_NAME,
            'user' => $this->getCurrentUser(),
            'application' => $application,
            'isEdit' => true,
            'flash' => $this->getFlash(),
            'csrf_token' => $this->generateCsrf()
        ]);
    }

    /**
     * Update application
     */
    public function update($id) {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->setFlash('error', 'Invalid request. Please try again.');
            $this->redirect('/applications/edit/' . $id);
        }

        $userId = $this->getCurrentUserId();

        // Get tags as array from checkboxes
        $tags = isset($_POST['tags']) ? implode(',', $_POST['tags']) : '';

        $data = [
            'company' => $this->post('company'),
            'position' => $this->post('position'),
            'status' => $this->post('status'),
            'applied_date' => $this->post('applied_date'),
            'interview_date' => $this->post('interview_date'),
            'interview_time' => $this->post('interview_time'),
            'salary' => $this->post('salary'),
            'location' => $this->post('location'),
            'tags' => $tags,
            'notes' => $this->post('notes'),
            'contact_email' => $this->post('contact_email'),
            'job_url' => $this->post('job_url')
        ];

        // Collect validation errors
        $errors = [];

        // Validate required fields
        if (empty(trim($data['company']))) {
            $errors[] = 'Company name is required.';
        } elseif (strlen($data['company']) < 2) {
            $errors[] = 'Company name must be at least 2 characters.';
        } elseif (strlen($data['company']) > 255) {
            $errors[] = 'Company name must be less than 255 characters.';
        }

        if (empty(trim($data['position']))) {
            $errors[] = 'Position/Job title is required.';
        } elseif (strlen($data['position']) < 2) {
            $errors[] = 'Position must be at least 2 characters.';
        } elseif (strlen($data['position']) > 255) {
            $errors[] = 'Position must be less than 255 characters.';
        }

        // Validate applied date
        if (empty($data['applied_date'])) {
            $errors[] = 'Applied date is required.';
        } elseif (!$this->isValidDate($data['applied_date'])) {
            $errors[] = 'Please enter a valid applied date.';
        }

        // Validate interview date if provided
        if (!empty($data['interview_date']) && !$this->isValidDate($data['interview_date'])) {
            $errors[] = 'Please enter a valid interview date.';
        }

        // Validate email if provided
        if (!empty($data['contact_email']) && !filter_var($data['contact_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid contact email address.';
        }

        // Validate URL if provided
        if (!empty($data['job_url']) && !filter_var($data['job_url'], FILTER_VALIDATE_URL)) {
            $errors[] = 'Please enter a valid job posting URL (must start with http:// or https://).';
        }

        // Validate salary format (optional, just length check)
        if (!empty($data['salary']) && strlen($data['salary']) > 100) {
            $errors[] = 'Salary range must be less than 100 characters.';
        }

        // Validate location (optional, just length check)
        if (!empty($data['location']) && strlen($data['location']) > 255) {
            $errors[] = 'Location must be less than 255 characters.';
        }

        // If there are validation errors, redirect back with errors
        if (!empty($errors)) {
            $this->setFlash('error', implode('<br>', $errors));
            $this->redirect('/applications/edit/' . $id);
        }

        // Update application
        if ($this->applicationModel->updateApplication($id, $userId, $data)) {
            $this->setFlash('success', 'Application updated successfully!');
            $this->redirect('/applications');
        } else {
            $this->setFlash('error', 'Failed to update application. Please try again.');
            $this->redirect('/applications/edit/' . $id);
        }
    }

    /**
     * Delete application
     */
    public function delete($id) {
        // Validate CSRF
        if (!$this->validateCsrf()) {
            $this->json(['success' => false, 'message' => 'Invalid request.'], 403);
        }

        $userId = $this->getCurrentUserId();

        if ($this->applicationModel->deleteApplication($id, $userId)) {
            // Check if AJAX request
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                $this->json(['success' => true, 'message' => 'Application deleted successfully!']);
            }
            $this->setFlash('success', 'Application deleted successfully!');
        } else {
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                $this->json(['success' => false, 'message' => 'Failed to delete application.'], 400);
            }
            $this->setFlash('error', 'Failed to delete application.');
        }

        $this->redirect('/applications');
    }

    /**
     * Update application status via AJAX
     */
    public function updateStatus($id) {
        // Validate CSRF
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            $this->json(['success' => false, 'message' => 'Invalid request.'], 403);
        }

        $userId = $this->getCurrentUserId();

        // Get JSON input
        $input = json_decode(file_get_contents('php://input'), true);
        $status = $input['status'] ?? '';

        if (!in_array($status, JobApplication::VALID_STATUSES)) {
            $this->json(['success' => false, 'message' => 'Invalid status.'], 400);
        }

        if ($this->applicationModel->updateApplication($id, $userId, ['status' => $status])) {
            $this->json(['success' => true, 'message' => 'Status updated successfully!']);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to update status.'], 400);
        }
    }
}
