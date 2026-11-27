<?php
/**
 * Admin - Contact Enquiries Inbox
 */
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$adminPageTitle = 'Contact Enquiries';
$adminHeading   = 'Contact Form Enquiries';
$adminNav       = 'messages';

require_once __DIR__ . '/../includes/admin_header.php';

$pdo = get_db();
$messages = $pdo->query(
    'SELECT message_id, name, email, subject, message, created_at
     FROM contact_messages
     ORDER BY created_at DESC'
)->fetchAll();
?>

<div class="club-card p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold text-navy mb-1">Submitted Contact Messages</h5>
            <p class="small text-muted mb-0">All enquiries submitted via the Contact Us page.</p>
        </div>
        <div class="input-group" style="max-width: 300px;">
            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
            <input type="search" class="form-control" placeholder="Search enquiries..." data-table-search="#messagesTable">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-modern align-middle mb-0" id="messagesTable">
            <thead>
                <tr>
                    <th>Sender</th>
                    <th>Subject &amp; Message</th>
                    <th>Received On</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">No contact enquiries found.</td></tr>
                <?php else: ?>
                    <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td class="small">
                                <div class="fw-bold text-navy"><?= e($msg['name']) ?></div>
                                <a href="mailto:<?= e($msg['email']) ?>" class="text-decoration-none text-success"><?= e($msg['email']) ?></a>
                            </td>
                            <td class="small" style="max-width: 440px;">
                                <div class="fw-bold text-navy mb-1"><?= e($msg['subject']) ?></div>
                                <div class="text-muted"><?= nl2br(e($msg['message'])) ?></div>
                            </td>
                            <td class="small text-muted text-nowrap">
                                <?= e(date('M d, Y h:i A', strtotime($msg['created_at']))) ?>
                            </td>
                            <td class="text-end">
                                <form action="<?= e(url('actions/admin_message_action.php')) ?>" method="POST" class="d-inline" data-confirm="Delete this contact enquiry from <?= e($msg['name']) ?>?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="message_id" value="<?= (int) $msg['message_id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i> Delete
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

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
