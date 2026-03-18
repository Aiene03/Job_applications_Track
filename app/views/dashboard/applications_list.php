<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Applications (<?= $stats['total'] ?>)</h3>
    </div>
    <div class="card-content">
        <?php if (empty($allApplications)): ?>
            <div class="empty-state">
                <svg class="empty-state-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="14" x="2" y="7" rx="2" ry="2"/>
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                </svg>
                <p>No applications yet. Add your first application to get started!</p>
                <a href="<?= APP_URL ?>/public/applications/create" class="btn btn-primary mt-4">
                    Add First Application
                </a>
            </div>
        <?php else: ?>
            <div class="flex flex-col gap-4">
                <?php foreach ($allApplications as $app): ?>
                    <div class="application-item">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <!-- Header -->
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

                                <!-- Company and details -->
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

                                <?php if (!empty($app['tags'])): ?>
                                    <div class="tags-container">
                                        <?php foreach (explode(',', $app['tags']) as $tag): ?>
                                            <?php $tag = trim($tag); if (!empty($tag)): ?>
                                                <span class="tag tag-<?= htmlspecialchars($tag) ?>">
                                                    <?= htmlspecialchars(ucfirst($tag)) ?>
                                                </span>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($app['notes'])): ?>
                                    <p class="application-notes">
                                        <?= htmlspecialchars(substr($app['notes'], 0, 150)) ?><?= strlen($app['notes']) > 150 ? '...' : '' ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <!-- Actions -->
                            <a href="<?= APP_URL ?>/public/applications/edit/<?= $app['id'] ?>" class="btn btn-outline btn-sm">
                                Edit
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
