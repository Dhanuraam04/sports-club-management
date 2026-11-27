<?php
/**
 * Admin - Events & Tournaments CRUD
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$adminPageTitle = 'Manage Events';
$adminHeading   = 'Events & Tournaments CRUD';
$adminNav       = 'events';

require_once __DIR__ . '/../includes/admin_header.php';

$pdo = get_db();
$events = $pdo->query(
    'SELECT e.*, s.sport_name,
            (SELECT COUNT(*) FROM event_registrations er WHERE er.event_id = e.event_id) AS reg_count
     FROM events e
     INNER JOIN sports s ON s.sport_id = e.sport_id
     ORDER BY e.event_date DESC'
)->fetchAll();

$sports = $pdo->query('SELECT sport_id, sport_name FROM sports ORDER BY sport_name ASC')->fetchAll();
?>

<div class="club-card p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold text-navy mb-1">Scheduled Events &amp; Tournaments</h5>
            <p class="small text-muted mb-0">Create, edit, or delete club tournaments and athletic trials.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <div class="input-group" style="max-width: 240px;">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="search" class="form-control" placeholder="Search events..." data-table-search="#eventsTable">
            </div>
            <button type="button" class="btn btn-electric" data-bs-toggle="modal" data-bs-target="#addEventModal">
                <i class="bi bi-calendar-plus-fill me-1"></i>Add New Event
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0" id="eventsTable">
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>Sport</th>
                    <th>Date &amp; Venue</th>
                    <th>Registrations</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($events)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No events found.</td></tr>
                <?php else: ?>
                    <?php foreach ($events as $ev): ?>
                        <tr>
                            <td style="max-width: 300px;">
                                <div class="fw-bold text-navy"><?= e($ev['event_name']) ?></div>
                                <div class="small text-muted"><?= e($ev['description']) ?></div>
                            </td>
                            <td><span class="badge bg-navy text-electric"><?= e($ev['sport_name']) ?></span></td>
                            <td class="small">
                                <div class="fw-semibold"><?= e(date('M d, Y', strtotime($ev['event_date']))) ?></div>
                                <div class="text-muted"><?= e($ev['venue']) ?></div>
                            </td>
                            <td>
                                <a href="<?= e(url('admin/registrations.php')) ?>" class="badge bg-light text-navy border text-decoration-none">
                                    <?= (int) $ev['reg_count'] ?> Registered
                                </a>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button"
                                        class="btn btn-outline-navy btn-sm me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editEventModal"
                                        data-event-id="<?= (int) $ev['event_id'] ?>"
                                        data-event-name="<?= e($ev['event_name']) ?>"
                                        data-event-sport-id="<?= (int) $ev['sport_id'] ?>"
                                        data-event-date="<?= e($ev['event_date']) ?>"
                                        data-event-venue="<?= e($ev['venue']) ?>"
                                        data-event-desc="<?= e($ev['description']) ?>">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                <form action="<?= e(url('actions/admin_event_action.php')) ?>" method="POST" class="d-inline" data-confirm="Delete event '<?= e($ev['event_name']) ?>'? All registrations for this event will also be deleted.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="event_id" value="<?= (int) $ev['event_id'] ?>">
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

<!-- Add Event Modal -->
<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="<?= e(url('actions/admin_event_action.php')) ?>" method="POST" class="modal-content border-0 shadow-lg needs-validation" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="create">

            <div class="modal-header bg-navy text-white">
                <h5 class="modal-title fw-bold" id="addEventModalLabel">Create New Event / Tournament</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="addEventName" class="form-label fw-semibold">Event Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="addEventName" name="event_name" required minlength="3" placeholder="e.g., Inter-Department Tennis Open">
                    </div>
                    <div class="col-md-4">
                        <label for="addEventSport" class="form-label fw-semibold">Sport Category <span class="text-danger">*</span></label>
                        <select class="form-select" id="addEventSport" name="sport_id" required>
                            <option value="">Select Sport...</option>
                            <?php foreach ($sports as $sp): ?>
                                <option value="<?= (int) $sp['sport_id'] ?>"><?= e($sp['sport_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="addEventDate" class="form-label fw-semibold">Event Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="addEventDate" name="event_date" required>
                    </div>
                    <div class="col-md-7">
                        <label for="addEventVenue" class="form-label fw-semibold">Venue <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="addEventVenue" name="venue" required minlength="3" placeholder="e.g., Main Stadium Court 2">
                    </div>
                    <div class="col-12">
                        <label for="addEventDesc" class="form-label fw-semibold">Event Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="addEventDesc" name="description" rows="3" required minlength="10"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-electric">Publish Event</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Event Modal -->
<div class="modal fade" id="editEventModal" tabindex="-1" aria-labelledby="editEventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="<?= e(url('actions/admin_event_action.php')) ?>" method="POST" class="modal-content border-0 shadow-lg needs-validation" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="event_id" id="editEventId">

            <div class="modal-header bg-navy text-white">
                <h5 class="modal-title fw-bold" id="editEventModalLabel">Edit Event Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="editEventName" class="form-label fw-semibold">Event Name</label>
                        <input type="text" class="form-control" id="editEventName" name="event_name" required minlength="3">
                    </div>
                    <div class="col-md-4">
                        <label for="editEventSportId" class="form-label fw-semibold">Sport Category</label>
                        <select class="form-select" id="editEventSportId" name="sport_id" required>
                            <?php foreach ($sports as $sp): ?>
                                <option value="<?= (int) $sp['sport_id'] ?>"><?= e($sp['sport_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="editEventDate" class="form-label fw-semibold">Event Date</label>
                        <input type="date" class="form-control" id="editEventDate" name="event_date" required>
                    </div>
                    <div class="col-md-7">
                        <label for="editEventVenue" class="form-label fw-semibold">Venue</label>
                        <input type="text" class="form-control" id="editEventVenue" name="venue" required minlength="3">
                    </div>
                    <div class="col-12">
                        <label for="editEventDesc" class="form-label fw-semibold">Description</label>
                        <textarea class="form-control" id="editEventDesc" name="description" rows="3" required minlength="10"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-electric">Save Event Changes</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
