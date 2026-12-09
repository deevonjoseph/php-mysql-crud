<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/Student.php';

$id      = (int) ($_GET['id'] ?? 0);
$student = $id > 0 ? Student::find($id) : null;

if (!$student) {
    http_response_code(404);
    $pageTitle = 'Not found';
    require __DIR__ . '/partials/header.php';
    ?>
    <div class="empty">
        <h1>404 &mdash; Student not found</h1>
        <p class="muted">That record does not exist or has been deleted.</p>
        <a class="btn btn-primary" href="index.php">Back to students</a>
    </div>
    <?php
    require __DIR__ . '/partials/footer.php';
    exit;
}

$pageTitle = $student['first_name'] . ' ' . $student['last_name'];
require __DIR__ . '/partials/header.php';
?>
<a class="back" href="index.php">&larr; All students</a>

<div class="card detail">
    <div class="detail-head">
        <div>
            <h1><?= h($student['first_name'] . ' ' . $student['last_name']) ?></h1>
            <span class="badge badge-<?= h($student['status']) ?>"><?= h(ucfirst($student['status'])) ?></span>
        </div>
        <div class="actions">
            <a class="btn" href="edit.php?id=<?= (int) $student['id'] ?>">Edit</a>
            <form method="post" action="delete.php"
                  onsubmit="return confirm('Delete this student? This cannot be undone.');">
                <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">
                <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                <button class="btn btn-danger" type="submit">Delete</button>
            </form>
        </div>
    </div>

    <dl class="detail-grid">
        <div><dt>Email</dt><dd><?= h($student['email']) ?></dd></div>
        <div><dt>Phone</dt><dd><?= h($student['phone']) ?: '<span class="muted">—</span>' ?></dd></div>
        <div><dt>Course</dt><dd><?= h($student['course']) ?></dd></div>
        <div><dt>Enrollment date</dt><dd><?= h($student['enrollment_date']) ?></dd></div>
        <div><dt>Created</dt><dd><?= h($student['created_at']) ?></dd></div>
        <div><dt>Last updated</dt><dd><?= h($student['updated_at']) ?></dd></div>
    </dl>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
