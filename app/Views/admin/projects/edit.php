<?php
$errors = is_array($errors ?? null) ? $errors : [];

$escape = static function ($value): string {
    return htmlspecialchars(
        is_string($value) || is_numeric($value) ? (string) $value : '',
        ENT_QUOTES,
        'UTF-8'
    );
};

$imagePath = (string) ($project['image'] ?? '');

$hasValidImage = preg_match(
    '#^/uploads/projects/[a-f0-9]{32}\.(jpg|png|webp)$#i',
    $imagePath
) === 1;
?>

<div class="container py-5">

    <h1 class="mb-4">Edit Project</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= $escape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="/admin/projects/update"
          method="POST"
          enctype="multipart/form-data">

        <input type="hidden"
               name="csrf_token"
               value="<?= $escape($csrfToken ?? '') ?>">

        <input type="hidden"
               name="id"
               value="<?= (int) $project['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Project Title</label>
            <input
                type="text"
                name="title"
                class="form-control"
                value="<?= $escape($project['title'] ?? '') ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea
                name="description"
                class="form-control"
                rows="5"
                required><?= $escape($project['description'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Technologies</label>
            <input
                type="text"
                name="technologies"
                class="form-control"
                value="<?= $escape($project['technologies'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Project URL</label>
            <input
                type="url"
                name="project_url"
                class="form-control"
                value="<?= $escape($project['project_url'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">GitHub URL</label>
            <input
                type="url"
                name="github_url"
                class="form-control"
                value="<?= $escape($project['github_url'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Sort Order</label>
            <input
                type="number"
                name="sort_order"
                class="form-control"
                min="0"
                value="<?= (int) $project['sort_order'] ?>">
        </div>

        <div class="form-check mb-4">
            <input
                type="checkbox"
                name="is_featured"
                class="form-check-input"
                id="is_featured"
                value="1"
                <?= (int) $project['is_featured'] === 1 ? 'checked' : '' ?>>

            <label class="form-check-label" for="is_featured">
                Show on homepage
            </label>
        </div>

        <?php if ($hasValidImage): ?>
            <div class="mb-3">
                <label class="form-label">Current Image</label>
                <br>

                <img
                    src="<?= $escape($imagePath) ?>"
                    alt="Current project image"
                    style="max-width: 220px; height: auto;">
            </div>
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Replace Project Image</label>

            <input
                type="file"
                name="image"
                class="form-control"
                accept=".jpg,.jpeg,.png,.webp">

            <small class="text-secondary">
                Leave empty to keep the current image. Maximum size: 2 MB.
            </small>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Project
        </button>

        <a href="/admin/projects" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>
