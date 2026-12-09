<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/Student.php';

$search   = trim((string) ($_GET['q'] ?? ''));
$students = Student::all($search);
$total    = count($students);
$pageTitle = 'Students';

require __DIR__ . '/partials/header.php';
?>
<div class="page-head">
    <div>
        <h1>Students</h1>
        <p class="muted">
            <?= $total ?> record<?= $total === 1 ? '' : 's' ?>
            <?= $search !== '' ? 'matching &ldquo;' . h($search) . '&rdquo;' : 'enrolled' ?>
        </p>
    </div>
    <form class="search" method="get" action="index.php" role="search">
        <input type="search" name="q" value="<?= h($search) ?>" placeholder="Search name, email, course…">
        <button class="btn" type="submit">Search</button>
        <?php if ($search !== ''): ?>
            <a class="btn btn-ghost" href="index.php">Clear</a>
        <?php endif; ?>
    </form>
</div>

<?php if (!$students): ?>
    <div class="empty">
        <p><?= $search !== '' ? 'No students match your search.' : 'No students yet.' ?></p>
        <a class="btn btn-primary" href="create.php">Add a student</a>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Course</th>
                    <th>Enrolled</th>
                    <th>Status</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $s): ?>
                <tr>
                    <td class="muted"><?= (int) $s['id'] ?></td>
                    <td>
                        <a class="link-strong" href="view.php?id=<?= (int) $s['id'] ?>">
                            <?= h($s['first_name'] . ' ' . $s['last_name']) ?>
                        </a>
                    </td>
                    <td><?= h($s['email']) ?></td>
                    <td><?= h($s['phone']) ?: '<span class="muted">—</span>' ?></td>
                    <td><?= h($s['course']) ?></td>
                    <td><?= h($s['enrollment_date']) ?></td>
                    <td><span class="badge badge-<?= h($s['status']) ?>"><?= h(ucfirst($s['status'])) ?></span></td>
                    <td class="actions">
                        <a class="btn btn-sm" href="view.php?id=<?= (int) $s['id'] ?>">View</a>
                        <a class="btn btn-sm" href="edit.php?id=<?= (int) $s['id'] ?>">Edit</a>
                        <form method="post" action="delete.php"
                              onsubmit="return confirm('Delete this student? This cannot be undone.');">
                            <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>
