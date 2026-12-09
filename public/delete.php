<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/Student.php';

// Deleting must be a POST (never a GET link) so it cannot be triggered by a
// stray click, a crawler, or a third-party page.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    flash('error', 'Deleting a student requires a POST request.');
    redirect('index.php');
}

csrf_protect($_POST['csrf_token'] ?? null);

$id      = (int) ($_POST['id'] ?? 0);
$student = $id > 0 ? Student::find($id) : null;

if (!$student) {
    flash('error', 'Student not found — nothing was deleted.');
    redirect('index.php');
}

Student::delete($id);
flash('success', 'Deleted ' . $student['first_name'] . ' ' . $student['last_name'] . '.');
redirect('index.php');
