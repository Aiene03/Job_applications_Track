<?php
/**
 * JobApplication Model
 * Handles job application data operations
 */

class JobApplication extends Model {
    protected $table = 'applications';

    // Valid status values
    const STATUS_APPLIED = 'Applied';
    const STATUS_INTERVIEW = 'Interview';
    const STATUS_OFFER = 'Offer';
    const STATUS_REJECTED = 'Rejected';

    const VALID_STATUSES = [
        self::STATUS_APPLIED,
        self::STATUS_INTERVIEW,
        self::STATUS_OFFER,
        self::STATUS_REJECTED
    ];

    /**
     * Get all applications for a user
     * @param int $userId
     * @param string $orderBy
     * @return array
     */
    public function getByUserId($userId, $orderBy = 'applied_date DESC') {
        return $this->findAll(['user_id' => $userId], $orderBy);
    }

    /**
     * Get a single application by ID and user ID
     * @param int $id
     * @param int $userId
     * @return array|false
     */
    public function getByIdAndUser($id, $userId) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id AND user_id = :user_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        return $stmt->fetch();
    }

    // Available tags
    const AVAILABLE_TAGS = [
        'remote' => 'Remote',
        'onsite' => 'Onsite',
        'hybrid' => 'Hybrid',
        'fulltime' => 'Full-time',
        'parttime' => 'Part-time',
        'contract' => 'Contract',
        'internship' => 'Internship',
        'urgent' => 'Urgent'
    ];

    /**
     * Create a new job application
     * @param int $userId
     * @param array $data
     * @return int|false Application ID or false on failure
     */
    public function createApplication($userId, $data) {
        // Validate required fields
        if (empty($data['company']) || empty($data['position'])) {
            return false;
        }

        // Validate status
        $status = $data['status'] ?? self::STATUS_APPLIED;
        if (!in_array($status, self::VALID_STATUSES)) {
            $status = self::STATUS_APPLIED;
        }

        // Process tags
        $tags = $this->processTags($data['tags'] ?? '');

        // Process interview date
        $interviewDate = null;
        if (!empty($data['interview_date'])) {
            $interviewDate = $data['interview_date'];
            if (!empty($data['interview_time'])) {
                $interviewDate .= ' ' . $data['interview_time'] . ':00';
            } else {
                $interviewDate .= ' 00:00:00';
            }
        }

        return $this->create([
            'user_id' => $userId,
            'company' => trim($data['company']),
            'position' => trim($data['position']),
            'status' => $status,
            'applied_date' => $data['applied_date'] ?? date('Y-m-d'),
            'interview_date' => $interviewDate,
            'salary' => trim($data['salary'] ?? ''),
            'location' => trim($data['location'] ?? ''),
            'tags' => $tags,
            'notes' => trim($data['notes'] ?? ''),
            'contact_email' => trim($data['contact_email'] ?? ''),
            'job_url' => trim($data['job_url'] ?? '')
        ]);
    }

    /**
     * Process tags string - validate and clean
     * @param string|array $tags
     * @return string
     */
    private function processTags($tags) {
        if (is_array($tags)) {
            $tags = implode(',', $tags);
        }

        $tags = trim($tags);
        if (empty($tags)) {
            return '';
        }

        // Split, clean, and validate tags
        $tagArray = array_map('trim', explode(',', strtolower($tags)));
        $validTags = array_filter($tagArray, function($tag) {
            return array_key_exists($tag, self::AVAILABLE_TAGS);
        });

        return implode(',', array_unique($validTags));
    }

    /**
     * Get tags as array
     * @param string $tags
     * @return array
     */
    public static function getTagsArray($tags) {
        if (empty($tags)) {
            return [];
        }
        return array_filter(array_map('trim', explode(',', $tags)));
    }

    /**
     * Update a job application
     * @param int $id
     * @param int $userId
     * @param array $data
     * @return bool
     */
    public function updateApplication($id, $userId, $data) {
        // Verify ownership
        $application = $this->getByIdAndUser($id, $userId);
        if (!$application) {
            return false;
        }

        // Validate status if provided
        if (isset($data['status']) && !in_array($data['status'], self::VALID_STATUSES)) {
            unset($data['status']);
        }

        // Process tags if provided
        if (isset($data['tags'])) {
            $data['tags'] = $this->processTags($data['tags']);
        }

        // Process interview date if provided
        if (isset($data['interview_date'])) {
            if (!empty($data['interview_date'])) {
                $interviewDate = $data['interview_date'];
                if (!empty($data['interview_time'])) {
                    $interviewDate .= ' ' . $data['interview_time'] . ':00';
                } else {
                    $interviewDate .= ' 00:00:00';
                }
                $data['interview_date'] = $interviewDate;
            } else {
                $data['interview_date'] = null;
            }
        }
        unset($data['interview_time']); // Remove time field as it's merged

        // Filter and clean data
        $allowedFields = ['company', 'position', 'status', 'applied_date', 'interview_date', 'salary', 'location', 'tags', 'notes', 'contact_email', 'job_url'];
        $updateData = [];

        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                $updateData[$field] = is_string($data[$field]) ? trim($data[$field]) : $data[$field];
            }
        }

        if (empty($updateData)) {
            return false;
        }

        return $this->update($id, $updateData);
    }

    /**
     * Delete a job application
     * @param int $id
     * @param int $userId
     * @return bool
     */
    public function deleteApplication($id, $userId) {
        // Verify ownership
        $application = $this->getByIdAndUser($id, $userId);
        if (!$application) {
            return false;
        }

        return $this->delete($id);
    }

    /**
     * Get statistics for a user
     * @param int $userId
     * @return array
     */
    public function getStats($userId) {
        $applications = $this->getByUserId($userId);

        $stats = [
            'total' => count($applications),
            'applied' => 0,
            'interview' => 0,
            'offer' => 0,
            'rejected' => 0,
            'this_week' => 0
        ];

        $oneWeekAgo = date('Y-m-d', strtotime('-7 days'));

        foreach ($applications as $app) {
            // Count by status
            switch ($app['status']) {
                case self::STATUS_APPLIED:
                    $stats['applied']++;
                    break;
                case self::STATUS_INTERVIEW:
                    $stats['interview']++;
                    break;
                case self::STATUS_OFFER:
                    $stats['offer']++;
                    break;
                case self::STATUS_REJECTED:
                    $stats['rejected']++;
                    break;
            }

            // Count recent applications
            if ($app['applied_date'] >= $oneWeekAgo) {
                $stats['this_week']++;
            }
        }

        // Calculate rates
        $totalResponses = $stats['interview'] + $stats['offer'] + $stats['rejected'];
        $stats['response_rate'] = $stats['total'] > 0
            ? round(($totalResponses / $stats['total']) * 100)
            : 0;
        $stats['success_rate'] = $totalResponses > 0
            ? round((($stats['interview'] + $stats['offer']) / $totalResponses) * 100)
            : 0;

        return $stats;
    }

    /**
     * Search applications
     * @param int $userId
     * @param string $search
     * @param string $statusFilter
     * @param string $sortBy
     * @return array
     */
    public function search($userId, $search = '', $statusFilter = 'all', $sortBy = 'date') {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id";
        $params = [':user_id' => $userId];

        // Add search condition
        if (!empty($search)) {
            $sql .= " AND (company LIKE :search OR position LIKE :search)";
            $params[':search'] = '%' . $search . '%';
        }

        // Add status filter
        if ($statusFilter !== 'all' && in_array($statusFilter, self::VALID_STATUSES)) {
            $sql .= " AND status = :status";
            $params[':status'] = $statusFilter;
        }

        // Add sorting
        switch ($sortBy) {
            case 'company':
                $sql .= " ORDER BY company ASC";
                break;
            case 'position':
                $sql .= " ORDER BY position ASC";
                break;
            case 'date':
            default:
                $sql .= " ORDER BY applied_date DESC";
                break;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Get recent applications
     * @param int $userId
     * @param int $limit
     * @return array
     */
    public function getRecent($userId, $limit = 5) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY applied_date DESC, id DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
