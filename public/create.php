<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/Student.php';

$data = [
    'first_name'      => '',
    'last_name'       => '',
    'email'           => '',
    'phone'           => '',
    'course'          => '',
    'enrollment_date' => date('Y-m-d'),
    'status'          => 'active',
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_protect($_POST['csrf_token'] ?? null);

    // Only accept the known keys, trimmed.
    foreach (array_keys($data) as $key) {
        $data[$key] = trim((string) ($_POST[$key] ?? ''));
    }

    $errors = Student::validate($data);

    if (!$errors) {
        $id = Student::create($data);
        flash('success', 'Student created successfully.');
        redirect('view.php?id=' . $id);
    }

    flash('error', 'Please fix the highlighted fields and try again.');
}

$pageTitle = 'New Student';
require __DIR__ . '/partials/header.php';
?>
<a class="back" href="index.php">&larr; All students</a>
<h1>New Student</h1>

<form class="card" method="post" action="create.php" novalidate>
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
    <?php require __DIR__ . '/partials/form.php'; ?>
    <div class="form-actions">
        <button class="btn btn-primary" type="submit">Create Student</button>
        <a class="btn btn-ghost" href="index.php">Cancel</a>
    </div>
</form>

<?php require __DIR__ . '/partials/footer.php'; ?>
