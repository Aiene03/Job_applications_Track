<?php include VIEWS_PATH . 'partials/header.php'; ?>

<?php include VIEWS_PATH . 'partials/flash.php'; ?>

<!-- Page Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold">Find Jobs</h2>
        <p class="text-muted">Search millions of jobs from LinkedIn, Indeed, Glassdoor & more</p>
    </div>
    <a href="<?= APP_URL ?>/public/dashboard" class="btn btn-outline">
        Back to Dashboard
    </a>
</div>

<?php if (!$isConfigured): ?>
    <!-- API Key Setup Instructions -->
    <div class="card mb-6">
        <div class="card-content p-6">
            <div class="flex items-start gap-4">
                <div class="stat-icon" style="background-color: var(--stat-orange-bg); color: var(--stat-orange-text);">
                    <svg class="icon-lg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                        <line x1="12" y1="9" x2="12" y2="13"/>
                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold mb-2">API Key Required</h3>
                    <p class="text-muted mb-4">To search for jobs, you need to set up a free API key from RapidAPI.</p>

                    <h4 class="font-medium mb-2">Setup Instructions:</h4>
                    <ol class="text-sm text-muted space-y-2 mb-4">
                        <li>1. Go to <a href="https://rapidapi.com/letscrape-6bRBa3QguO5/api/jsearch" target="_blank" class="text-primary hover:underline">RapidAPI JSearch</a></li>
                        <li>2. Sign up for a free account (no credit card required)</li>
                        <li>3. Subscribe to the free plan (500 requests/month)</li>
                        <li>4. Copy your API key from the "X-RapidAPI-Key" field</li>
                        <li>5. Open <code class="bg-muted px-2 py-1 rounded text-xs">config/config.php</code></li>
                        <li>6. Paste your key in the <code class="bg-muted px-2 py-1 rounded text-xs">JSEARCH_API_KEY</code> line</li>
                        <li>7. Refresh this page</li>
                    </ol>

                    <a href="https://rapidapi.com/letscrape-6bRBa3QguO5/api/jsearch" target="_blank" class="btn btn-primary">
                        Get Free API Key
                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                            <polyline points="15 3 21 3 21 9"/>
                            <line x1="10" y1="14" x2="21" y2="3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>

    <!-- Search Form -->
    <div class="card mb-6">
        <div class="card-content p-6">
            <form action="<?= APP_URL ?>/public/jobs/search" method="GET" class="job-search-form">
                <div class="search-form-grid">
                    <!-- Job Title / Keywords -->
                    <div class="form-group mb-0">
                        <label for="q" class="form-label">Job Title or Keywords</label>
                        <div class="input-with-icon">
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"/>
                                <path d="m21 21-4.3-4.3"/>
                            </svg>
                            <input
                                type="text"
                                id="q"
                                name="q"
                                class="form-input"
                                placeholder="e.g. Software Engineer, Data Analyst"
                                value="<?= htmlspecialchars($searchQuery) ?>"
                                required
                            >
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="form-group mb-0">
                        <label for="location" class="form-label">Location</label>
                        <div class="input-with-icon">
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <input
                                type="text"
                                id="location"
                                name="location"
                                class="form-input"
                                placeholder="e.g. New York, Remote, USA"
                                value="<?= htmlspecialchars($searchLocation) ?>"
                            >
                        </div>
                    </div>

                    <!-- Search Button -->
                    <div class="form-group mb-0 search-btn-wrapper">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-full">
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"/>
                                <path d="m21 21-4.3-4.3"/>
                            </svg>
                            Search Jobs
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div class="flex flex-wrap gap-4 mt-4 pt-4 border-t">
                    <!-- Date Posted -->
                    <div class="flex items-center gap-2">
                        <label for="date_posted" class="text-sm text-muted">Posted:</label>
                        <select name="date_posted" id="date_posted" class="form-select" style="width: auto; min-width: 120px;">
                            <option value="all" <?= ($filters['datePosted'] ?? '') === 'all' ? 'selected' : '' ?>>Any time</option>
                            <option value="today" <?= ($filters['datePosted'] ?? '') === 'today' ? 'selected' : '' ?>>Today</option>
                            <option value="3days" <?= ($filters['datePosted'] ?? '') === '3days' ? 'selected' : '' ?>>Last 3 days</option>
                            <option value="week" <?= ($filters['datePosted'] ?? '') === 'week' ? 'selected' : '' ?>>This week</option>
                            <option value="month" <?= ($filters['datePosted'] ?? '') === 'month' ? 'selected' : '' ?>>This month</option>
                        </select>
                    </div>

                    <!-- Employment Type -->
                    <div class="flex items-center gap-2">
                        <label for="employment_type" class="text-sm text-muted">Type:</label>
                        <select name="employment_type" id="employment_type" class="form-select" style="width: auto; min-width: 120px;">
                            <option value="" <?= empty($filters['employmentType']) ? 'selected' : '' ?>>All types</option>
                            <option value="FULLTIME" <?= ($filters['employmentType'] ?? '') === 'FULLTIME' ? 'selected' : '' ?>>Full-time</option>
                            <option value="PARTTIME" <?= ($filters['employmentType'] ?? '') === 'PARTTIME' ? 'selected' : '' ?>>Part-time</option>
                            <option value="CONTRACTOR" <?= ($filters['employmentType'] ?? '') === 'CONTRACTOR' ? 'selected' : '' ?>>Contract</option>
                            <option value="INTERN" <?= ($filters['employmentType'] ?? '') === 'INTERN' ? 'selected' : '' ?>>Internship</option>
                        </select>
                    </div>

                    <!-- Remote Only -->
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="checkbox"
                            name="remote_only"
                            value="1"
                            class="form-checkbox"
                            <?= !empty($filters['remoteOnly']) ? 'checked' : '' ?>
                        >
                        <span class="text-sm">Remote only</span>
                    </label>
                </div>
            </form>
        </div>
    </div>

    <?php if (isset($error) && $error): ?>
        <div class="alert alert-error mb-6">
            <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="15" x2="9" y1="9" y2="15"/>
                <line x1="9" x2="15" y1="9" y2="15"/>
            </svg>
            <div><?= htmlspecialchars($error) ?></div>
        </div>
    <?php endif; ?>

    <!-- Search Results -->
    <?php if (!empty($searchQuery)): ?>
        <div class="mb-4">
            <p class="text-muted">
                <?php if (!empty($jobs)): ?>
                    Found <?= count($jobs) ?> jobs for "<?= htmlspecialchars($searchQuery) ?>"
                    <?= !empty($searchLocation) ? ' in ' . htmlspecialchars($searchLocation) : '' ?>
                <?php else: ?>
                    No jobs found for "<?= htmlspecialchars($searchQuery) ?>"
                    <?= !empty($searchLocation) ? ' in ' . htmlspecialchars($searchLocation) : '' ?>
                <?php endif; ?>
            </p>
        </div>
    <?php endif; ?>

    <?php if (!empty($jobs)): ?>
        <div class="job-results space-y-4">
            <?php foreach ($jobs as $job): ?>
                <div class="card job-card" data-job='<?= htmlspecialchars(json_encode($job), ENT_QUOTES) ?>'>
                    <div class="card-content p-6">
                        <div class="flex gap-4">
                            <!-- Company Logo -->
                            <div class="job-logo">
                                <?php if (!empty($job['company_logo'])): ?>
                                    <img src="<?= htmlspecialchars($job['company_logo']) ?>" alt="<?= htmlspecialchars($job['company']) ?>" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="job-logo-placeholder" style="display: none;">
                                        <?= strtoupper(substr($job['company'], 0, 1)) ?>
                                    </div>
                                <?php else: ?>
                                    <div class="job-logo-placeholder">
                                        <?= strtoupper(substr($job['company'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Job Details -->
                            <div class="flex-1">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h3 class="job-title"><?= htmlspecialchars($job['position']) ?></h3>
                                        <p class="job-company"><?= htmlspecialchars($job['company']) ?></p>
                                    </div>

                                    <!-- Import Button -->
                                    <button
                                        class="btn btn-primary btn-sm import-job-btn"
                                        onclick="importJob(this)"
                                    >
                                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="12" y1="5" x2="12" y2="19"/>
                                            <line x1="5" y1="12" x2="19" y2="12"/>
                                        </svg>
                                        Add to Tracker
                                    </button>
                                </div>

                                <!-- Job Meta -->
                                <div class="job-meta mt-2">
                                    <span>
                                        <svg class="icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                            <circle cx="12" cy="10" r="3"/>
                                        </svg>
                                        <?= htmlspecialchars($job['location']) ?>
                                    </span>

                                    <?php if (!empty($job['salary'])): ?>
                                        <span>
                                            <svg class="icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="12" y1="1" x2="12" y2="23"/>
                                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                            </svg>
                                            <?= htmlspecialchars($job['salary']) ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if (!empty($job['posted_ago'])): ?>
                                        <span>
                                            <svg class="icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10"/>
                                                <polyline points="12 6 12 12 16 14"/>
                                            </svg>
                                            <?= htmlspecialchars($job['posted_ago']) ?>
                                        </span>
                                    <?php endif; ?>

                                    <?php if (!empty($job['source'])): ?>
                                        <span class="text-muted">via <?= htmlspecialchars($job['source']) ?></span>
                                    <?php endif; ?>
                                </div>

                                <!-- Tags -->
                                <?php if (!empty($job['tags'])): ?>
                                    <div class="tags-container mt-2">
                                        <?php foreach (explode(',', $job['tags']) as $tag): ?>
                                            <span class="tag tag-<?= htmlspecialchars(trim($tag)) ?>">
                                                <?= htmlspecialchars(ucfirst(trim($tag))) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Description -->
                                <?php if (!empty($job['description_short'])): ?>
                                    <p class="job-description mt-3">
                                        <?= htmlspecialchars($job['description_short']) ?>
                                    </p>
                                <?php endif; ?>

                                <!-- Apply Link -->
                                <?php if (!empty($job['apply_url'])): ?>
                                    <div class="mt-3">
                                        <a href="<?= htmlspecialchars($job['apply_url']) ?>" target="_blank" rel="noopener noreferrer" class="text-primary text-sm hover:underline inline-flex items-center gap-1">
                                            View original posting
                                            <svg class="icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                                <polyline points="15 3 21 3 21 9"/>
                                                <line x1="10" y1="14" x2="21" y2="3"/>
                                            </svg>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php elseif (!empty($searchQuery)): ?>
        <!-- No Results -->
        <div class="card">
            <div class="card-content p-8 text-center">
                <svg class="icon-xl mx-auto mb-4 text-muted opacity-50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <h3 class="font-semibold mb-2">No jobs found</h3>
                <p class="text-muted mb-4">Try adjusting your search terms or filters</p>
                <ul class="text-sm text-muted text-left max-w-md mx-auto">
                    <li>- Use broader keywords (e.g., "developer" instead of "React developer")</li>
                    <li>- Remove location filter to see more results</li>
                    <li>- Try different job titles or synonyms</li>
                    <li>- Check for typos in your search</li>
                </ul>
            </div>
        </div>
    <?php else: ?>
        <!-- Initial State -->
        <div class="card">
            <div class="card-content p-8 text-center">
                <svg class="icon-xl mx-auto mb-4 text-primary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="14" x="2" y="7" rx="2" ry="2"/>
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                </svg>
                <h3 class="font-semibold mb-2">Search for your next opportunity</h3>
                <p class="text-muted">Enter a job title and location to find matching positions from top job boards</p>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Toast Container -->
<div class="toast-container">
    <div id="importToast" class="toast toast-success" style="display: none;">
        <svg class="icon toast-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
        <div class="toast-content">
            <div class="toast-title">Success!</div>
            <div class="toast-message">Job added to your tracker</div>
        </div>
        <a href="<?= APP_URL ?>/public/applications" class="btn btn-sm btn-outline">View</a>
    </div>
    <div id="errorToast" class="toast toast-error" style="display: none;">
        <svg class="icon toast-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <line x1="15" x2="9" y1="9" y2="15"/>
            <line x1="9" x2="15" y1="9" y2="15"/>
        </svg>
        <div class="toast-content">
            <div class="toast-title">Error</div>
            <div class="toast-message" id="errorMessage">Failed to import job</div>
        </div>
    </div>
</div>

<script>
window.csrfToken = '<?= $csrf_token ?>';
window.importUrl = '<?= APP_URL ?>/public/jobs/import';

function importJob(button) {
    const card = button.closest('.job-card');
    let jobData;

    try {
        jobData = JSON.parse(card.dataset.job);
    } catch (e) {
        console.error('Failed to parse job data:', e);
        showErrorToast('Invalid job data');
        return;
    }

    // Disable button and show loading
    button.disabled = true;
    button.innerHTML = '<span class="spinner"></span> Adding...';

    console.log('Importing to:', window.importUrl);
    console.log('Job data:', jobData);

    fetch(window.importUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.csrfToken
        },
        body: JSON.stringify(jobData)
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(data => {
                throw new Error(data.message || 'Server error');
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Show success state
            button.innerHTML = '<svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg> Added!';
            button.classList.remove('btn-primary');
            button.classList.add('btn-secondary');

            // Show toast
            showToast('importToast');
        } else {
            // Show error
            resetButton(button);
            showErrorToast(data.message || 'Failed to import job');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        resetButton(button);
        showErrorToast(error.message || 'An error occurred. Please try again.');
    });
}

function resetButton(button) {
    button.disabled = false;
    button.innerHTML = '<svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Add to Tracker';
}

function showToast(toastId) {
    const toast = document.getElementById(toastId);
    toast.style.display = 'flex';

    setTimeout(() => {
        toast.style.display = 'none';
    }, 5000);
}

function showErrorToast(message) {
    const errorMessage = document.getElementById('errorMessage');
    if (errorMessage) {
        errorMessage.textContent = message;
    }
    showToast('errorToast');
}
</script>
