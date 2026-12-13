<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

/**
 * Student model — all database access for the `students` table.
 *
 * Every query uses bound parameters, so user input can never be interpreted
 * as SQL.
 */
final class Student
{
    /** Columns that may be written to (mass-assignment whitelist). */
    private const WRITABLE = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'course',
        'enrollment_date',
        'status',
    ];

    public const STATUSES = ['active', 'inactive', 'graduated'];

    /**
     * List students, optionally filtered by a search term.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function all(string $search = ''): array
    {
        $pdo = Database::connection();

        if ($search !== '') {
            // Positional placeholders: with emulated prepares disabled, the
            // driver cannot reuse a single named parameter across several
            // comparisons (that raises SQLSTATE[HY093]), so bind one for each.
            $sql = 'SELECT * FROM students
                    WHERE first_name LIKE ?
                       OR last_name  LIKE ?
                       OR email      LIKE ?
                       OR course     LIKE ?
                    ORDER BY last_name, first_name';
            $stmt = $pdo->prepare($sql);
            $term = '%' . $search . '%';
            $stmt->execute([$term, $term, $term, $term]);

            return $stmt->fetchAll();
        }

        return $pdo->query('SELECT * FROM students ORDER BY last_name, first_name')->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM students WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::connection();

        $sql = 'INSERT INTO students
                (first_name, last_name, email, phone, course, enrollment_date, status)
                VALUES
                (:first_name, :last_name, :email, :phone, :course, :enrollment_date, :status)';

        $stmt = $pdo->prepare($sql);
        $stmt->execute(self::bound($data));

        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $sql = 'UPDATE students
                SET first_name      = :first_name,
                    last_name       = :last_name,
                    email           = :email,
                    phone           = :phone,
                    course          = :course,
                    enrollment_date = :enrollment_date,
                    status          = :status,
                    updated_at      = NOW()
                WHERE id = :id';

        $stmt = Database::connection()->prepare($sql);

        return $stmt->execute(self::bound($data) + [':id' => $id]);
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::connection()->prepare('DELETE FROM students WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }

    /** True when the email is already used (optionally ignoring one record). */
    public static function emailExists(string $email, ?int $ignoreId = null): bool
    {
        $sql    = 'SELECT COUNT(*) FROM students WHERE email = :email';
        $params = [':email' => $email];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params[':id'] = $ignoreId;
        }

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Validate submitted form data.
     *
     * @return array<string, string> field => error message
     */
    public static function validate(array $input, ?int $ignoreId = null): array
    {
        $errors = [];

        $first  = trim((string) ($input['first_name'] ?? ''));
        $last   = trim((string) ($input['last_name'] ?? ''));
        $email  = trim((string) ($input['email'] ?? ''));
        $phone  = trim((string) ($input['phone'] ?? ''));
        $course = trim((string) ($input['course'] ?? ''));
        $date   = trim((string) ($input['enrollment_date'] ?? ''));
        $status = trim((string) ($input['status'] ?? 'active'));

        if ($first === '') {
            $errors['first_name'] = 'First name is required.';
        } elseif (mb_strlen($first) > 60) {
            $errors['first_name'] = 'First name must be 60 characters or fewer.';
        }

        if ($last === '') {
            $errors['last_name'] = 'Last name is required.';
        } elseif (mb_strlen($last) > 60) {
            $errors['last_name'] = 'Last name must be 60 characters or fewer.';
        }

        if ($email === '') {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email address.';
        } elseif (self::emailExists($email, $ignoreId)) {
            $errors['email'] = 'That email is already registered.';
        }

        if ($phone !== '' && !preg_match('/^[0-9+()\-\s]{7,20}$/', $phone)) {
            $errors['phone'] = 'Enter a valid phone number (7–20 digits).';
        }

        if ($course === '') {
            $errors['course'] = 'Course is required.';
        } elseif (mb_strlen($course) > 80) {
            $errors['course'] = 'Course must be 80 characters or fewer.';
        }

        if ($date === '') {
            $errors['enrollment_date'] = 'Enrollment date is required.';
        } else {
            $parsed = DateTime::createFromFormat('Y-m-d', $date);
            if (!$parsed || $parsed->format('Y-m-d') !== $date) {
                $errors['enrollment_date'] = 'Use a valid date (YYYY-MM-DD).';
            }
        }

        if (!in_array($status, self::STATUSES, true)) {
            $errors['status'] = 'Choose a valid status.';
        }

        return $errors;
    }

    /**
     * Map whitelisted fields to PDO named parameters.
     *
     * @return array<string, mixed>
     */
    private static function bound(array $data): array
    {
        $bound = [];

        foreach (self::WRITABLE as $field) {
            $value = $data[$field] ?? null;
            $bound[':' . $field] = $value === '' ? null : $value;
        }

        return $bound;
    }
}
