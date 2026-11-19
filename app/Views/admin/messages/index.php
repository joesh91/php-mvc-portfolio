<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Contact Messages</h1>
            <p class="text-secondary">
                Messages received from your portfolio visitors.
            </p>
        </div>

        <a href="/admin" class="btn btn-outline-light">
            Dashboard
        </a>
    </div>

    <?php
    $status = $_GET['status'] ?? '';

    if ($status === 'updated'):
    ?>
        <div class="alert alert-success">
            Message status updated successfully!
        </div>
    <?php elseif ($status === 'deleted'): ?>
        <div class="alert alert-success">
            Message deleted successfully!
        </div>
    <?php elseif ($status === 'not_found'): ?>
        <div class="alert alert-warning">
            Message not found.
        </div>
    <?php endif; ?>

    <?php if (empty($messages)): ?>

        <div class="alert alert-info">
            You haven't received any messages yet.
        </div>

    <?php else: ?>

        <div class="table-responsive">
            <table class="table table-dark table-bordered align-middle">

                <thead>
                    <tr>
                        <th>Sender</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($messages as $message): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars((string) $message['name'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars((string) $message['email'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars((string) $message['subject'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars((string) $message['created_at'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?php if ((int) $message['is_read'] === 1): ?>
                                    <span class="badge bg-success">Read</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Unread</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a
                                    href="/admin/messages/view?id=<?= (int) $message['id'] ?>"
                                    class="btn btn-sm btn-primary">
                                    View
                                </a>

                                <form action="/admin/messages/toggle-status"
                                      method="POST"
                                      class="d-inline">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $message['id'] ?>">

                                    <button type="submit" class="btn btn-sm btn-outline-light">
                                        <?= (int) $message['is_read'] === 1 ? 'Mark Unread' : 'Mark Read' ?>
                                    </button>
                                </form>

                                <form action="/admin/messages/delete"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this message?');">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $message['id'] ?>">

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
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

</div>
