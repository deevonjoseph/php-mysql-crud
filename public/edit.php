<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/Student.php';

$id      = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$student = $id > 0 ? Student::find($id) : null;

if (!$student) {
    flash('error', 'Student not found.');
    redirect('index.php');
}

$data   = $student;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_protect($_POST['csrf_token'] ?? null);

    foreach (['first_name', 'last_name', 'email', 'phone', 'course', 'enrollment_date', 'status'] as $key) {
        $data[$key] = trim((string) ($_POST[$key] ?? ''));
    }

    $errors = Student::validate($data, $id);

    if (!$errors) {
        Student::update($id, $data);
        flash('success', 'Student updated successfully.');
        redirect('view.php?id=' . $id);
    }

    flash('error', 'Please fix the highlighted fields and try again.');
}

$pageTitle = 'Edit Student';
require __DIR__ . '/partials/header.php';
?>
<a class="back" href="view.php?id=<?= (int) $id ?>">&larr; Back to student</a>
<h1>Edit Student</h1>
<p class="muted">Editing record #<?= (int) $id ?></p>

<form class="card" method="post" action="edit.php?id=<?= (int) $id ?>" novalidate>
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <?php require __DIR__ . '/partials/form.php'; ?>
    <div class="form-actions">
        <button class="btn btn-primary" type="submit">Save Changes</button>
        <a class="btn btn-ghost" href="view.php?id=<?= (int) $id ?>">Cancel</a>
    </div>
</form>

<?php require __DIR__ . '/partials/footer.php'; ?>
