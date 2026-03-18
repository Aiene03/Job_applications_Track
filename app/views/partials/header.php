<!-- Header Component -->
<?php
// Determine current page for active navigation
$currentUri = $_SERVER['REQUEST_URI'];
$isDashboard = strpos($currentUri, '/dashboard') !== false || $currentUri === '/job_Application/public/' || $currentUri === '/job_Application/public/index.php';
$isApplications = strpos($currentUri, '/applications') !== false;
$isJobs = strpos($currentUri, '/jobs') !== false;
?>
<header class="header">
    <div class="logo">
        <svg class="logo-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect width="20" height="14" x="2" y="7" rx="2" ry="2"/>
            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
        </svg>
        <div class="logo-text">
            <h1>Job Application Tracker</h1>
            <p>Welcome back, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>!</p>
        </div>
    </div>

    <div class="flex items-center gap-4">
        <!-- Navigation Links -->
        <nav class="nav-links">
            <a href="<?= APP_URL ?>/public/dashboard" class="nav-link <?= $isDashboard ? 'active' : '' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="7" height="9" x="3" y="3" rx="1"/>
                    <rect width="7" height="5" x="14" y="3" rx="1"/>
                    <rect width="7" height="9" x="14" y="12" rx="1"/>
                    <rect width="7" height="5" x="3" y="16" rx="1"/>
                </svg>
                <span class="sm-hidden">Dashboard</span>
            </a>
            <a href="<?= APP_URL ?>/public/jobs" class="nav-link <?= $isJobs ? 'active' : '' ?>">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <span class="sm-hidden">Find Jobs</span>
            </a>
        </nav>

        <!-- Separator -->
        <div style="width: 1px; height: 24px; background-color: var(--border);"></div>
        <!-- Dark Mode Toggle -->
        <button class="theme-toggle" onclick="toggleTheme()" title="Toggle dark mode">
            <svg class="sun-icon icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2"/>
                <path d="M12 20v2"/>
                <path d="m4.93 4.93 1.41 1.41"/>
                <path d="m17.66 17.66 1.41 1.41"/>
                <path d="M2 12h2"/>
                <path d="M20 12h2"/>
                <path d="m6.34 17.66-1.41 1.41"/>
                <path d="m19.07 4.93-1.41 1.41"/>
            </svg>
            <svg class="moon-icon icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
            </svg>
        </button>

        <?php
        // Get user initials
        $nameParts = explode(' ', $user['name']);
        $initials = strtoupper(substr($nameParts[0], 0, 1));
        if (count($nameParts) > 1) {
            $initials .= strtoupper(substr($nameParts[count($nameParts) - 1], 0, 1));
        }
        ?>
        <div class="dropdown" id="userDropdown">
            <button class="user-avatar-btn" onclick="toggleDropdown('userDropdown')" title="<?= htmlspecialchars($user['name']) ?>">
                <div class="user-avatar">
                    <?= $initials ?>
                </div>
            </button>

            <div class="dropdown-menu" id="userDropdownMenu">
                <div class="dropdown-header">
                    <div class="flex items-center gap-3">
                        <div class="user-avatar user-avatar-lg">
                            <?= $initials ?>
                        </div>
                        <div>
                            <p class="font-medium"><?= htmlspecialchars($user['name']) ?></p>
                            <p class="text-xs text-muted"><?= htmlspecialchars($user['email']) ?></p>
                        </div>
                    </div>
                </div>

                <div class="dropdown-separator"></div>

                <a href="<?= APP_URL ?>/public/auth/logout" class="dropdown-item destructive">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" x2="9" y1="12" y2="12"/>
                    </svg>
                    <span>Log out</span>
                </a>
            </div>
        </div>
    </div>
</header>
