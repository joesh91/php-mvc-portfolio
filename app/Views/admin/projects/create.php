<?php
$old = is_array($old ?? null) ? $old : [];
$errors = is_array($errors ?? null) ? $errors : [];

$escape = static function ($value): string {
    return htmlspecialchars(
        is_string($value) || is_numeric($value) ? (string) $value : '',
        ENT_QUOTES,
        'UTF-8'
    );
};
?>

<div class="container py-5">

    <h1 class="mb-4">Create New Project</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= $escape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/admin/projects/store" method="POST" enctype="multipart/form-data">

        <input type="hidden"
               name="csrf_token"
               value="<?= $escape($csrfToken ?? '') ?>">

        <div class="mb-3">
            <label class="form-label">Project Title</label>
            <input
                type="text"
                name="title"
                class="form-control"
                value="<?= $escape($old['title'] ?? '') ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea
                name="description"
                class="form-control"
                rows="5"
                required><?= $escape($old['description'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Technologies</label>
            <input
                type="text"
                name="technologies"
                class="form-control"
                placeholder="PHP, MySQL, Bootstrap"
                value="<?= $escape($old['technologies'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Project URL</label>
            <input
                type="url"
                name="project_url"
                class="form-control"
                value="<?= $escape($old['project_url'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">GitHub URL</label>
            <input
                type="url"
                name="github_url"
                class="form-control"
                value="<?= $escape($old['github_url'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Sort Order</label>
            <input
                type="number"
                name="sort_order"
                class="form-control"
                min="0"
                value="<?= $escape($old['sort_order'] ?? '0') ?>">
        </div>

        <div class="form-check mb-4">
            <input
                type="checkbox"
                name="is_featured"
                class="form-check-input"
                id="is_featured"
                value="1"
                <?= !empty($old['is_featured']) ? 'checked' : '' ?>>

            <label class="form-check-label" for="is_featured">
                Show on homepage
            </label>
        </div>

        <div class="mb-3">
            <label class="form-label">Project Image</label>

            <input
                type="file"
                name="image"
                class="form-control"
                accept=".jpg,.jpeg,.png,.webp">

            <small class="text-secondary">
                Allowed formats: JPG, PNG, WEBP. Maximum size: 2 MB.
            </small>
        </div>

        <button type="submit" class="btn btn-primary">
            Save Project
        </button>

        <a href="/admin/projects" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>
