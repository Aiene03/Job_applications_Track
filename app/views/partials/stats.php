<!-- Application Statistics -->
<div class="stats-grid mb-6">
    <!-- Total Applications -->
    <div class="card stat-card stat-blue">
        <div class="stat-card-content">
            <div>
                <p class="stat-label">Total Applications</p>
                <p class="stat-value"><?= $stats['total'] ?></p>
            </div>
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="14" x="2" y="7" rx="2" ry="2"/>
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Pending Response -->
    <div class="card stat-card stat-orange">
        <div class="stat-card-content">
            <div>
                <p class="stat-label">Pending Response</p>
                <p class="stat-value"><?= $stats['applied'] ?></p>
            </div>
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Interviews -->
    <div class="card stat-card stat-green">
        <div class="stat-card-content">
            <div>
                <p class="stat-label">Interviews</p>
                <p class="stat-value"><?= $stats['interview'] ?></p>
            </div>
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/>
                    <polyline points="16 7 22 7 22 13"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Offers -->
    <div class="card stat-card stat-emerald">
        <div class="stat-card-content">
            <div>
                <p class="stat-label">Offers</p>
                <p class="stat-value"><?= $stats['offer'] ?></p>
            </div>
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Rejected -->
    <div class="card stat-card stat-red">
        <div class="stat-card-content">
            <div>
                <p class="stat-label">Rejected</p>
                <p class="stat-value"><?= $stats['rejected'] ?></p>
            </div>
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="15" x2="9" y1="9" y2="15"/>
                    <line x1="9" x2="15" y1="9" y2="15"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- This Week -->
    <div class="card stat-card stat-purple">
        <div class="stat-card-content">
            <div>
                <p class="stat-label">This Week</p>
                <p class="stat-value"><?= $stats['this_week'] ?></p>
            </div>
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                    <line x1="16" x2="16" y1="2" y2="6"/>
                    <line x1="8" x2="8" y1="2" y2="6"/>
                    <line x1="3" x2="21" y1="10" y2="10"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Progress Metrics -->
<?php if ($stats['total'] > 0): ?>
<div class="grid gap-6 mb-6" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
    <!-- Response Rate -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Response Rate</h3>
        </div>
        <div class="card-content">
            <div class="flex justify-between text-sm mb-2">
                <span>Companies that responded</span>
                <span><?= $stats['response_rate'] ?>%</span>
            </div>
            <div class="progress">
                <div class="progress-bar" style="width: <?= $stats['response_rate'] ?>%"></div>
            </div>
            <p class="text-xs text-muted mt-2">
                <?= $stats['interview'] + $stats['offer'] + $stats['rejected'] ?> out of <?= $stats['total'] ?> applications received a response
            </p>
        </div>
    </div>

    <!-- Success Rate -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Success Rate</h3>
        </div>
        <div class="card-content">
            <div class="flex justify-between text-sm mb-2">
                <span>Positive responses</span>
                <span><?= $stats['success_rate'] ?>%</span>
            </div>
            <div class="progress">
                <div class="progress-bar" style="width: <?= $stats['success_rate'] ?>%"></div>
            </div>
            <p class="text-xs text-muted mt-2">
                <?= $stats['interview'] + $stats['offer'] ?> positive responses out of <?= $stats['interview'] + $stats['offer'] + $stats['rejected'] ?> total responses
            </p>
        </div>
    </div>
</div>

<!-- Status Distribution -->
<div class="card mb-6">
    <div class="card-header">
        <h3 class="card-title">Application Status Distribution</h3>
    </div>
    <div class="card-content">
        <?php
        $statuses = [
            ['label' => 'Applied', 'count' => $stats['applied'], 'class' => 'applied'],
            ['label' => 'Interview', 'count' => $stats['interview'], 'class' => 'interview'],
            ['label' => 'Offer', 'count' => $stats['offer'], 'class' => 'offer'],
            ['label' => 'Rejected', 'count' => $stats['rejected'], 'class' => 'rejected'],
        ];
        foreach ($statuses as $status):
            $percentage = $stats['total'] > 0 ? round(($status['count'] / $stats['total']) * 100) : 0;
        ?>
        <div class="mb-4">
            <div class="flex justify-between text-sm mb-2">
                <span><?= $status['label'] ?></span>
                <span><?= $status['count'] ?> (<?= $percentage ?>%)</span>
            </div>
            <div class="status-bar">
                <div class="status-bar-fill <?= $status['class'] ?>" style="width: <?= $percentage ?>%"></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
