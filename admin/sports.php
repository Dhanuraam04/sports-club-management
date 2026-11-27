<?php
/**
 * Admin - Sports Categories CRUD
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$adminPageTitle = 'Manage Sports';
$adminHeading   = 'Sports & Academies CRUD';
$adminNav       = 'sports';

require_once __DIR__ . '/../includes/admin_header.php';

$pdo = get_db();
$sports = $pdo->query(
    'SELECT s.*,
            (SELECT COUNT(*) FROM memberships m WHERE m.sport_id = s.sport_id) AS member_count,
            (SELECT COUNT(*) FROM events e WHERE e.sport_id = s.sport_id) AS event_count
     FROM sports s
     ORDER BY s.sport_id ASC'
)->fetchAll();

$imageOptions = [
    'assets/images/cricket.svg'    => 'Cricket Illustration',
    'assets/images/football.svg'   => 'Football Illustration',
    'assets/images/basketball.svg' => 'Basketball Illustration',
    'assets/images/volleyball.svg' => 'Volleyball Illustration',
    'assets/images/badminton.svg'  => 'Badminton Illustration',
    'assets/images/tennis.svg'     => 'Tennis Illustration',
    'assets/images/athletics.svg'  => 'Athletics / Default Illustration',
];
?>

<div class="club-card p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold text-navy mb-1">Sports Categories</h5>
            <p class="small text-muted mb-0">Add new sports, update facilities and coaching schedules, or remove categories.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <div class="input-group" style="max-width: 240px;">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="search" class="form-control" placeholder="Search sports..." data-table-search="#sportsTable">
            </div>
            <button type="button" class="btn btn-electric" data-bs-toggle="modal" data-bs-target="#addSportModal">
                <i class="bi bi-plus-circle-fill me-1"></i>Add New Sport
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0" id="sportsTable">
            <thead>
                <tr>
                    <th>Sport</th>
                    <th>Description &amp; Facilities</th>
                    <th>Coach &amp; Schedule</th>
                    <th>Stats</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($sports)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No sports found.</td></tr>
                <?php else: ?>
                    <?php foreach ($sports as $sp): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?= e(url($sp['image'])) ?>" alt="<?= e($sp['sport_name']) ?>" class="rounded-3 border" style="width: 60px; height: 42px; object-fit: cover;">
                                    <div class="fw-bold text-navy"><?= e($sp['sport_name']) ?></div>
                                </div>
                            </td>
                            <td class="small" style="max-width: 340px;">
                                <div class="text-muted mb-1"><?= e($sp['description']) ?></div>
                                <div class="text-navy"><strong>Facilities:</strong> <?= e($sp['facilities']) ?></div>
                            </td>
                            <td class="small">
                                <div class="fw-semibold text-navy"><?= e($sp['coach_name']) ?></div>
                                <div class="text-muted"><?= e($sp['schedule']) ?></div>
                            </td>
                            <td class="small">
                                <div><span class="badge bg-light text-navy border"><?= (int) $sp['member_count'] ?> Members</span></div>
                                <div class="mt-1"><span class="badge bg-light text-navy border"><?= (int) $sp['event_count'] ?> Events</span></div>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button"
                                        class="btn btn-outline-navy btn-sm me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editSportModal"
                                        data-sport-id="<?= (int) $sp['sport_id'] ?>"
                                        data-sport-name="<?= e($sp['sport_name']) ?>"
                                        data-sport-desc="<?= e($sp['description']) ?>"
                                        data-sport-facilities="<?= e($sp['facilities']) ?>"
                                        data-sport-coach="<?= e($sp['coach_name']) ?>"
                                        data-sport-schedule="<?= e($sp['schedule']) ?>"
                                        data-sport-image="<?= e($sp['image']) ?>">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                <form action="<?= e(url('actions/admin_sport_action.php')) ?>" method="POST" class="d-inline" data-confirm="Delete <?= e($sp['sport_name']) ?>? Associated events and memberships in this sport will also be deleted.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="sport_id" value="<?= (int) $sp['sport_id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Sport Modal -->
<div class="modal fade" id="addSportModal" tabindex="-1" aria-labelledby="addSportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="<?= e(url('actions/admin_sport_action.php')) ?>" method="POST" class="modal-content border-0 shadow-lg needs-validation" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="create">

            <div class="modal-header bg-navy text-white">
                <h5 class="modal-title fw-bold" id="addSportModalLabel">Add New Sport Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="addSportName" class="form-label fw-semibold">Sport Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="addSportName" name="sport_name" required minlength="2" placeholder="e.g., Table Tennis">
                    </div>
                    <div class="col-md-6">
                        <label for="addSportImage" class="form-label fw-semibold">Card Artwork / Image Path</label>
                        <select class="form-select" id="addSportImage" name="image">
                            <?php foreach ($imageOptions as $path => $label): ?>
                                <option value="<?= e($path) ?>"><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="addSportDesc" class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="addSportDesc" name="description" rows="3" required minlength="10"></textarea>
                    </div>
                    <div class="col-12">
                        <label for="addSportFacilities" class="form-label fw-semibold">Facilities</label>
                        <input type="text" class="form-control" id="addSportFacilities" name="facilities" placeholder="e.g., 4 Indoor ITTF Tables, Robot Trainer">
                    </div>
                    <div class="col-md-6">
                        <label for="addSportCoach" class="form-label fw-semibold">Coach Name</label>
                        <input type="text" class="form-control" id="addSportCoach" name="coach_name" placeholder="Coach Full Name">
                    </div>
                    <div class="col-md-6">
                        <label for="addSportSchedule" class="form-label fw-semibold">Training Schedule</label>
                        <input type="text" class="form-control" id="addSportSchedule" name="schedule" placeholder="Mon - Sat | 6:00 AM - 8:00 PM">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-electric">Create Sport</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Sport Modal -->
<div class="modal fade" id="editSportModal" tabindex="-1" aria-labelledby="editSportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="<?= e(url('actions/admin_sport_action.php')) ?>" method="POST" class="modal-content border-0 shadow-lg needs-validation" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="sport_id" id="editSportId">

            <div class="modal-header bg-navy text-white">
                <h5 class="modal-title fw-bold" id="editSportModalLabel">Edit Sport Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="editSportName" class="form-label fw-semibold">Sport Name</label>
                        <input type="text" class="form-control" id="editSportName" name="sport_name" required minlength="2">
                    </div>
                    <div class="col-md-6">
                        <label for="editSportImage" class="form-label fw-semibold">Card Image Path</label>
                        <input type="text" class="form-control" id="editSportImage" name="image" required>
                    </div>
                    <div class="col-12">
                        <label for="editSportDesc" class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" id="editSportDesc" name="description" rows="3" required minlength="10"></textarea>
                    </div>
                    <div class="col-12">
                        <label for="editSportFacilities" class="form-label fw-semibold">Facilities</label>
                        <input type="text" class="form-control" id="editSportFacilities" name="facilities">
                    </div>
                    <div class="col-md-6">
                        <label for="editSportCoach" class="form-label fw-semibold">Coach Name</label>
                        <input type="text" class="form-control" id="editSportCoach" name="coach_name">
                    </div>
                    <div class="col-md-6">
                        <label for="editSportSchedule" class="form-label fw-semibold">Schedule</label>
                        <input type="text" class="form-control" id="editSportSchedule" name="schedule">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-electric">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
