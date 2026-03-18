<?php include VIEWS_PATH . 'partials/header.php'; ?>

<?php include VIEWS_PATH . 'partials/flash.php'; ?>

<!-- New Application Button -->
<div class="flex justify-end mb-8">
    <a href="<?= APP_URL ?>/public/applications/create" class="btn btn-primary gap-2">
        <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" x2="12" y1="5" y2="19"/>
            <line x1="5" x2="19" y1="12" y2="12"/>
        </svg>
        New Application
    </a>
</div>

<!-- Applications List Card -->
<div class="card">
    <div class="card-header">
        <div class="flex items-center justify-between mb-4">
            <h3 class="card-title">All Applications (<?= count($applications) ?>)</h3>
            <a href="<?= APP_URL ?>/public/dashboard" class="btn btn-outline btn-sm">
                Back to Dashboard
            </a>
        </div>

        <!-- Filters -->
        <form method="GET" action="<?= APP_URL ?>/public/applications" class="filters">
            <div class="filter-search input-with-icon">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input
                    type="text"
                    name="search"
                    class="form-input"
                    placeholder="Search by company or position..."
                    value="<?= htmlspecialchars($search) ?>"
                >
            </div>

            <select name="status" class="form-select filter-select" onchange="this.form.submit()">
                <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>All Statuses</option>
                <option value="Applied" <?= $statusFilter === 'Applied' ? 'selected' : '' ?>>Applied</option>
                <option value="Interview" <?= $statusFilter === 'Interview' ? 'selected' : '' ?>>Interview</option>
                <option value="Offer" <?= $statusFilter === 'Offer' ? 'selected' : '' ?>>Offer</option>
                <option value="Rejected" <?= $statusFilter === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
            </select>

            <select name="sort" class="form-select filter-select" onchange="this.form.submit()">
                <option value="date" <?= $sortBy === 'date' ? 'selected' : '' ?>>Sort by Date</option>
                <option value="company" <?= $sortBy === 'company' ? 'selected' : '' ?>>Sort by Company</option>
                <option value="position" <?= $sortBy === 'position' ? 'selected' : '' ?>>Sort by Position</option>
            </select>

            <button type="submit" class="btn btn-outline">Search</button>
        </form>
    </div>

    <div class="card-content">
        <?php if (empty($applications)): ?>
            <div class="empty-state">
                <?php if (empty($search) && $statusFilter === 'all'): ?>
                    <svg class="empty-state-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="20" height="14" x="2" y="7" rx="2" ry="2"/>
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                    </svg>
                    <p>No applications yet. Add your first application to get started!</p>
                    <a href="<?= APP_URL ?>/public/applications/create" class="btn btn-primary mt-4">
                        Add First Application
                    </a>
                <?php else: ?>
                    <svg class="empty-state-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.3-4.3"/>
                    </svg>
                    <p>No applications match your search criteria.</p>
                    <a href="<?= APP_URL ?>/public/applications" class="btn btn-outline mt-4">
                        Clear Filters
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="flex flex-col gap-4">
                <?php foreach ($applications as $app): ?>
                    <div class="application-item">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <!-- Header -->
                                <div class="application-header">
                                    <h3 class="application-position"><?= htmlspecialchars($app['position']) ?></h3>
                                    <?php
                                    $badgeClass = match($app['status']) {
                                        'Offer' => 'badge-offer',
                                        'Interview' => 'badge-interview',
                                        'Applied' => 'badge-applied',
                                        'Rejected' => 'badge-rejected',
                                        default => 'badge-outline'
                                    };
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($app['status']) ?></span>
                                </div>

                                <!-- Company and details -->
                                <div class="mt-2">
                                    <p class="application-company"><?= htmlspecialchars($app['company']) ?></p>

                                    <div class="application-meta mt-2">
                                        <span>Applied: <?= date('M j, Y', strtotime($app['applied_date'])) ?></span>
                                        <?php if (!empty($app['location'])): ?>
                                            <span>&#128205; <?= htmlspecialchars($app['location']) ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($app['salary'])): ?>
                                            <span>&#128176; <?= htmlspecialchars($app['salary']) ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <?php if (!empty($app['interview_date'])): ?>
                                        <?php
                                        $interviewDT = new DateTime($app['interview_date']);
                                        $now = new DateTime();
                                        $isUpcoming = $interviewDT > $now;
                                        ?>
                                        <div class="mt-2">
                                            <span class="interview-badge <?= $isUpcoming ? 'upcoming' : '' ?>">
                                                <svg class="icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                                                    <line x1="16" x2="16" y1="2" y2="6"/>
                                                    <line x1="8" x2="8" y1="2" y2="6"/>
                                                    <line x1="3" x2="21" y1="10" y2="10"/>
                                                </svg>
                                                Interview: <?= $interviewDT->format('M j, Y \a\t g:i A') ?>
                                                <?= $isUpcoming ? ' (Upcoming)' : '' ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($app['tags'])): ?>
                                        <div class="tags-container">
                                            <?php foreach (JobApplication::getTagsArray($app['tags']) as $tag): ?>
                                                <span class="tag tag-<?= htmlspecialchars($tag) ?>">
                                                    <?= htmlspecialchars(JobApplication::AVAILABLE_TAGS[$tag] ?? ucfirst($tag)) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($app['notes'])): ?>
                                        <p class="application-notes">
                                            <?= htmlspecialchars($app['notes']) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <!-- Contact info -->
                                <?php if (!empty($app['contact_email']) || !empty($app['job_url'])): ?>
                                    <div class="application-links">
                                        <?php if (!empty($app['contact_email'])): ?>
                                            <a href="mailto:<?= htmlspecialchars($app['contact_email']) ?>">
                                                &#128231; <?= htmlspecialchars($app['contact_email']) ?>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (!empty($app['job_url'])): ?>
                                            <a href="<?= htmlspecialchars($app['job_url']) ?>" target="_blank" rel="noopener noreferrer">
                                                <svg class="icon-sm" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                                                    <polyline points="15 3 21 3 21 9"/>
                                                    <line x1="10" x2="21" y1="14" y2="3"/>
                                                </svg>
                                                View Job Posting
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Actions -->
                            <div class="dropdown" id="dropdown-<?= $app['id'] ?>">
                                <button class="btn btn-ghost btn-icon" onclick="toggleDropdown('dropdown-<?= $app['id'] ?>')">
                                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="1"/>
                                        <circle cx="19" cy="12" r="1"/>
                                        <circle cx="5" cy="12" r="1"/>
                                    </svg>
                                </button>

                                <div class="dropdown-menu">
                                    <a href="<?= APP_URL ?>/public/applications/edit/<?= $app['id'] ?>" class="dropdown-item">
                                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <button class="dropdown-item destructive" onclick="confirmDelete(<?= $app['id'] ?>, '<?= htmlspecialchars($app['position']) ?>', '<?= htmlspecialchars($app['company']) ?>')">
                                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 6h18"/>
                                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                            <line x1="10" x2="10" y1="11" y2="17"/>
                                            <line x1="14" x2="14" y1="11" y2="17"/>
                                        </svg>
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal">
        <div class="modal-header">
            <h3 class="modal-title">Delete Application</h3>
            <p class="modal-description" id="deleteModalDescription">
                Are you sure you want to delete this application? This action cannot be undone.
            </p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeDeleteModal()">Cancel</button>
            <form id="deleteForm" method="POST" style="display: inline;">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <button type="submit" class="btn btn-destructive">Delete</button>
            </form>
        </div>
    </div>
</div>

<script>
// Store CSRF token for JavaScript requests
window.csrfToken = '<?= $csrf_token ?>';
</script>
