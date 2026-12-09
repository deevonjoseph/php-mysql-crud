<?php

declare(strict_types=1);

/**
 * Shared student form fields.
 *
 * Expects:
 *   $data   array<string, mixed>  current values
 *   $errors array<string, string> field => validation message
 */

/** Render one labelled text input. */
$field = static function (string $name, string $label, string $type = 'text', array $attrs = []) use ($data, $errors): void {
    $value = (string) ($data[$name] ?? '');
    $class = isset($errors[$name]) ? 'input has-error' : 'input';

    $attrString = '';
    foreach ($attrs as $attr => $attrValue) {
        $attrString .= ' ' . $attr . '="' . h((string) $attrValue) . '"';
    }
    ?>
    <label class="field">
        <span class="field-label"><?= h($label) ?></span>
        <input class="<?= $class ?>" type="<?= h($type) ?>" name="<?= h($name) ?>"
               value="<?= h($value) ?>"<?= $attrString ?>>
        <?php if (isset($errors[$name])): ?>
            <em class="field-error"><?= h($errors[$name]) ?></em>
        <?php endif; ?>
    </label>
    <?php
};
?>
<div class="grid-2">
    <?php $field('first_name', 'First name', 'text', ['required' => 'required', 'maxlength' => 60]); ?>
    <?php $field('last_name', 'Last name', 'text', ['required' => 'required', 'maxlength' => 60]); ?>
    <?php $field('email', 'Email', 'email', ['required' => 'required', 'maxlength' => 120]); ?>
    <?php $field('phone', 'Phone', 'text', ['maxlength' => 20, 'placeholder' => '+1 (868) 555-0100']); ?>
    <?php $field('course', 'Course', 'text', ['required' => 'required', 'maxlength' => 80, 'placeholder' => 'e.g. CIT234 — Web Development']); ?>
    <?php $field('enrollment_date', 'Enrollment date', 'date', ['required' => 'required']); ?>
</div>

<label class="field">
    <span class="field-label">Status</span>
    <select class="input" name="status">
        <?php foreach (['active' => 'Active', 'inactive' => 'Inactive', 'graduated' => 'Graduated'] as $val => $text): ?>
            <option value="<?= h($val) ?>"<?= (($data['status'] ?? 'active') === $val) ? ' selected' : '' ?>>
                <?= h($text) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (isset($errors['status'])): ?>
        <em class="field-error"><?= h($errors['status']) ?></em>
    <?php endif; ?>
</label>
