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

<!-- Tabs -->
<div class="tabs">
    <div class="tabs-list">
        <button class="tab-trigger active" data-tab="overview">Overview</button>
        <button class="tab-trigger" data-tab="applications">Applications</button>
    </div>

    <div class="tab-content">
        <!-- Overview Tab -->
        <div class="tab-panel active" id="overview">
            <?php include VIEWS_PATH . 'partials/stats.php'; ?>

            <!-- Recent Applications -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Applications</h3>
                </div>
                <div class="card-content">
                    <?php if (empty($recentApplications)): ?>
                        <div class="empty-state">
                            <svg class="empty-state-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="14" x="2" y="7" rx="2" ry="2"/>
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                            </svg>
                            <p>No applications yet. Start by adding your first application!</p>
                            <a href="<?= APP_URL ?>/public/applications/create" class="btn btn-primary mt-4">
                                Add First Application
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col gap-4">
                            <?php foreach ($recentApplications as $app): ?>
                                <div class="application-item flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="application-header">
                                            <h4 class="application-position"><?= htmlspecialchars($app['position']) ?></h4>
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
                                        <p class="application-company"><?= htmlspecialchars($app['company']) ?></p>
                                        <p class="text-sm text-muted">
                                            Applied: <?= date('M j, Y', strtotime($app['applied_date'])) ?>
                                        </p>
                                    </div>
                                    <a href="<?= APP_URL ?>/public/applications/edit/<?= $app['id'] ?>" class="btn btn-outline btn-sm">
                                        Edit
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Applications Tab -->
        <div class="tab-panel" id="applications">
            <?php include VIEWS_PATH . 'dashboard/applications_list.php'; ?>
        </div>
    </div>
</div>
