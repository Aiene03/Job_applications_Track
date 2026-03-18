<?php include VIEWS_PATH . 'partials/header.php'; ?>

<?php include VIEWS_PATH . 'partials/flash.php'; ?>

<?php
// Parse existing interview date and time
$interviewDate = '';
$interviewTime = '';
if (!empty($application['interview_date'])) {
    $interviewDateTime = new DateTime($application['interview_date']);
    $interviewDate = $interviewDateTime->format('Y-m-d');
    $interviewTime = $interviewDateTime->format('H:i');
}

// Get existing tags as array
$existingTags = [];
if (!empty($application['tags'])) {
    $existingTags = JobApplication::getTagsArray($application['tags']);
}
?>

<!-- Form Card -->
<div class="card">
    <div class="card-header">
        <div class="flex items-center justify-between">
            <h3 class="card-title"><?= $isEdit ? 'Edit Application' : 'Add New Application' ?></h3>
            <a href="<?= APP_URL ?>/<?= $isEdit ? 'applications' : 'dashboard' ?>" class="btn btn-outline btn-sm">
                Back
            </a>
        </div>
    </div>

    <div class="card-content">
        <form
            action="<?= $isEdit ? APP_URL . '/applications/update/' . $application['id'] : APP_URL . '/applications/store' ?>"
            method="POST"
        >
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">

            <div class="form-grid">
                <!-- Company -->
                <div class="form-group">
                    <label for="company" class="form-label">Company *</label>
                    <input
                        type="text"
                        id="company"
                        name="company"
                        class="form-input"
                        placeholder="e.g. Google, Microsoft"
                        value="<?= htmlspecialchars($application['company'] ?? '') ?>"
                        required
                    >
                </div>

                <!-- Position -->
                <div class="form-group">
                    <label for="position" class="form-label">Position *</label>
                    <input
                        type="text"
                        id="position"
                        name="position"
                        class="form-input"
                        placeholder="e.g. Software Engineer, Product Manager"
                        value="<?= htmlspecialchars($application['position'] ?? '') ?>"
                        required
                    >
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="Applied" <?= ($application['status'] ?? 'Applied') === 'Applied' ? 'selected' : '' ?>>Applied</option>
                        <option value="Interview" <?= ($application['status'] ?? '') === 'Interview' ? 'selected' : '' ?>>Interview</option>
                        <option value="Offer" <?= ($application['status'] ?? '') === 'Offer' ? 'selected' : '' ?>>Offer</option>
                        <option value="Rejected" <?= ($application['status'] ?? '') === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>

                <!-- Applied Date -->
                <div class="form-group">
                    <label for="applied_date" class="form-label">Applied Date</label>
                    <input
                        type="date"
                        id="applied_date"
                        name="applied_date"
                        class="form-input"
                        value="<?= htmlspecialchars($application['applied_date'] ?? date('Y-m-d')) ?>"
                    >
                </div>

                <!-- Interview Date -->
                <div class="form-group">
                    <label for="interview_date" class="form-label">Interview Date</label>
                    <input
                        type="date"
                        id="interview_date"
                        name="interview_date"
                        class="form-input"
                        value="<?= htmlspecialchars($interviewDate) ?>"
                    >
                </div>

                <!-- Interview Time -->
                <div class="form-group">
                    <label for="interview_time" class="form-label">Interview Time</label>
                    <input
                        type="time"
                        id="interview_time"
                        name="interview_time"
                        class="form-input"
                        value="<?= htmlspecialchars($interviewTime) ?>"
                    >
                </div>

                <!-- Salary -->
                <div class="form-group">
                    <label for="salary" class="form-label">Salary Range</label>
                    <input
                        type="text"
                        id="salary"
                        name="salary"
                        class="form-input"
                        placeholder="e.g. $80k - $120k"
                        value="<?= htmlspecialchars($application['salary'] ?? '') ?>"
                    >
                </div>

                <!-- Location -->
                <div class="form-group">
                    <label for="location" class="form-label">Location</label>
                    <input
                        type="text"
                        id="location"
                        name="location"
                        class="form-input"
                        placeholder="e.g. San Francisco, Remote"
                        value="<?= htmlspecialchars($application['location'] ?? '') ?>"
                    >
                </div>

                <!-- Contact Email -->
                <div class="form-group">
                    <label for="contact_email" class="form-label">Contact Email</label>
                    <input
                        type="email"
                        id="contact_email"
                        name="contact_email"
                        class="form-input"
                        placeholder="recruiter@company.com"
                        value="<?= htmlspecialchars($application['contact_email'] ?? '') ?>"
                    >
                </div>

                <!-- Job URL -->
                <div class="form-group">
                    <label for="job_url" class="form-label">Job Posting URL</label>
                    <input
                        type="url"
                        id="job_url"
                        name="job_url"
                        class="form-input"
                        placeholder="https://company.com/jobs/123"
                        value="<?= htmlspecialchars($application['job_url'] ?? '') ?>"
                    >
                </div>
            </div>

            <!-- Tags -->
            <div class="form-group form-full mt-4">
                <label class="form-label">Tags / Labels</label>
                <div class="flex flex-wrap gap-3">
                    <?php foreach (JobApplication::AVAILABLE_TAGS as $tagKey => $tagLabel): ?>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                name="tags[]"
                                value="<?= $tagKey ?>"
                                <?= in_array($tagKey, $existingTags) ? 'checked' : '' ?>
                                class="form-checkbox"
                            >
                            <span class="tag tag-<?= $tagKey ?>"><?= $tagLabel ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Notes -->
            <div class="form-group form-full mt-4">
                <label for="notes" class="form-label">Notes</label>
                <textarea
                    id="notes"
                    name="notes"
                    class="form-textarea"
                    placeholder="Add any additional notes about this application..."
                    rows="4"
                ><?= htmlspecialchars($application['notes'] ?? '') ?></textarea>
            </div>

            <!-- Actions -->
            <div class="form-actions">
                <a href="<?= APP_URL ?>/<?= $isEdit ? 'applications' : 'dashboard' ?>" class="btn btn-outline">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? 'Update Application' : 'Add Application' ?>
                </button>
            </div>
        </form>
    </div>
</div>
