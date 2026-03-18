<?php
/**
 * JobSearch Model
 * Handles job search API integration with JSearch (RapidAPI)
 */

class JobSearch {
    private $apiKey;
    private $apiHost;
    private $apiUrl;

    public function __construct() {
        $this->apiKey = JSEARCH_API_KEY;
        $this->apiHost = JSEARCH_API_HOST;
        $this->apiUrl = JSEARCH_API_URL;
    }

    /**
     * Check if API is configured
     * @return bool
     */
    public function isConfigured() {
        return !empty($this->apiKey);
    }

    /**
     * Search for jobs
     * @param string $query Job title, keywords, or company
     * @param string $location City, state, or country
     * @param int $page Page number (1-based)
     * @param int $numPages Number of pages to return
     * @param string $datePosted Filter by date (all, today, 3days, week, month)
     * @param string $remoteOnly Filter remote jobs only
     * @param string $employmentType Filter by type (FULLTIME, PARTTIME, CONTRACTOR, INTERN)
     * @return array
     */
    public function search($query, $location = '', $page = 1, $numPages = 1, $datePosted = 'all', $remoteOnly = false, $employmentType = '') {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'error' => 'Job Search API is not configured. Please add your API key in config.php',
                'data' => []
            ];
        }

        $params = [
            'query' => $query,
            'page' => $page,
            'num_pages' => $numPages
        ];

        if (!empty($location)) {
            $params['query'] .= ' in ' . $location;
        }

        if ($datePosted !== 'all') {
            $params['date_posted'] = $datePosted;
        }

        if ($remoteOnly) {
            $params['remote_jobs_only'] = 'true';
        }

        if (!empty($employmentType)) {
            $params['employment_types'] = $employmentType;
        }

        $url = $this->apiUrl . '/search?' . http_build_query($params);

        $response = $this->makeRequest($url);

        if ($response['success']) {
            return [
                'success' => true,
                'data' => $this->formatResults($response['data']),
                'total' => $response['data']['total'] ?? 0
            ];
        }

        return $response;
    }

    /**
     * Get job details by ID
     * @param string $jobId
     * @return array
     */
    public function getJobDetails($jobId) {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'error' => 'Job Search API is not configured.',
                'data' => null
            ];
        }

        $url = $this->apiUrl . '/job-details?' . http_build_query(['job_id' => $jobId]);

        $response = $this->makeRequest($url);

        if ($response['success'] && !empty($response['data']['data'])) {
            return [
                'success' => true,
                'data' => $this->formatJobDetails($response['data']['data'][0])
            ];
        }

        return $response;
    }

    /**
     * Make API request
     * @param string $url
     * @return array
     */
    private function makeRequest($url) {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => [
                'X-RapidAPI-Host: ' . $this->apiHost,
                'X-RapidAPI-Key: ' . $this->apiKey
            ],
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);

        curl_close($curl);

        if ($error) {
            return [
                'success' => false,
                'error' => 'Connection error: ' . $error,
                'data' => []
            ];
        }

        if ($httpCode !== 200) {
            $errorMessages = [
                401 => 'Invalid API key. Please check your RapidAPI key.',
                403 => 'API access forbidden. Please check your subscription.',
                429 => 'Rate limit exceeded. Please try again later.',
                500 => 'API server error. Please try again later.'
            ];

            return [
                'success' => false,
                'error' => $errorMessages[$httpCode] ?? 'API error (HTTP ' . $httpCode . ')',
                'data' => []
            ];
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'success' => false,
                'error' => 'Invalid API response',
                'data' => []
            ];
        }

        return [
            'success' => true,
            'data' => $data
        ];
    }

    /**
     * Format search results
     * @param array $data
     * @return array
     */
    private function formatResults($data) {
        $jobs = [];

        if (empty($data['data'])) {
            return $jobs;
        }

        foreach ($data['data'] as $job) {
            $jobs[] = $this->formatJobDetails($job);
        }

        return $jobs;
    }

    /**
     * Format single job details
     * @param array $job
     * @return array
     */
    private function formatJobDetails($job) {
        // Extract salary info
        $salary = '';
        if (!empty($job['job_min_salary']) || !empty($job['job_max_salary'])) {
            $min = $job['job_min_salary'] ?? '';
            $max = $job['job_max_salary'] ?? '';
            $period = $job['job_salary_period'] ?? 'YEAR';

            if ($min && $max) {
                $salary = '$' . number_format($min) . ' - $' . number_format($max);
            } elseif ($min) {
                $salary = 'From $' . number_format($min);
            } elseif ($max) {
                $salary = 'Up to $' . number_format($max);
            }

            if ($salary && $period) {
                $periodLabels = [
                    'YEAR' => '/year',
                    'MONTH' => '/month',
                    'WEEK' => '/week',
                    'HOUR' => '/hour'
                ];
                $salary .= $periodLabels[$period] ?? '';
            }
        }

        // Determine tags based on job attributes
        $tags = [];
        if (!empty($job['job_is_remote']) && $job['job_is_remote']) {
            $tags[] = 'remote';
        } else {
            $tags[] = 'onsite';
        }

        $employmentType = strtolower($job['job_employment_type'] ?? '');
        if (strpos($employmentType, 'full') !== false) {
            $tags[] = 'fulltime';
        } elseif (strpos($employmentType, 'part') !== false) {
            $tags[] = 'parttime';
        } elseif (strpos($employmentType, 'contract') !== false) {
            $tags[] = 'contract';
        } elseif (strpos($employmentType, 'intern') !== false) {
            $tags[] = 'internship';
        }

        return [
            'job_id' => $job['job_id'] ?? '',
            'company' => $job['employer_name'] ?? 'Unknown Company',
            'company_logo' => $job['employer_logo'] ?? '',
            'position' => $job['job_title'] ?? 'Unknown Position',
            'location' => $this->formatLocation($job),
            'salary' => $salary,
            'description' => $job['job_description'] ?? '',
            'description_short' => $this->truncateText($job['job_description'] ?? '', 200),
            'employment_type' => $job['job_employment_type'] ?? '',
            'is_remote' => !empty($job['job_is_remote']),
            'apply_url' => $job['job_apply_link'] ?? '',
            'job_url' => $job['job_google_link'] ?? $job['job_apply_link'] ?? '',
            'posted_date' => $job['job_posted_at_datetime_utc'] ?? '',
            'posted_ago' => $this->timeAgo($job['job_posted_at_datetime_utc'] ?? ''),
            'source' => $job['job_publisher'] ?? '',
            'tags' => implode(',', $tags),
            'highlights' => $job['job_highlights'] ?? [],
            'qualifications' => $job['job_highlights']['Qualifications'] ?? [],
            'responsibilities' => $job['job_highlights']['Responsibilities'] ?? [],
            'benefits' => $job['job_highlights']['Benefits'] ?? []
        ];
    }

    /**
     * Format location string
     * @param array $job
     * @return string
     */
    private function formatLocation($job) {
        $parts = [];

        if (!empty($job['job_city'])) {
            $parts[] = $job['job_city'];
        }

        if (!empty($job['job_state'])) {
            $parts[] = $job['job_state'];
        }

        if (!empty($job['job_country']) && $job['job_country'] !== 'US') {
            $parts[] = $job['job_country'];
        }

        if (empty($parts) && !empty($job['job_is_remote']) && $job['job_is_remote']) {
            return 'Remote';
        }

        return implode(', ', $parts) ?: 'Location not specified';
    }

    /**
     * Truncate text to specified length
     * @param string $text
     * @param int $length
     * @return string
     */
    private function truncateText($text, $length = 200) {
        $text = strip_tags($text);
        if (strlen($text) <= $length) {
            return $text;
        }
        return substr($text, 0, $length) . '...';
    }

    /**
     * Convert datetime to "time ago" format
     * @param string $datetime
     * @return string
     */
    private function timeAgo($datetime) {
        if (empty($datetime)) {
            return '';
        }

        try {
            $time = new DateTime($datetime);
            $now = new DateTime();
            $diff = $now->diff($time);

            if ($diff->y > 0) {
                return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
            }
            if ($diff->m > 0) {
                return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
            }
            if ($diff->d > 0) {
                return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
            }
            if ($diff->h > 0) {
                return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
            }
            if ($diff->i > 0) {
                return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
            }

            return 'Just now';
        } catch (Exception $e) {
            return '';
        }
    }
}
