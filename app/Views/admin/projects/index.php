<?php
$created = $_GET['created'] ?? '';
$updated = $_GET['updated'] ?? '';
$deleted = $_GET['deleted'] ?? '';
$error = $_GET['error'] ?? '';
?>

<div class="container py-5">

    <?php if ($created === '1'): ?>
        <div class="alert alert-success">
            Project created successfully!
        </div>
    <?php elseif ($updated === '1'): ?>
        <div class="alert alert-success">
            Project updated successfully!
        </div>
    <?php elseif ($deleted === '1'): ?>
        <div class="alert alert-success">
            Project deleted successfully!
        </div>
    <?php elseif ($error === 'notfound'): ?>
        <div class="alert alert-warning">
            The requested project was not found.
        </div>
    <?php elseif ($error === 'delete'): ?>
        <div class="alert alert-danger">
            Could not delete the project. Please try again.
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Manage Projects</h1>
            <p class="text-secondary">
                Add, edit and manage your portfolio projects.
            </p>
        </div>

        <a href="/admin/projects/create" class="btn btn-primary">
            Add New Project
        </a>
    </div>

    <?php if (empty($projects)): ?>

        <div class="alert alert-info">
            No projects have been added yet.
        </div>

    <?php else: ?>

        <div class="table-responsive">
            <table class="table table-dark table-bordered align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Technologies</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($projects as $project): ?>

                        <tr>
                            <td>
                                <?= (int) $project['id'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars((string) $project['title'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars((string) ($project['technologies'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= (int) $project['is_featured'] === 1 ? 'Yes' : 'No' ?>
                            </td>

                            <td>
                                <a
                                    href="/admin/projects/edit?id=<?= (int) $project['id'] ?>"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form
                                    action="/admin/projects/delete"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this project?');">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $project['id'] ?>">

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-danger">
                                        Delete
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>
        </div>

    <?php endif; ?>

    <a href="/admin" class="btn btn-outline-light mt-3">
        Back to Dashboard
    </a>

</div>
